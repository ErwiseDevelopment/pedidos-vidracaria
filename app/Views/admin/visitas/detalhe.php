<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$fotos = json_decode($visita['fotos'] ?? '[]', true) ?: [];
$endereco = [
    'cep' => $visita['cep'] ?? null, 'endereco' => $visita['endereco'] ?? null,
    'numero' => $visita['numero'] ?? null, 'complemento' => $visita['complemento'] ?? null,
    'bairro' => $visita['bairro'] ?? null, 'cidade' => $visita['cidade'] ?? null,
    'estado' => $visita['estado'] ?? null,
];
$msgWhats = "Olá " . ($visita['nome'] ?? '') . "! Sobre sua visita técnica " . $visita['codigo'] . ".";
?>

<a href="<?= base_url('admin/visitas') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar
</a>

<div class="flex items-start justify-between gap-3 mb-6">
    <div>
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Visita técnica</div>
        <h1 class="text-2xl font-bold text-slate-900"><?= esc($visita['codigo']) ?></h1>
        <div class="text-sm text-slate-500">Solicitada em <?= esc(date('d/m/Y H:i', strtotime($visita['created_at']))) ?></div>
    </div>
    <?= status_visita_badge($visita['status']) ?>
</div>

<?php if (!empty($visita['cliente_confirmou_em'])): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2 text-sm">
        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <strong><?= esc($visita['cliente_confirmou_nome']) ?></strong> confirmou as medidas em
            <?= esc(date('d/m/Y H:i', strtotime($visita['cliente_confirmou_em']))) ?>.
        </div>
    </div>
<?php endif; ?>

