<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<a href="<?= base_url('admin/whatsapp') ?>" class="text-sm text-slate-500 hover:text-brand mb-4 inline-flex items-center gap-1">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar para WhatsApp
</a>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-1.5 mb-4 inline-flex gap-1">
    <a href="<?= base_url('admin/whatsapp/regua?aba=cliente') ?>" class="px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 <?= $aba === 'cliente' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        Para clientes
        <span class="text-xs px-1.5 py-0.5 rounded-full <?= $aba === 'cliente' ? 'bg-white/20' : 'bg-slate-100' ?>"><?= (int) $totais['cliente'] ?></span>
    </a>
    <a href="<?= base_url('admin/whatsapp/regua?aba=admin') ?>" class="px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 <?= $aba === 'admin' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        Notificações internas
        <span class="text-xs px-1.5 py-0.5 rounded-full <?= $aba === 'admin' ? 'bg-white/20' : 'bg-slate-100' ?>"><?= (int) $totais['admin'] ?></span>
    </a>
</div>

<div class="mb-6">
    <p class="text-sm text-slate-500">
        <?php if ($aba === 'cliente'): ?>
            Mensagens enviadas automaticamente <strong>aos clientes</strong> quando o evento acontece. Ative/desative e edite os textos abaixo.
        <?php else: ?>
            Notificações <strong>internas</strong> enviadas aos usuários da vidraçaria que têm WhatsApp cadastrado e estão com "recebe notificações" ligado.
        <?php endif; ?>
    </p>
</div>

<div class="bg-slate-100 border border-slate-200 rounded-xl p-4 mb-6 text-sm">
    <div class="font-semibold text-slate-900 mb-2">Variáveis disponíveis (use entre chaves):</div>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-1 text-xs font-mono text-slate-700">
        <span>{cliente_nome}</span>
        <span>{cliente_telefone}</span>
        <span>{codigo}</span>
        <span>{data}</span>
        <span>{periodo}</span>
        <span>{endereco}</span>
        <span>{descricao}</span>
        <span>{valor}</span>
        <span>{status}</span>
        <span>{link}</span>
        <span>{site_nome}</span>
    </div>
</div>

<div class="space-y-4">
    <?php foreach ($gatilhos as $g): ?>
        <form method="post" action="<?= base_url('admin/whatsapp/regua/salvar/' . $g['id']) ?>" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <?= csrf_field() ?>
            <div class="flex items-start justify-between gap-3 mb-3 flex-wrap">
                <div class="min-w-0 flex-1">
                    <h3 class="font-semibold text-slate-900"><?= esc($g['nome']) ?></h3>
                    <p class="text-xs text-slate-500 mt-0.5"><?= esc($g['descricao']) ?></p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                        <?= $g['momento'] === 'imediato' ? 'imediato' : ($g['momento'] === 'antes' ? 'antes do evento' : 'depois do evento') ?>
                    </span>
                </div>
            </div>

            <div class="space-y-3">
                <textarea name="template" rows="6" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm font-mono"><?= esc($g['template']) ?></textarea>

                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="ativo" value="1" <?= $g['ativo'] ? 'checked' : '' ?> class="h-4 w-4">
                            <span class="font-medium">Ativo</span>
                        </label>

                        <?php if ($g['momento'] !== 'imediato'): ?>
                            <label class="flex items-center gap-2 text-sm">
                                <span class="text-slate-600"><?= $g['momento'] === 'antes' ? 'Dias antes:' : 'Dias depois:' ?></span>
                                <input type="number" name="dias" min="0" max="60" value="<?= esc($g['dias']) ?>" class="w-16 px-2 py-1 border border-slate-200 rounded text-center">
                            </label>
                        <?php else: ?>
                            <input type="hidden" name="dias" value="0">
                        <?php endif; ?>
                    </div>

                    <button class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">Salvar</button>
                </div>
            </div>
        </form>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
