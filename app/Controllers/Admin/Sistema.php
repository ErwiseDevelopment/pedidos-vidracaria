<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

/**
 * Painel de manutenção do sistema.
 *
 * Em servidores cPanel sem SSH, este controller permite rodar tarefas
 * que normalmente seriam executadas via "php spark ..." direto pela web.
 *
 * Acesso restrito a usuários tipo "admin" (filtro adminApenas).
 */
class Sistema extends BaseController
{
    public function index()
    {
        $migrations = service('migrations');
        $pendentes  = [];
        $aplicadas  = [];

        try {
            $aplicadas = $migrations->getHistory();
        } catch (\Throwable $e) {
            // Tabela de histórico ainda não existe — primeira execução.
        }

        try {
            $todas = $migrations->findMigrations();
            $codigosAplicados = array_column((array) $aplicadas, 'version');
            foreach ($todas as $m) {
                if (! in_array($m->version, $codigosAplicados, true)) {
                    $pendentes[] = $m;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $db = Database::connect();
        $infoDb = [
            'driver'   => $db->getPlatform(),
            'database' => $db->getDatabase(),
            'host'     => env('database.default.hostname', 'localhost'),
        ];

        return view('admin/sistema/painel', [
            'titulo'     => 'Sistema',
            'pendentes'  => $pendentes,
            'aplicadas'  => $aplicadas,
            'ambiente'   => ENVIRONMENT,
            'infoDb'     => $infoDb,
            'phpVersao'  => PHP_VERSION,
            'ciVersao'   => \CodeIgniter\CodeIgniter::CI_VERSION,
        ]);
    }

    public function migrar()
    {
        $migrations = service('migrations');

        try {
            $migrations->latest();
            return redirect()->to('/admin/sistema')->with('msg', 'Migrations aplicadas com sucesso.');
        } catch (\Throwable $e) {
            log_message('error', '[sistema] Falha ao migrar: ' . $e->getMessage());
            return redirect()->to('/admin/sistema')->with('erro', 'Falha: ' . $e->getMessage());
        }
    }

    public function seedCatalogo()
    {
        try {
            $cmd = service('commands');
            ob_start();
            $cmd->run('vidracaria:seed-catalogo', []);
            $saida = ob_get_clean();

            return redirect()->to('/admin/sistema')->with('msg', 'Carga de catálogo executada.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/sistema')->with('erro', 'Falha: ' . $e->getMessage());
        }
    }

    public function whatsappDisparar()
    {
        try {
            $cmd = service('commands');
            ob_start();
            $cmd->run('whatsapp:disparar', []);
            $saida = ob_get_clean();

            return redirect()->to('/admin/sistema')->with('msg', 'Disparo manual de WhatsApp executado.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/sistema')->with('erro', 'Falha: ' . $e->getMessage());
        }
    }

    public function limparCache()
    {
        try {
            cache()->clean();
            $writableCache = WRITEPATH . 'cache';
            if (is_dir($writableCache)) {
                foreach (glob($writableCache . '/*') as $arquivo) {
                    if (basename($arquivo) === 'index.html') continue;
                    if (is_file($arquivo)) @unlink($arquivo);
                }
            }
            return redirect()->to('/admin/sistema')->with('msg', 'Cache limpo.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/sistema')->with('erro', 'Falha: ' . $e->getMessage());
        }
    }
}