<div class="grid lg:grid-cols-[1fr_320px] gap-6">
    <div class="space-y-6">
        <form method="post" action="<?= base_url('admin/visitas/atualizar/' . $visita['id']) ?>" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>

            <?php if (is_admin()): ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <h2 class="font-semibold text-slate-900">Agendamento</h2>
                <p class="text-sm text-slate-500">Cliente sugeriu: <strong><?= esc(data_br($visita['data_sugerida'])) ?></strong> · <?= $visita['periodo'] === 'manha' ? 'Manhã' : 'Tarde' ?></p>

                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Data confirmada</label>
                        <input type="date" name="data_confirmada" value="<?= esc($visita['data_confirmada']) ?>" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Período confirmado</label>
                        <select name="periodo_confirmado" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                            <option value="">—</option>
                            <option value="manha" <?= ($visita['periodo_confirmado'] ?? '') === 'manha' ? 'selected' : '' ?>>Manhã (8h-12h)</option>
                            <option value="tarde" <?= ($visita['periodo_confirmado'] ?? '') === 'tarde' ? 'selected' : '' ?>>Tarde (13h-17h)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Responsável pela visita</label>
                    <select name="usuario_id" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                        <option value="">— Não atribuída —</option>
                        <?php foreach ($responsaveis ?? [] as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= (int) ($visita['usuario_id'] ?? 0) === (int) $r['id'] ? 'selected' : '' ?>>
                                <?= esc($r['nome']) ?><?= ($r['tipo'] ?? '') === 'admin' ? ' (admin)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <?php else: ?>
                <input type="hidden" name="data_confirmada" value="<?= esc($visita['data_confirmada']) ?>">
                <input type="hidden" name="periodo_confirmado" value="<?= esc($visita['periodo_confirmado']) ?>">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <div class="text-sm text-slate-500">Agendado para</div>
                    <div class="text-lg font-bold text-slate-900">
                        <?= esc(data_br($visita['data_confirmada'] ?: $visita['data_sugerida'])) ?>
                        · <?= ($visita['periodo_confirmado'] ?: $visita['periodo']) === 'manha' ? 'Manhã' : 'Tarde' ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($visita['descricao'])): ?>
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <h2 class="font-semibold text-slate-900 mb-2">O que o cliente quer</h2>
                    <p class="text-sm text-slate-700 whitespace-pre-line"><?= esc($visita['descricao']) ?></p>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h2 class="font-semibold text-slate-900">Medidas e observações da visita</h2>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Medidas tiradas no local</label>
                    <textarea name="medidas" rows="6" placeholder="Ex:&#10;Sala — janela 1: 1,80 x 1,20 m (vidro temperado 8mm)&#10;Sala — janela 2: 1,80 x 1,20 m&#10;Cozinha — porta de correr: 2,10 x 2,40 m" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg font-mono text-sm"><?= esc($visita['medidas'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Observações / mensagem ao cliente</label>
                    <textarea name="observacoes_admin" rows="3" placeholder="Ex: Cliente pediu vidro fumê, vamos ver disponibilidade." class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg"><?= esc($visita['observacoes_admin']) ?></textarea>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-900">Fotos da visita</h2>
                    <span class="text-xs text-slate-500"><?= count($fotos) ?> foto<?= count($fotos) === 1 ? '' : 's' ?></span>
                </div>

                <?php if (!empty($fotos)): ?>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <?php foreach ($fotos as $foto): ?>
                            <div class="relative group">
                                <a href="<?= esc(upload_url($foto)) ?>" target="_blank">
                                    <img src="<?= esc(upload_url($foto)) ?>" class="w-full h-32 object-cover rounded-lg border border-slate-200">
                                </a>
                                <button type="button" onclick="removerFoto('<?= esc($foto, 'js') ?>', '<?= esc($visita['id']) ?>')"
                                        class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition shadow-lg">×</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="input-fotos" class="block w-full px-4 py-6 border-2 border-dashed border-slate-300 rounded-lg text-center cursor-pointer hover:border-brand hover:bg-slate-50">
                        <svg class="h-8 w-8 mx-auto text-slate-400 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-sm text-slate-600">Toque para tirar foto ou enviar do dispositivo</span>
                        <span class="block text-xs text-slate-400 mt-0.5">JPG/PNG até 5 MB cada</span>
                    </label>
                    <input id="input-fotos" type="file" name="fotos[]" accept="image/*" capture="environment" multiple class="hidden" onchange="document.getElementById('lbl-fotos').textContent = this.files.length + ' arquivo(s) selecionado(s)';">
                    <div id="lbl-fotos" class="text-xs text-slate-500 mt-1"></div>
                </div>
            </div>

            <?php if (empty($visita['cliente_confirmou_em'])): ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-3">
                <h2 class="font-semibold text-slate-900">Confirmação do cliente</h2>
                <p class="text-sm text-slate-500">Peça para o cliente conferir as medidas registradas e digitar o nome para confirmar.</p>
                <input type="text" name="cliente_confirmou_nome" placeholder="Nome do cliente confirmando" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
            </div>
            <?php endif; ?>

            <div class="flex flex-col sm:flex-row gap-2 pt-2">
                <button class="btn-brand text-white px-5 py-2.5 rounded-xl font-semibold">Salvar tudo</button>
            </div>
        </form>
    </div>

    <aside class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Cliente</h2>
            <dl class="text-sm space-y-2">
                <div><dt class="text-xs text-slate-500">Nome</dt><dd class="font-medium"><?= esc($visita['nome']) ?></dd></div>
                <?php if (!empty($visita['documento'])): ?>
                    <div><dt class="text-xs text-slate-500">Documento</dt><dd><?= documento_revelavel($visita['documento']) ?></dd></div>
                <?php endif; ?>
                <?php if (!empty($visita['email'])): ?>
                    <div><dt class="text-xs text-slate-500">E-mail</dt><dd><a href="mailto:<?= esc($visita['email']) ?>" class="text-slate-700 hover:text-brand"><?= esc($visita['email']) ?></a></dd></div>
                <?php endif; ?>
                <div>
                    <dt class="text-xs text-slate-500 mb-1">Contato</dt>
                    <dd class="space-y-1.5">
                        <div><?= link_telefone($visita['telefone']) ?></div>
                        <div><?= link_whatsapp($visita['telefone'], $msgWhats) ?></div>
                        <div>
                            <button type="button" onclick="abrirModalWhats()" class="inline-flex items-center gap-1.5 text-xs text-slate-700 hover:text-emerald-700">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                Enviar pelo sistema
                            </button>
                        </div>
                    </dd>
                </div>
            </dl>
            <div class="border-t border-slate-100 mt-3 pt-3">
                <div class="text-xs text-slate-500 mb-1">Endereço</div>
                <div class="text-sm whitespace-pre-line text-slate-700 leading-relaxed"><?= esc(endereco_formatado($endereco)) ?></div>
                <div class="mt-2"><?= link_mapa($endereco) ?></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Status</h2>
            <form method="post" action="<?= base_url('admin/visitas/status/' . $visita['id']) ?>" class="space-y-2">
                <?= csrf_field() ?>
                <?php foreach (['pendente' => 'Pendente', 'confirmada' => 'Confirmada', 'realizada' => 'Realizada', 'cancelada' => 'Cancelada'] as $s => $rotulo): ?>
                    <label class="flex items-center gap-2.5 p-2.5 border-2 border-slate-200 rounded-lg cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition text-sm">
                        <input type="radio" name="status" value="<?= $s ?>" <?= $visita['status'] === $s ? 'checked' : '' ?> class="h-4 w-4 text-brand">
                        <span class="font-medium"><?= esc($rotulo) ?></span>
                    </label>
                <?php endforeach; ?>
                <button class="w-full bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">Atualizar status</button>
            </form>
            <?php if (!empty($visita['realizada_em'])): ?>
                <div class="mt-3 text-xs text-slate-500">
                    Realizada em <?= esc(date('d/m/Y H:i', strtotime($visita['realizada_em']))) ?>
                </div>
            <?php endif; ?>
        </div>
    </aside>
</div>

<form id="form-remover-foto" method="post" action="" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="arquivo" value="">
</form>

<?= view('admin/whatsapp/_modal_envio', [
    'tel'             => $visita['telefone'],
    'nome'            => $visita['nome'],
    'mensagemPadrao'  => $msgWhats,
    'tipo'            => 'visita',
    'id'              => $visita['id'],
    'voltar'          => '/admin/visitas/' . $visita['id'],
]) ?>

<script>
function removerFoto(arquivo, visitaId) {
    if (! confirm('Remover esta foto?')) return;
    const f = document.getElementById('form-remover-foto');
    f.action = '<?= base_url('admin/visitas/remover-foto/') ?>' + visitaId;
    f.querySelector('input[name=arquivo]').value = arquivo;
    f.submit();
}
</script>

<?= $this->endSection() ?>
