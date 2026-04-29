<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<p class="text-sm text-slate-500 mb-6">
    Tarefas de manutenção do servidor. Use após um deploy para aplicar atualizações de banco e cache.
</p>

<div class="grid lg:grid-cols-[1fr_320px] gap-6">
    <div class="space-y-4">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="font-bold text-slate-900">Migrations do banco</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Atualizações estruturais (novas colunas, tabelas).</p>
                </div>
                <?php if (!empty($pendentes)): ?>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full whitespace-nowrap">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        <?= count($pendentes) ?> pendente<?= count($pendentes) === 1 ? '' : 's' ?>
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full whitespace-nowrap">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Em dia
                    </span>
                <?php endif; ?>
            </div>

            <?php if (!empty($pendentes)): ?>
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4">
                    <div class="text-sm font-medium text-amber-900 mb-2">Migrations pendentes:</div>
                    <ul class="text-xs font-mono text-amber-800 space-y-1">
                        <?php foreach ($pendentes as $m): ?>
                            <li>• <?= esc($m->version ?? '?') ?> — <?= esc($m->name ?? '') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <form method="post" action="<?= base_url('admin/sistema/migrar') ?>" onsubmit="return confirm('Aplicar todas as migrations pendentes ao banco? Faça backup antes em produção.')">
                    <?= csrf_field() ?>
                    <button class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2.5 rounded-lg font-medium text-sm">
                        Aplicar migrations
                    </button>
                </form>
            <?php else: ?>
                <p class="text-sm text-slate-500">Nenhuma migration pendente. Banco está atualizado.</p>
                <form method="post" action="<?= base_url('admin/sistema/migrar') ?>" class="mt-3">
                    <?= csrf_field() ?>
                    <button class="bg-white border border-slate-300 hover:bg-slate-50 px-4 py-2 rounded-lg font-medium text-sm">
                        Verificar novamente
                    </button>
                </form>
            <?php endif; ?>

            <?php if (!empty($aplicadas)): ?>
                <details class="mt-4 group">
                    <summary class="cursor-pointer text-xs text-slate-600 hover:text-slate-900 inline-flex items-center gap-1">
                        Histórico de migrations aplicadas (<?= count((array) $aplicadas) ?>)
                        <svg class="h-3 w-3 group-open:rotate-90 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </summary>
                    <ul class="text-[11px] font-mono text-slate-600 space-y-0.5 mt-2 pl-3 max-h-48 overflow-y-auto">
                        <?php foreach (array_reverse((array) $aplicadas) as $a): ?>
                            <li>✓ <?= esc($a->version ?? '?') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="font-bold text-slate-900 mb-3">Tarefas auxiliares</h2>

            <div class="space-y-3">
                <form method="post" action="<?= base_url('admin/sistema/limpar-cache') ?>" class="flex items-center justify-between gap-3 p-3 border border-slate-200 rounded-lg">
                    <?= csrf_field() ?>
                    <div>
                        <div class="font-medium text-slate-900 text-sm">Limpar cache</div>
                        <div class="text-xs text-slate-500">Remove arquivos em cache do framework e configurações.</div>
                    </div>
                    <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-xs font-medium whitespace-nowrap">Limpar</button>
                </form>

                <form method="post" action="<?= base_url('admin/sistema/seed-catalogo') ?>" class="flex items-center justify-between gap-3 p-3 border border-slate-200 rounded-lg" onsubmit="return confirm('Carregar produtos e categorias padrão? Itens já existentes serão pulados.')">
                    <?= csrf_field() ?>
                    <div>
                        <div class="font-medium text-slate-900 text-sm">Carregar catálogo padrão</div>
                        <div class="text-xs text-slate-500">Cria categorias e produtos iniciais (idempotente — pula o que já existe).</div>
                    </div>
                    <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-xs font-medium whitespace-nowrap">Executar</button>
                </form>

                <form method="post" action="<?= base_url('admin/sistema/whatsapp-disparar') ?>" class="flex items-center justify-between gap-3 p-3 border border-slate-200 rounded-lg">
                    <?= csrf_field() ?>
                    <div>
                        <div class="font-medium text-slate-900 text-sm">Disparar WhatsApp agendados</div>
                        <div class="text-xs text-slate-500">Lembretes de visita e contas vencendo (use cron pra automatizar).</div>
                    </div>
                    <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-xs font-medium whitespace-nowrap">Disparar</button>
                </form>
            </div>
        </div>
    </div>

    <aside class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Informações</h2>
            <dl class="text-sm space-y-3">
                <div>
                    <dt class="text-xs text-slate-500 uppercase tracking-wider">Ambiente</dt>
                    <dd class="font-mono">
                        <?php if ($ambiente === 'production'): ?>
                            <span class="text-emerald-700 font-semibold">production</span>
                        <?php elseif ($ambiente === 'development'): ?>
                            <span class="text-amber-700 font-semibold">development</span>
                        <?php else: ?>
                            <span><?= esc($ambiente) ?></span>
                        <?php endif; ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 uppercase tracking-wider">PHP</dt>
                    <dd class="font-mono"><?= esc($phpVersao) ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 uppercase tracking-wider">CodeIgniter</dt>
                    <dd class="font-mono"><?= esc($ciVersao) ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 uppercase tracking-wider">Banco</dt>
                    <dd class="font-mono text-xs">
                        <?= esc($infoDb['driver']) ?> / <?= esc($infoDb['database']) ?>
                        <div class="text-slate-500 mt-0.5"><?= esc($infoDb['host']) ?></div>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm">
            <div class="font-semibold text-amber-900 mb-1">Antes de aplicar migrations</div>
            <p class="text-amber-800">Em produção, faça backup do banco no cPanel ("Backup do banco MySQL") antes de clicar em "Aplicar migrations". Migrations alteram a estrutura — não dá pra reverter facilmente.</p>
        </div>
    </aside>
</div>

<?= $this->endSection() ?>
