<?php
$nomeSite = $cfg['site_nome'] ?? 'Vidraçaria';
$logo = upload_url($cfg['logo'] ?? null);
$entradaPaga = !empty($pedido['entrada_paga_em']);
$saldoPago = !empty($pedido['saldo_pago_em']);
$rotuloForma = ['pix' => 'PIX à vista', 'cartao' => 'Cartão de crédito', 'dinheiro' => 'Dinheiro'][$pedido['forma_pagamento']] ?? '—';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedido <?= esc($pedido['codigo']) ?> — <?= esc($nomeSite) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .pagina { box-shadow: none !important; margin: 0; padding: 1cm; max-width: none; }
        }
        @page { size: A4; margin: 0; }
    </style>
</head>
<body class="bg-slate-100">

<div class="no-print sticky top-0 bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between z-10">
    <a href="<?= base_url('admin/pedidos/' . $pedido['id']) ?>" class="text-sm text-slate-600 hover:text-slate-900 inline-flex items-center gap-1">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Voltar
    </a>
    <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        Imprimir
    </button>
</div>

<div class="pagina max-w-[21cm] mx-auto bg-white shadow-lg my-6 p-12 text-slate-900 text-sm">

    <header class="flex items-start justify-between border-b-2 border-slate-900 pb-4 mb-6">
        <div class="flex items-center gap-4">
            <?php if ($logo): ?>
                <img src="<?= esc($logo) ?>" alt="" class="h-16 w-auto">
            <?php endif; ?>
            <div>
                <h1 class="text-2xl font-extrabold"><?= esc($nomeSite) ?></h1>
                <?php if (!empty($cfg['site_slogan'])): ?>
                    <p class="text-xs text-slate-600"><?= esc($cfg['site_slogan']) ?></p>
                <?php endif; ?>
                <div class="text-xs text-slate-600 mt-1 leading-relaxed">
                    <?php if (!empty($cfg['contato_endereco'])): ?><?= esc($cfg['contato_endereco']) ?><br><?php endif; ?>
                    <?php if (!empty($cfg['contato_telefone'])): ?>Tel: <?= esc($cfg['contato_telefone']) ?> · <?php endif; ?>
                    <?php if (!empty($cfg['contato_email'])): ?><?= esc($cfg['contato_email']) ?><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Pedido nº</div>
            <div class="text-2xl font-extrabold"><?= esc($pedido['codigo']) ?></div>
            <div class="text-xs text-slate-500 mt-1">Emitido em <?= esc(date('d/m/Y', strtotime($pedido['created_at']))) ?></div>
        </div>
    </header>

    <section class="grid grid-cols-2 gap-6 mb-6">
        <div class="border border-slate-200 rounded p-3">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-2">Cliente</div>
            <div class="font-bold"><?= esc($pedido['nome']) ?></div>
            <?php if (($pedido['tipo_pessoa'] ?? '') === 'juridica'): ?>
                <?php if (!empty($pedido['razao_social'])): ?><div class="text-xs"><?= esc($pedido['razao_social']) ?></div><?php endif; ?>
                <?php if (!empty($pedido['nome_fantasia'])): ?><div class="text-xs text-slate-600"><?= esc($pedido['nome_fantasia']) ?></div><?php endif; ?>
            <?php endif; ?>
            <?php if (!empty($pedido['documento'])): ?>
                <div class="text-xs"><?= ($pedido['tipo_pessoa'] ?? '') === 'juridica' ? 'CNPJ' : 'CPF' ?>: <?= esc($pedido['documento']) ?></div>
            <?php endif; ?>
            <div class="text-xs"><?= esc($pedido['email']) ?></div>
            <div class="text-xs">Tel: <?= esc($pedido['telefone']) ?></div>
        </div>

        <div class="border border-slate-200 rounded p-3">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-2">Local de instalação</div>
            <?php if (!empty($pedido['instalacao_endereco'])): ?>
                <div><?= esc($pedido['instalacao_endereco']) ?><?php if (!empty($pedido['instalacao_numero'])): ?>, <?= esc($pedido['instalacao_numero']) ?><?php endif; ?></div>
            <?php endif; ?>
            <?php if (!empty($pedido['instalacao_complemento'])): ?>
                <div class="text-xs text-slate-600"><?= esc($pedido['instalacao_complemento']) ?></div>
            <?php endif; ?>
            <?php if (!empty($pedido['instalacao_bairro'])): ?>
                <div class="text-xs"><?= esc($pedido['instalacao_bairro']) ?></div>
            <?php endif; ?>
            <?php if (!empty($pedido['instalacao_cidade'])): ?>
                <div class="text-xs"><?= esc($pedido['instalacao_cidade']) ?><?php if (!empty($pedido['instalacao_estado'])): ?> - <?= esc($pedido['instalacao_estado']) ?><?php endif; ?><?php if (!empty($pedido['instalacao_cep'])): ?> · CEP <?= esc($pedido['instalacao_cep']) ?><?php endif; ?></div>
            <?php endif; ?>
            <?php if (!empty($pedido['instalacao_prevista'])): ?>
                <div class="mt-2 pt-2 border-t border-slate-100">
                    <div class="text-xs text-slate-500">Instalação prevista</div>
                    <div class="font-bold"><?= esc(data_br($pedido['instalacao_prevista'])) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="mb-6">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-2">Itens</div>
        <table class="w-full border-collapse text-xs">
            <thead>
                <tr class="bg-slate-100">
                    <th class="text-left p-2 border border-slate-300">#</th>
                    <th class="text-left p-2 border border-slate-300">Produto / Descrição</th>
                    <th class="text-right p-2 border border-slate-300">Qtd</th>
                    <th class="text-right p-2 border border-slate-300">Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedido['itens'] as $idx => $item): ?>
                    <tr>
                        <td class="p-2 border border-slate-300 align-top text-center"><?= $idx + 1 ?></td>
                        <td class="p-2 border border-slate-300 align-top">
                            <div class="font-semibold"><?= esc($item['produto_nome']) ?></div>
                            <?php
                            $detalhes = [];
                            if (!empty($item['largura']) && !empty($item['altura'])) {
                                $partes = ["Largura: {$item['largura']}m", "Altura: {$item['altura']}m"];
                                if (!empty($item['lado_b'])) $partes[] = "Lado B: {$item['lado_b']}m";
                                if (!empty($item['lado_c'])) $partes[] = "Lado C: {$item['lado_c']}m";
                                $detalhes[] = implode(' · ', $partes);
                            }
                            foreach ($item['opcoes'] as $k => $v) {
                                if ($k !== 'Medidas') $detalhes[] = "$k: $v";
                            }
                            ?>
                            <?php if ($detalhes): ?>
                                <div class="text-xs text-slate-600 mt-0.5"><?= esc(implode(' · ', $detalhes)) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($item['observacoes'])): ?>
                                <div class="text-xs italic text-slate-500 mt-1">Obs: <?= esc($item['observacoes']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="p-2 border border-slate-300 align-top text-right"><?= esc($item['quantidade']) ?></td>
                        <td class="p-2 border border-slate-300 align-top text-right font-semibold"><?= moeda($item['preco_total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="grid grid-cols-2 gap-6 mb-6">
        <div class="border border-slate-200 rounded p-3">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-2">Forma de pagamento</div>
            <div class="font-bold"><?= esc($rotuloForma) ?></div>

            <div class="mt-3 space-y-1 text-xs">
                <div class="flex justify-between">
                    <span><?= $pedido['percentual_entrada'] ?>% de entrada</span>
                    <span class="font-bold"><?= moeda($pedido['valor_entrada']) ?> <?= $entradaPaga ? '<span class="text-emerald-700">✓ Pago</span>' : '' ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Saldo na instalação</span>
                    <span class="font-bold"><?= moeda($pedido['valor_saldo']) ?> <?= $saldoPago ? '<span class="text-emerald-700">✓ Pago</span>' : '' ?></span>
                </div>
            </div>

            <?php if ($pedido['forma_pagamento'] === 'pix' && !empty($cfg['pagamento_pix_chave'])): ?>
                <div class="mt-3 pt-3 border-t border-slate-100 text-xs">
                    <div class="text-slate-500">Chave PIX:</div>
                    <div class="font-mono break-all"><?= esc($cfg['pagamento_pix_chave']) ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="border-2 border-slate-900 rounded p-3 flex flex-col justify-center items-end">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Valor total</div>
            <div class="text-3xl font-extrabold"><?= moeda($pedido['valor_total']) ?></div>
        </div>
    </section>

    <?php if (!empty($pedido['observacoes'])): ?>
        <section class="mb-6">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Observações</div>
            <p class="text-xs whitespace-pre-line border border-slate-200 rounded p-3"><?= esc($pedido['observacoes']) ?></p>
        </section>
    <?php endif; ?>

    <section class="mt-12 pt-12 grid grid-cols-2 gap-12 text-xs">
        <div>
            <div class="border-t border-slate-900 pt-1 text-center">Cliente</div>
            <div class="text-center text-slate-500 mt-1"><?= esc($pedido['nome']) ?></div>
        </div>
        <div>
            <div class="border-t border-slate-900 pt-1 text-center"><?= esc($nomeSite) ?></div>
            <div class="text-center text-slate-500 mt-1">Responsável</div>
        </div>
    </section>

    <footer class="mt-8 pt-4 border-t border-slate-200 text-center text-[10px] text-slate-500">
        Pedido nº <?= esc($pedido['codigo']) ?> · <?= esc($nomeSite) ?> · Documento gerado em <?= date('d/m/Y \à\s H:i') ?>
    </footer>
</div>

</body>
</html>
