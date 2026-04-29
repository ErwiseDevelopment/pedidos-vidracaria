<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$state = $status['state'] ?? 'unknown';
$rotuloEstado = [
    'open'         => ['Conectado',           'bg-emerald-100 text-emerald-800', 'bg-emerald-500'],
    'connecting'   => ['Aguardando QR code',  'bg-amber-100 text-amber-800',     'bg-amber-500'],
    'close'        => ['Desconectado',        'bg-red-100 text-red-800',         'bg-red-500'],
    'no_instance'  => ['Sem instância',       'bg-slate-100 text-slate-700',     'bg-slate-400'],
    'unknown'      => ['Desconhecido',        'bg-slate-100 text-slate-700',     'bg-slate-400'],
][$state] ?? ['Desconhecido', 'bg-slate-100 text-slate-700', 'bg-slate-400'];
?>

<div class="grid lg:grid-cols-[1fr_360px] gap-6">
    <div class="space-y-4">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="font-bold text-lg text-slate-900">Status da conexão</h2>
                    <p class="text-sm text-slate-500">Instância: <strong><?= esc($cfg['whatsapp_instancia'] ?? '— sem instância —') ?></strong></p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold <?= esc($rotuloEstado[1]) ?>">
                    <span class="h-2 w-2 rounded-full <?= esc($rotuloEstado[2]) ?>"></span>
                    <?= esc($rotuloEstado[0]) ?>
                </span>
            </div>

            <?php if (empty($cfg['whatsapp_instancia'])): ?>
                <form method="post" action="<?= base_url('admin/whatsapp/instancia/criar') ?>">
                    <?= csrf_field() ?>
                    <button class="btn-brand text-white px-5 py-2.5 rounded-xl font-semibold inline-flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Criar instância para esta vidraçaria
                    </button>
                </form>
                <p class="text-xs text-slate-500 mt-2">Será criada uma instância com nome derivado de "<?= esc($cfg['site_nome'] ?? 'Vidraçaria') ?>" na Evolution API.</p>
            <?php else: ?>
                <div id="qr-container" class="<?= $state === 'open' ? 'hidden' : '' ?> bg-slate-50 rounded-xl p-6 text-center mb-4">
                    <p class="text-sm text-slate-600 mb-3">Escaneie o QR code com o WhatsApp do telefone da vidraçaria:</p>
                    <img id="qr-img" src="" alt="QR Code" class="mx-auto max-w-[280px] rounded-lg border border-slate-200 hidden">
                    <div id="qr-loading" class="text-sm text-slate-500 py-12">Carregando QR code…</div>
                    <button id="btn-refresh-qr" type="button" class="mt-3 text-sm text-brand hover:underline">Atualizar QR</button>
                </div>

                <div class="flex gap-2 flex-wrap">
                    <a href="<?= base_url('admin/whatsapp') ?>" class="bg-white border border-slate-300 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50">Atualizar status</a>
                    <form method="post" action="<?= base_url('admin/whatsapp/instancia/deletar') ?>" onsubmit="return confirm('Remover esta instância? Você precisará escanear o QR novamente.')" class="inline">
                        <?= csrf_field() ?>
                        <button class="bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm font-medium">Remover instância</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <form method="post" action="<?= base_url('admin/whatsapp/config') ?>" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <?= csrf_field() ?>
            <h2 class="font-bold text-lg text-slate-900">Envio automático</h2>
            <p class="text-sm text-slate-500">As credenciais da Evolution API estão configuradas no servidor (arquivo <code class="text-xs bg-slate-100 px-1 py-0.5 rounded">.env</code>) e não são exibidas aqui por segurança.</p>

            <label class="flex items-center gap-2.5 p-3 border-2 border-slate-200 rounded-lg cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                <input type="checkbox" name="whatsapp_ativo" value="1" <?= ($cfg['whatsapp_ativo'] ?? '0') === '1' ? 'checked' : '' ?> class="h-4 w-4 text-emerald-600">
                <div>
                    <div class="font-medium text-sm">Envio automático ativo</div>
                    <div class="text-xs text-slate-500">Quando desligado, mensagens automáticas não são disparadas mas o histórico continua sendo registrado.</div>
                </div>
            </label>

            <button class="btn-brand text-white px-5 py-2.5 rounded-xl font-semibold">Salvar</button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-lg text-slate-900">Régua de comunicação</h2>
                <a href="<?= base_url('admin/whatsapp/regua?aba=cliente') ?>" class="text-sm text-brand hover:underline">Editar →</a>
            </div>
            <p class="text-sm text-slate-500 mb-3"><?= count($gatilhos) ?> gatilho<?= count($gatilhos) === 1 ? '' : 's' ?> configurado<?= count($gatilhos) === 1 ? '' : 's' ?>. Edite os textos e ative/desative cada um.</p>
            <div class="space-y-1 text-sm">
                <?php foreach ($gatilhos as $g): ?>
                    <div class="flex items-center gap-2 py-1.5 border-b border-slate-100 last:border-0">
                        <span class="h-1.5 w-1.5 rounded-full <?= $g['ativo'] ? 'bg-emerald-500' : 'bg-slate-300' ?>"></span>
                        <span class="font-medium"><?= esc($g['nome']) ?></span>
                        <span class="text-xs text-slate-500">→ <?= $g['destino'] === 'cliente' ? 'cliente' : 'admin' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <aside class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Acesso rápido</h2>
            <div class="space-y-2">
                <a href="<?= base_url('admin/whatsapp/regua?aba=cliente') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-lg transition">
                    <svg class="h-5 w-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    <span class="text-sm font-medium">Régua de comunicação</span>
                </a>
                <a href="<?= base_url('admin/whatsapp/mensagens?aba=cliente') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-lg transition">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span class="text-sm font-medium">Mensagens para clientes</span>
                </a>
                <a href="<?= base_url('admin/whatsapp/mensagens?aba=admin') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-lg transition">
                    <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="text-sm font-medium">Notificações internas</span>
                </a>
                <a href="<?= base_url('admin/usuarios') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-lg transition">
                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span class="text-sm font-medium">Telefones de notificação dos admins</span>
                </a>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm">
            <div class="font-semibold text-amber-900 mb-1">Tarefas agendadas</div>
            <p class="text-amber-800">Para que os lembretes (visita 1 dia antes, contas vencendo) sejam disparados, agende no Windows Task Scheduler o comando:</p>
            <code class="block mt-2 bg-white px-2 py-1 rounded text-xs font-mono break-all">php spark whatsapp:disparar</code>
            <p class="text-amber-800 mt-2 text-xs">Recomendado rodar a cada hora.</p>
        </div>
    </aside>
