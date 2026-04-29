<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<p class="text-sm text-slate-500 mb-6">Clientes que se cadastraram no site.</p>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Cliente</th>
                    <th class="px-5 py-3.5">Documento</th>
                    <th class="px-5 py-3.5">Contato</th>
                    <th class="px-5 py-3.5">Cidade</th>
                    <th class="px-5 py-3.5">Cadastro</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($clientes)): ?>
                <tr><td colspan="5" class="py-12 text-center text-slate-500">Nenhum cliente cadastrado ainda.</td></tr>
            <?php else: foreach ($clientes as $c): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2.5">
                            <div class="h-9 w-9 rounded-full bg-gradient-to-br <?= ($c['tipo_pessoa'] ?? 'fisica') === 'juridica' ? 'from-amber-500 to-orange-600' : 'from-violet-500 to-purple-600' ?> text-white flex items-center justify-center font-semibold text-sm flex-shrink-0">
                                <?= esc(mb_substr($c['nome'], 0, 1)) ?>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-slate-900"><?= esc($c['nome']) ?></div>
                                <?php if (($c['tipo_pessoa'] ?? '') === 'juridica' && !empty($c['nome_fantasia'])): ?>
                                    <div class="text-xs text-slate-500"><?= esc($c['nome_fantasia']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <?php if (!empty($c['documento'])): ?>
                            <span class="font-mono text-xs"><?= esc(mascarar_documento($c['documento'])) ?></span>
                            <div class="text-xs text-slate-400"><?= ($c['tipo_pessoa'] ?? '') === 'juridica' ? 'CNPJ' : 'CPF' ?></div>
                        <?php else: ?>
                            <span class="text-slate-400">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-slate-600">
                        <div><?= esc($c['email']) ?></div>
                        <div class="text-xs text-slate-400"><?= esc($c['telefone'] ?? '—') ?></div>
                    </td>
                    <td class="px-5 py-3 text-slate-600">
                        <?= esc($c['cidade'] ?? '—') ?><?php if (!empty($c['estado'])): ?> / <?= esc($c['estado']) ?><?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-slate-500 text-xs"><?= esc(date('d/m/Y', strtotime($c['created_at']))) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
