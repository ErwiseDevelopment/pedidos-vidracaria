<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\VisitaModel;

class Visitas extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        $apenasMinhas = $this->request->getGet('meus') === '1';
        $usuarioId = null;

        if (is_vidraceiro()) {
            $usuarioId = (int) session()->get('admin_id');
        } elseif ($apenasMinhas) {
            $usuarioId = (int) session()->get('admin_id');
        }

        return view('admin/visitas/listar', [
            'titulo'       => 'Visitas técnicas',
            'visitas'      => (new VisitaModel())->listarFiltrado($status, $usuarioId),
            'statusAtivo'  => $status,
            'apenasMinhas' => $apenasMinhas,
            'responsaveis' => (new \App\Models\UsuarioModel())
                                ->where('situacao', 1)
                                ->orderBy('nome')->findAll(),
        ]);
    }

    public function ver(int $id)
    {
        $visita = (new VisitaModel())->find($id);
        if (! $visita) return redirect()->to('/admin/visitas');

        if (is_vidraceiro() && (int) ($visita['usuario_id'] ?? 0) !== (int) session()->get('admin_id')) {
            return redirect()->to('/admin/visitas')->with('erro', 'Esta visita não está atribuída a você.');
        }

        return view('admin/visitas/detalhe', [
            'titulo'       => 'Visita ' . $visita['codigo'],
            'visita'       => $visita,
            'responsaveis' => (new \App\Models\UsuarioModel())
                                ->where('situacao', 1)
                                ->orderBy('nome')->findAll(),
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new VisitaModel();
        $visita = $model->find($id);
        if (! $visita) return redirect()->to('/admin/visitas');

        if (is_vidraceiro() && (int) ($visita['usuario_id'] ?? 0) !== (int) session()->get('admin_id')) {
            return redirect()->to('/admin/visitas')->with('erro', 'Esta visita não está atribuída a você.');
        }

        $dados = [
            'observacoes_admin'  => $this->request->getPost('observacoes_admin'),
            'medidas'            => $this->request->getPost('medidas'),
        ];

        if (is_admin()) {
            $dados['data_confirmada']    = $this->request->getPost('data_confirmada') ?: null;
            $dados['periodo_confirmado'] = $this->request->getPost('periodo_confirmado') ?: null;
            $dados['usuario_id']         = $this->request->getPost('usuario_id') ?: null;
        }

        $confirmouNome = trim((string) $this->request->getPost('cliente_confirmou_nome'));
        if ($confirmouNome !== '' && empty($visita['cliente_confirmou_em'])) {
            $dados['cliente_confirmou_em']   = date('Y-m-d H:i:s');
            $dados['cliente_confirmou_nome'] = $confirmouNome;
        }

        $fotos = json_decode($visita['fotos'] ?? '[]', true) ?: [];
        $arquivos = $this->request->getFiles()['fotos'] ?? [];
        foreach ($arquivos as $arquivo) {
            if ($arquivo && $arquivo->isValid() && ! $arquivo->hasMoved()) {
                if ($arquivo->getSize() > 5 * 1024 * 1024) continue;
                if (! str_starts_with($arquivo->getMimeType() ?: '', 'image/')) continue;
                $nome = 'visita_' . $id . '_' . uniqid() . '.' . $arquivo->getExtension();
                $arquivo->move(FCPATH . 'uploads', $nome);
                $fotos[] = $nome;
            }
        }
        $dados['fotos'] = json_encode(array_values($fotos));

        $model->skipValidation(true);
        $model->update($id, $dados);

        return redirect()->to('/admin/visitas/' . $id)->with('msg', 'Visita atualizada.');
    }

    public function removerFoto(int $id)
    {
        $model = new VisitaModel();
        $visita = $model->find($id);
        if (! $visita) return redirect()->to('/admin/visitas');

        if (is_vidraceiro() && (int) ($visita['usuario_id'] ?? 0) !== (int) session()->get('admin_id')) {
            return redirect()->to('/admin/visitas');
        }

        $alvo = $this->request->getPost('arquivo');
        $fotos = json_decode($visita['fotos'] ?? '[]', true) ?: [];
        $fotos = array_values(array_filter($fotos, fn($f) => $f !== $alvo));

        $caminho = FCPATH . 'uploads/' . $alvo;
        if ($alvo && is_file($caminho)) @unlink($caminho);

        $model->skipValidation(true);
        $model->update($id, ['fotos' => json_encode($fotos)]);

        return redirect()->to('/admin/visitas/' . $id)->with('msg', 'Foto removida.');
    }

    public function status(int $id)
    {
        $novo = (string) $this->request->getPost('status');
        if (! in_array($novo, ['pendente', 'confirmada', 'realizada', 'cancelada'], true)) return redirect()->back();

        $model = new VisitaModel();
        $visita = $model->find($id);
        if (! $visita) return redirect()->to('/admin/visitas');

        if (is_vidraceiro() && (int) ($visita['usuario_id'] ?? 0) !== (int) session()->get('admin_id')) {
            return redirect()->to('/admin/visitas')->with('erro', 'Esta visita não está atribuída a você.');
        }

        $dados = ['status' => $novo];
        if ($novo === 'confirmada' && empty($visita['data_confirmada'])) {
            $dados['data_confirmada'] = $visita['data_sugerida'];
            $dados['periodo_confirmado'] = $visita['periodo'];
        }
        if ($novo === 'realizada' && empty($visita['realizada_em'])) {
            $dados['realizada_em'] = date('Y-m-d H:i:s');
        }

        $model->skipValidation(true);
        $model->update($id, $dados);

        $atualizada = array_merge($visita, $dados);
        if ($novo === 'confirmada') {
            disparar_whatsapp('visita_confirmada', [
                'codigo'           => $atualizada['codigo'],
                'cliente_nome'     => $atualizada['nome'],
                'cliente_telefone' => $atualizada['telefone'],
                'data'             => data_br($atualizada['data_confirmada'] ?: $atualizada['data_sugerida']),
                'periodo'          => ($atualizada['periodo_confirmado'] ?: $atualizada['periodo']) === 'manha' ? 'manhã' : 'tarde',
                'endereco'         => endereco_resumo($atualizada),
            ], [
                'referencia_tipo' => 'visita',
                'referencia_id'   => $id,
                'cliente_telefone'=> $atualizada['telefone'],
                'cliente_nome'    => $atualizada['nome'],
            ]);
        } elseif ($novo === 'realizada') {
            disparar_whatsapp('visita_realizada', [
                'codigo'       => $atualizada['codigo'],
                'cliente_nome' => $atualizada['nome'],
            ], [
                'referencia_tipo' => 'visita',
                'referencia_id'   => $id,
                'cliente_telefone'=> $atualizada['telefone'],
                'cliente_nome'    => $atualizada['nome'],
            ]);
        }

        return redirect()->to('/admin/visitas/' . $id)->with('msg', 'Status atualizado.');
    }
}
