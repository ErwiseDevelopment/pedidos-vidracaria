<?php

namespace App\Controllers;

use App\Models\ClienteModel;
use App\Models\VisitaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Visita extends BaseController
{
    public function form()
    {
        $cliente = cliente_atual();
        return view('site/visita_form', [
            'titulo'  => 'Solicitar visita técnica',
            'cliente' => $cliente,
        ]);
    }

    public function salvar()
    {
        $regras = [
            'nome'          => 'required|min_length[3]|max_length[200]',
            'email'         => 'required|valid_email|max_length[200]',
            'telefone'      => 'required|max_length[30]',
            'data_sugerida' => 'required',
            'periodo'       => 'required|in_list[manha,tarde]',
            'consentimento' => 'required',
        ];
        if (! logado_cliente()) {
            // mantém igual; consentimento já required acima
        }
        $msgs = ['consentimento' => ['required' => 'É necessário aceitar a Política de Privacidade.']];

        if (! $this->validate($regras, $msgs)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        // Resolve / cria cliente
        $clienteId = session()->get('cliente_id');
        $contaCriada = null;
        if (! $clienteId) {
            $clienteModel = new ClienteModel();
            $clienteModel->skipValidation(true);
            $email = trim((string) $this->request->getPost('email'));
            $existente = $clienteModel->where('email', $email)->first();
            if ($existente) {
                $clienteId = (int) $existente['id'];
            } else {
                $senhaTemp = strtolower(bin2hex(random_bytes(3)));
                $clienteId = $clienteModel->insert([
                    'nome'        => trim((string) $this->request->getPost('nome')),
                    'tipo_pessoa' => 'fisica',
                    'documento'   => $this->request->getPost('documento'),
                    'email'       => $email,
                    'senha'       => password_hash($senhaTemp, PASSWORD_DEFAULT),
                    'telefone'    => $this->request->getPost('telefone'),
                    'cep'         => $this->request->getPost('cep'),
                    'endereco'    => $this->request->getPost('endereco'),
                    'numero'      => $this->request->getPost('numero'),
                    'complemento' => $this->request->getPost('complemento'),
                    'bairro'      => $this->request->getPost('bairro'),
                    'cidade'      => $this->request->getPost('cidade'),
                    'estado'      => $this->request->getPost('estado'),
                    'situacao'    => 1,
                ], true);
                $contaCriada = ['email' => $email, 'senha' => $senhaTemp];

                $this->session->regenerate();
                $this->session->set([
                    'cliente_id'   => $clienteId,
                    'cliente_nome' => trim((string) $this->request->getPost('nome')),
                ]);
            }
        }

        $model = new VisitaModel();
        $model->skipValidation(true);
        $id = $model->insert([
            'codigo'        => VisitaModel::gerarCodigo(),
            'cliente_id'    => $clienteId,
            'nome'          => $this->request->getPost('nome'),
            'email'         => $this->request->getPost('email'),
            'telefone'      => $this->request->getPost('telefone'),
            'documento'     => $this->request->getPost('documento'),
            'cep'           => $this->request->getPost('cep'),
            'endereco'      => $this->request->getPost('endereco'),
            'numero'        => $this->request->getPost('numero'),
            'complemento'   => $this->request->getPost('complemento'),
            'bairro'        => $this->request->getPost('bairro'),
            'cidade'        => $this->request->getPost('cidade'),
            'estado'        => $this->request->getPost('estado'),
            'data_sugerida' => $this->request->getPost('data_sugerida'),
            'periodo'       => $this->request->getPost('periodo'),
            'descricao'     => $this->request->getPost('descricao'),
            'status'        => 'pendente',
        ], true);

        $visita = $model->find($id);

        disparar_whatsapp('visita_solicitada', [
            'codigo'           => $visita['codigo'],
            'cliente_nome'     => $visita['nome'],
            'cliente_telefone' => $visita['telefone'],
            'data'             => data_br($visita['data_sugerida']),
            'periodo'          => $visita['periodo'] === 'manha' ? 'manhã' : 'tarde',
            'endereco'         => endereco_resumo($visita),
            'descricao'        => $visita['descricao'] ?? '',
            'link'             => base_url('admin/visitas/' . $id),
        ], ['referencia_tipo' => 'visita', 'referencia_id' => (int) $id]);

        $r = redirect()->to('/visita/' . $visita['codigo'])->with('msg', 'Visita técnica solicitada! Entraremos em contato para confirmar.');
        if ($contaCriada) $r = $r->with('conta_criada', $contaCriada);
        return $r;
    }

    public function ver(string $codigo)
    {
        $codigo = strtoupper(trim($codigo));
        $visita = (new VisitaModel())->where('codigo', $codigo)->first();
        if (! $visita) throw PageNotFoundException::forPageNotFound();
        return view('site/visita_publico', [
            'titulo'     => 'Visita ' . $visita['codigo'],
            'visita'     => $visita,
            'urlPublico' => base_url('visita/' . $visita['codigo']),
        ]);
    }
}