</div>

<?php if (!empty($cfg['whatsapp_instancia']) && $state !== 'open'): ?>
<script>
async function carregarQr() {
    document.getElementById('qr-loading').classList.remove('hidden');
    document.getElementById('qr-img').classList.add('hidden');
    try {
        const r = await fetch('<?= base_url('admin/whatsapp/qrcode') ?>');
        const d = await r.json();
        if (d.ok && d.qr) {
            const img = document.getElementById('qr-img');
            img.src = d.qr.startsWith('data:') ? d.qr : ('data:image/png;base64,' + d.qr);
            img.classList.remove('hidden');
            document.getElementById('qr-loading').classList.add('hidden');
        } else {
            document.getElementById('qr-loading').textContent = d.erro || 'Não foi possível obter QR.';
        }
    } catch (e) {
        document.getElementById('qr-loading').textContent = 'Erro de conexão.';
    }
}
async function checarStatus() {
    try {
        const r = await fetch('<?= base_url('admin/whatsapp/status') ?>');
        const d = await r.json();
        if (d.state === 'open') location.reload();
    } catch (e) {}
}
document.getElementById('btn-refresh-qr')?.addEventListener('click', carregarQr);
carregarQr();
setInterval(checarStatus, 8000);
</script>
<?php endif; ?>

<?= $this->endSection() ?>
