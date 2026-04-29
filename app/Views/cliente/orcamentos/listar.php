<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?= view('partials/cliente_nav') ?>

<div class="max-w-5xl mx-auto px-4 pb-12">
    <h1 class="text-2xl font-bold mb-6">Meus orçamentos</h1>

    <?php if (empty($orcamentos)): ?>
        <div class="bg-white rounded-xl p-12 text-center text-slate-500">
            <p>Você ainda não fez nenhuma solicitação.</p>
            <a href="<?= base_url('catalogo') ?>" class="inline-block mt-4 btn-brand text-white px-6 py-2 rounded-lg">Ver catálogo</a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm divide-y">
            <?php foreach ($orcamentos as $o): ?>
                <a href="<?= base_url('orcamento/' . $o['codigo']) ?>" class="block p-4 hover:bg-slate-50">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold"><?= esc($o['codigo']) ?></div>
                            <div class="text-xs text-slate-500"><?= esc($o['created_at']) ?></div>
                        </div>
                        <div class="text-right">
                            <?= status_badge($o['status']) ?>
                            <?php if ($o['valor_final'] !== null && in_array($o['status'], ['respondido', 'aprovado', 'concluido'], true)): ?>
                                <div class="text-sm font-semibold mt-1 text-brand"><?= moeda($o['valor_final']) ?></div>
                            <?php else: ?>
                                <div class="text-xs text-slate-400 mt-1">Aguardando resposta</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
