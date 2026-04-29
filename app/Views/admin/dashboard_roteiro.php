<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$admin = admin_atual();
$dataHoje = date('d/m/Y');
$diaSemana = ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'][(int) date('w')];
$totalHoje = count($visitasHoje) + count($instalacoesHoje);
?>

<div class="mb-6">
    <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Olá, <?= esc($admin['nome'] ?? '') ?></div>
    <h1 class="text-2xl font-bold text-slate-900"><?= esc($diaSemana) ?>, <?= esc($dataHoje) ?></h1>
    <p class="text-sm text-slate-500 mt-1">
        <?php if ($totalHoje === 0): ?>
            Você não tem visitas nem instalações para hoje.
        <?php else: ?>
            <?= $totalHoje ?> compromisso<?= $totalHoje === 1 ? '' : 's' ?> hoje.
        <?php endif; ?>
    </p>
</div>

<?php if ($pendentesAtribuir > 0): ?>
    <div class="mb-4 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
        <svg class="h-5 w-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div>
            Você tem <strong><?= $pendentesAtribuir ?></strong> visita<?= $pendentesAtribuir === 1 ? '' : 's' ?> realizada<?= $pendentesAtribuir === 1 ? '' : 's' ?> sem confirmação do cliente.
        </div>
    </div>
<?php endif; ?>

