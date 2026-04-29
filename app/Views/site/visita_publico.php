<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php
$contaCriada = session()->getFlashdata('conta_criada');
$rotuloPeriodo = ['manha' => 'Manhã', 'tarde' => 'Tarde'];
?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="text-center mb-6">
        <div class="inline-flex h-16 w-16 rounded-full bg-emerald-50 text-emerald-600 items-center justify-center mb-4">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-slate-900">Visita técnica solicitada!</h1>
        <p class="text-slate-600 mt-1">Em breve confirmamos a disponibilidade.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-4 text-center">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Código da visita</div>
        <div class="text-3xl font-bold text-brand mt-1 font-mono"><?= esc($visita['codigo']) ?></div>
    </div>

    <?php if ($contaCriada): ?>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 mb-6">
            <div class="font-semibold text-emerald-900 mb-2">Conta criada para você</div>
            <p class="text-sm text-emerald-800 mb-3">Você já está logado. Anote suas credenciais:</p>
            <div class="bg-white rounded-xl p-4 space-y-2 border border-emerald-100">
                <div><span class="text-xs text-slate-500">E-mail:</span> <span class="font-mono text-sm"><?= esc($contaCriada['email']) ?></span></div>
                <div><span class="text-xs text-slate-500">Senha:</span> <span class="font-mono text-sm font-bold tracking-wider"><?= esc($contaCriada['senha']) ?></span></div>
            </div>
            <p class="text-xs text-emerald-800 mt-2">Recomendamos <a href="<?= base_url('cliente/perfil') ?>" class="underline font-semibold">alterar a senha</a>.</p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-4">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="font-semibold text-slate-900">Detalhes da visita</h2>
            <?= status_visita_badge($visita['status']) ?>
        </div>

        <dl class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Data sugerida</dt>
                <dd class="font-bold text-slate-900 mt-0.5"><?= esc(data_br($visita['data_sugerida'])) ?> · <?= esc($rotuloPeriodo[$visita['periodo']] ?? '') ?></dd>
            </div>
            <?php if (!empty($visita['data_confirmada'])): ?>
                <div>
                    <dt class="text-xs text-emerald-600 font-semibold uppercase tracking-wider">Data confirmada</dt>
                    <dd class="font-bold text-emerald-700 mt-0.5"><?= esc(data_br($visita['data_confirmada'])) ?> · <?= esc($rotuloPeriodo[$visita['periodo_confirmado']] ?? '') ?></dd>
                </div>
            <?php endif; ?>
        </dl>

        <?php if (!empty($visita['descricao'])): ?>
            <div class="mt-4 pt-4 border-t border-slate-100">
                <div class="text-xs text-slate-500 font-semibold mb-1">Descrição</div>
                <p class="text-sm text-slate-700 whitespace-pre-line"><?= esc($visita['descricao']) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($visita['observacoes_admin'])): ?>
            <div class="mt-4 pt-4 border-t border-slate-100 bg-sky-50 -m-6 p-4 rounded-b-2xl">
                <div class="text-xs text-sky-700 font-semibold mb-1">Mensagem da vidraçaria</div>
                <p class="text-sm text-sky-900 whitespace-pre-line"><?= esc($visita['observacoes_admin']) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="text-sm font-medium text-slate-700 mb-2">Endereço da visita</div>
        <div class="text-sm text-slate-600">
            <?php if (!empty($visita['endereco'])): ?>
                <?= esc($visita['endereco']) ?><?php if (!empty($visita['numero'])): ?>, <?= esc($visita['numero']) ?><?php endif; ?><br>
            <?php endif; ?>
            <?php if (!empty($visita['complemento'])): ?><?= esc($visita['complemento']) ?> · <?php endif; ?>
            <?php if (!empty($visita['bairro'])): ?><?= esc($visita['bairro']) ?> · <?php endif; ?>
            <?php if (!empty($visita['cidade'])): ?><?= esc($visita['cidade']) ?><?php if (!empty($visita['estado'])): ?>/<?= esc($visita['estado']) ?><?php endif; ?><?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