<div class="grid lg:grid-cols-2 gap-4">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900 flex items-center gap-2">
                <svg class="h-5 w-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Visitas técnicas hoje
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full"><?= count($visitasHoje) ?></span>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($visitasHoje)): ?>
                <div class="px-5 py-8 text-center text-sm text-slate-500">Nenhuma visita marcada para hoje.</div>
            <?php else: foreach ($visitasHoje as $v):
                $end = ['cep' => $v['cep'] ?? null, 'endereco' => $v['endereco'] ?? null, 'numero' => $v['numero'] ?? null, 'complemento' => $v['complemento'] ?? null, 'bairro' => $v['bairro'] ?? null, 'cidade' => $v['cidade'] ?? null, 'estado' => $v['estado'] ?? null];
                $periodo = $v['periodo_confirmado'] ?: $v['periodo'];
            ?>
                <a href="<?= base_url('admin/visitas/' . $v['id']) ?>" class="block px-5 py-4 hover:bg-slate-50 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded-full <?= $periodo === 'manha' ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' ?>">
                                    <?= $periodo === 'manha' ? 'Manhã' : 'Tarde' ?>
                                </span>
                                <?= status_visita_badge($v['status']) ?>
                            </div>
                            <div class="font-semibold text-slate-900 mt-1.5"><?= esc($v['nome']) ?></div>
                            <?php if (!empty($v['endereco'])): ?>
                                <div class="text-xs text-slate-600 mt-1 leading-relaxed">
                                    <?= esc($v['endereco']) ?><?= !empty($v['numero']) ? ', ' . esc($v['numero']) : '' ?>
                                    <?php if (!empty($v['bairro']) || !empty($v['cidade'])): ?>
                                        <br><?= esc(trim(($v['bairro'] ?? '') . (!empty($v['cidade']) ? ' · ' . $v['cidade'] : ''))) ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($v['descricao'])): ?>
                                <div class="text-xs text-slate-500 italic mt-1.5 line-clamp-2">"<?= esc($v['descricao']) ?>"</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3 mt-3 text-xs" onclick="event.stopPropagation()">
                        <?= link_telefone($v['telefone']) ?>
                        <?= link_whatsapp($v['telefone']) ?>
                        <?= link_mapa($end) ?>
                    </div>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900 flex items-center gap-2">
                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                Instalações hoje
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full"><?= count($instalacoesHoje) ?></span>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($instalacoesHoje)): ?>
                <div class="px-5 py-8 text-center text-sm text-slate-500">Nenhuma instalação marcada para hoje.</div>
            <?php else: foreach ($instalacoesHoje as $p):
                $end = ['cep' => $p['instalacao_cep'] ?? null, 'endereco' => $p['instalacao_endereco'] ?? null, 'numero' => $p['instalacao_numero'] ?? null, 'complemento' => $p['instalacao_complemento'] ?? null, 'bairro' => $p['instalacao_bairro'] ?? null, 'cidade' => $p['instalacao_cidade'] ?? null, 'estado' => $p['instalacao_estado'] ?? null];
            ?>
                <a href="<?= base_url('admin/pedidos/' . $p['id']) ?>" class="block px-5 py-4 hover:bg-slate-50 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono text-xs text-slate-500"><?= esc($p['codigo']) ?></span>
                                <?= status_pedido_badge($p['status']) ?>
                            </div>
                            <div class="font-semibold text-slate-900 mt-1.5"><?= esc($p['nome']) ?></div>
                            <?php if (!empty($p['instalacao_endereco'])): ?>
                                <div class="text-xs text-slate-600 mt-1 leading-relaxed">
                                    <?= esc($p['instalacao_endereco']) ?><?= !empty($p['instalacao_numero']) ? ', ' . esc($p['instalacao_numero']) : '' ?>
                                    <?php if (!empty($p['instalacao_bairro']) || !empty($p['instalacao_cidade'])): ?>
                                        <br><?= esc(trim(($p['instalacao_bairro'] ?? '') . (!empty($p['instalacao_cidade']) ? ' · ' . $p['instalacao_cidade'] : ''))) ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3 mt-3 text-xs" onclick="event.stopPropagation()">
                        <?= link_telefone($p['telefone']) ?>
                        <?= link_whatsapp($p['telefone']) ?>
                        <?= link_mapa($end) ?>
                    </div>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-900">Próximas visitas (7 dias)</h2>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($proximasVisitas)): ?>
                <div class="px-5 py-8 text-center text-sm text-slate-500">Nada agendado nos próximos 7 dias.</div>
            <?php else: foreach ($proximasVisitas as $v):
                $data = $v['data_confirmada'] ?: $v['data_sugerida'];
                $periodo = $v['periodo_confirmado'] ?: $v['periodo'];
            ?>
                <a href="<?= base_url('admin/visitas/' . $v['id']) ?>" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition">
                    <div class="text-center w-12 flex-shrink-0">
                        <div class="text-xs text-slate-500 uppercase"><?= esc(date('M', strtotime($data))) ?></div>
                        <div class="text-xl font-bold text-slate-900 leading-none"><?= esc(date('d', strtotime($data))) ?></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-slate-900 truncate"><?= esc($v['nome']) ?></div>
                        <div class="text-xs text-slate-500 truncate">
                            <?= $periodo === 'manha' ? 'Manhã' : 'Tarde' ?>
                            <?php if (!empty($v['cidade'])): ?> · <?= esc($v['cidade']) ?><?php endif; ?>
                        </div>
                    </div>
                    <?= status_visita_badge($v['status']) ?>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-900">Próximas instalações (7 dias)</h2>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($proximasInstalacoes)): ?>
                <div class="px-5 py-8 text-center text-sm text-slate-500">Nenhuma instalação programada.</div>
            <?php else: foreach ($proximasInstalacoes as $p): ?>
                <a href="<?= base_url('admin/pedidos/' . $p['id']) ?>" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition">
                    <div class="text-center w-12 flex-shrink-0">
                        <div class="text-xs text-slate-500 uppercase"><?= esc(date('M', strtotime($p['instalacao_prevista']))) ?></div>
                        <div class="text-xl font-bold text-slate-900 leading-none"><?= esc(date('d', strtotime($p['instalacao_prevista']))) ?></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-slate-900 truncate"><?= esc($p['nome']) ?></div>
                        <div class="text-xs text-slate-500 truncate">
                            <span class="font-mono"><?= esc($p['codigo']) ?></span>
                            <?php if (!empty($p['instalacao_cidade'])): ?> · <?= esc($p['instalacao_cidade']) ?><?php endif; ?>
                        </div>
                    </div>
                    <?= status_pedido_badge($p['status']) ?>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
