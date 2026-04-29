<?php
$cfg = config_site();
$nomeSite = $cfg['site_nome'] ?? 'Vidraçaria';
$corPrimaria = $cfg['cor_primaria'] ?? '#0ea5e9';
$logo = upload_url($cfg['logo'] ?? null);
$wpp = $cfg['contato_whatsapp'] ?? '';
$qtdCarrinho = (new \App\Libraries\Carrinho())->quantidade();

$urlAtual    = current_url();
$tituloPagina = !empty($titulo) ? ($titulo . ' — ' . $nomeSite) : $nomeSite;
$metaDesc    = $metaDescricao ?? ($cfg['site_descricao'] ?? ('Vidraçaria especializada em vidros temperados, box de banheiro, espelhos sob medida e janelas. Solicite orçamento.'));
$metaImagem  = !empty($metaImagem ?? null) ? $metaImagem : (!empty($cfg['banner']) ? upload_url($cfg['banner']) : ($logo ?: base_url('icons/icon.svg')));
$canonical   = $canonical ?? $urlAtual;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($tituloPagina) ?></title>
    <meta name="description" content="<?= esc($metaDesc) ?>">
    <link rel="canonical" href="<?= esc($canonical) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <meta property="og:type" content="<?= esc($ogTipo ?? 'website') ?>">
    <meta property="og:title" content="<?= esc($titulo ?? $nomeSite) ?>">
    <meta property="og:description" content="<?= esc($metaDesc) ?>">
    <meta property="og:url" content="<?= esc($urlAtual) ?>">
    <meta property="og:image" content="<?= esc($metaImagem) ?>">
    <meta property="og:site_name" content="<?= esc($nomeSite) ?>">
    <meta property="og:locale" content="pt_BR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($titulo ?? $nomeSite) ?>">
    <meta name="twitter:description" content="<?= esc($metaDesc) ?>">
    <meta name="twitter:image" content="<?= esc($metaImagem) ?>">

    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="<?= esc($corPrimaria) ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?= esc($nomeSite) ?>">
    <?php $fav = !empty($cfg['favicon']) ? upload_url($cfg['favicon']) : base_url('icons/icon.svg'); ?>
    <link rel="apple-touch-icon" href="<?= esc($fav) ?>">
    <link rel="icon" href="<?= esc($fav) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php
    // Schema.org LocalBusiness — sempre presente
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'LocalBusiness',
        'name'     => $nomeSite,
        'url'      => base_url('/'),
        'image'    => $logo ?: base_url('icons/icon.svg'),
        'description' => $cfg['site_descricao'] ?? null,
    ];
    if (!empty($cfg['contato_telefone']))  $schema['telephone'] = $cfg['contato_telefone'];
    if (!empty($cfg['contato_email']))     $schema['email']     = $cfg['contato_email'];
    if (!empty($cfg['contato_endereco']))  $schema['address']   = ['@type' => 'PostalAddress', 'streetAddress' => $cfg['contato_endereco']];
    if (!empty($cfg['area_cidades_atendidas'])) {
        $cidades = array_filter(array_map('trim', preg_split('/[,;\n]+/', $cfg['area_cidades_atendidas'])));
        if ($cidades) $schema['areaServed'] = array_values($cidades);
    }
    $schema = array_filter($schema);
    ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php if (!empty($schemaExtra)): ?>
        <script type="application/ld+json"><?= json_encode($schemaExtra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: '<?= esc($corPrimaria) ?>' } } } };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <?php // === Verificação Google Search Console === ?>
    <?php if (!empty($cfg['tracking_search_console'])): ?>
        <meta name="google-site-verification" content="<?= esc($cfg['tracking_search_console']) ?>">
    <?php endif; ?>

    <?php // === Google Tag Manager === ?>
    <?php if (!empty($cfg['tracking_gtm_id'])): ?>
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= esc($cfg['tracking_gtm_id']) ?>');</script>
    <?php endif; ?>

    <?php // === Google Analytics 4 (só se NÃO estiver usando GTM) === ?>
    <?php if (empty($cfg['tracking_gtm_id']) && !empty($cfg['tracking_ga4_id'])): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?= esc($cfg['tracking_ga4_id']) ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?= esc($cfg['tracking_ga4_id']) ?>');
        </script>
    <?php endif; ?>

    <?php // === Meta Pixel (Facebook) === ?>
    <?php if (!empty($cfg['tracking_meta_pixel'])): ?>
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init', '<?= esc($cfg['tracking_meta_pixel']) ?>');fbq('track', 'PageView');</script>
        <noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id=<?= esc($cfg['tracking_meta_pixel']) ?>&ev=PageView&noscript=1"></noscript>
    <?php endif; ?>

    <?php // === RD Station === ?>
    <?php if (!empty($cfg['tracking_rd_token'])): ?>
        <script type="text/javascript" async src="https://d335luupugsy2.cloudfront.net/js/loader-scripts/<?= esc($cfg['tracking_rd_token']) ?>-loader.js"></script>
    <?php endif; ?>

    <?php // === Hotjar === ?>
    <?php if (!empty($cfg['tracking_hotjar_id'])): ?>
        <script>(function(h,o,t,j,a,r){h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};h._hjSettings={hjid:<?= (int) $cfg['tracking_hotjar_id'] ?>,hjsv:6};a=o.getElementsByTagName('head')[0];r=o.createElement('script');r.async=1;r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;a.appendChild(r);})(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');</script>
    <?php endif; ?>

    <?php // === Microsoft Clarity === ?>
    <?php if (!empty($cfg['tracking_clarity_id'])): ?>
        <script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","<?= esc($cfg['tracking_clarity_id']) ?>");</script>
    <?php endif; ?>

    <?php // === Scripts customizados no <head> === ?>
    <?php if (!empty($cfg['tracking_head_extra'])): ?>
        <?= $cfg['tracking_head_extra'] ?>
    <?php endif; ?>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .btn-brand { background: <?= esc($corPrimaria) ?>; color: white; }
        .btn-brand:hover { filter: brightness(0.92); }
        .text-brand { color: <?= esc($corPrimaria) ?>; }
        .bg-brand { background: <?= esc($corPrimaria) ?>; }
        .bg-brand-soft { background: <?= esc($corPrimaria) ?>14; }
        .border-brand { border-color: <?= esc($corPrimaria) ?>; }
        .ring-brand:focus { outline: none; box-shadow: 0 0 0 3px <?= esc($corPrimaria) ?>33; border-color: <?= esc($corPrimaria) ?>; }
        .gradient-brand { background: linear-gradient(135deg, <?= esc($corPrimaria) ?> 0%, color-mix(in srgb, <?= esc($corPrimaria) ?> 60%, #1e293b) 100%); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

<?php if (!empty($cfg['tracking_gtm_id'])): ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= esc($cfg['tracking_gtm_id']) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>

<header class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
        <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5">
            <?php if ($logo): ?>
                <img src="<?= esc($logo) ?>" alt="<?= esc($nomeSite) ?>" class="h-9 w-auto">
            <?php else: ?>
                <span class="font-semibold text-lg tracking-tight text-slate-900"><?= esc($nomeSite) ?></span>
            <?php endif; ?>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-sm">
            <a href="<?= base_url('/') ?>" class="text-slate-600 hover:text-slate-900 transition">Início</a>
            <a href="<?= base_url('catalogo') ?>" class="text-slate-600 hover:text-slate-900 transition">Catálogo</a>
            <a href="<?= base_url('orcamento-presencial') ?>" class="text-slate-600 hover:text-slate-900 transition">Visita técnica</a>
            <a href="<?= base_url('contato') ?>" class="text-slate-600 hover:text-slate-900 transition">Contato</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="<?= base_url('carrinho') ?>" class="relative p-2 text-slate-600 hover:text-slate-900 transition" title="Meu orçamento">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <?php if ($qtdCarrinho > 0): ?>
                    <span class="absolute -top-0.5 -right-0.5 bg-slate-900 text-white text-[10px] font-semibold rounded-full h-4 min-w-4 px-1 flex items-center justify-center"><?= $qtdCarrinho ?></span>
                <?php endif; ?>
            </a>

            <?php if (logado_cliente()): ?>
                <a href="<?= base_url('cliente') ?>" class="hidden sm:inline-block text-sm text-slate-600 hover:text-slate-900 transition px-2 py-1.5">Minha área</a>
            <?php else: ?>
                <a href="<?= base_url('cliente/login') ?>" class="hidden sm:inline-block text-sm text-slate-600 hover:text-slate-900 transition px-2 py-1.5">Entrar</a>
            <?php endif; ?>

            <button id="menu-mobile" class="md:hidden p-2 text-slate-700" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <div id="menu-mobile-conteudo" class="md:hidden hidden border-t border-slate-200 bg-white px-4 py-2 text-sm">
        <a href="<?= base_url('/') ?>" class="block py-2.5 text-slate-700">Início</a>
        <a href="<?= base_url('catalogo') ?>" class="block py-2.5 text-slate-700">Catálogo</a>
        <a href="<?= base_url('orcamento-presencial') ?>" class="block py-2.5 text-slate-700">Visita técnica</a>
        <a href="<?= base_url('contato') ?>" class="block py-2.5 text-slate-700">Contato</a>
        <?php if (logado_cliente()): ?>
            <a href="<?= base_url('cliente') ?>" class="block py-2.5 text-slate-700">Minha área</a>
            <a href="<?= base_url('cliente/sair') ?>" class="block py-2.5 text-slate-500">Sair</a>
        <?php else: ?>
            <a href="<?= base_url('cliente/login') ?>" class="block py-2.5 text-slate-700">Entrar</a>
        <?php endif; ?>
    </div>
</header>

<?php if (session()->getFlashdata('msg')): ?>
    <div class="max-w-7xl mx-auto w-full px-4 mt-4">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?= esc(session()->getFlashdata('msg')) ?>
        </div>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('erro')): ?>
    <div class="max-w-7xl mx-auto w-full px-4 mt-4">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl"><?= esc(session()->getFlashdata('erro')) ?></div>
    </div>
<?php endif; ?>

<main class="flex-1">
    <?= $this->renderSection('conteudo') ?>
</main>

<footer class="bg-slate-50 border-t border-slate-200 text-slate-700 mt-16">
    <div class="max-w-6xl mx-auto px-4 py-14 grid md:grid-cols-12 gap-10">
        <div class="md:col-span-5">
            <div class="font-semibold text-slate-900 text-lg"><?= esc($nomeSite) ?></div>
            <p class="text-sm text-slate-600 leading-relaxed mt-2 max-w-sm"><?= esc($cfg['site_descricao'] ?? '') ?></p>
        </div>
        <div class="md:col-span-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Contato</div>
            <ul class="text-sm space-y-1.5 text-slate-700">
                <?php if (!empty($cfg['contato_telefone'])): ?>
                    <li><?= esc($cfg['contato_telefone']) ?></li>
                <?php endif; ?>
                <?php if (!empty($cfg['contato_email'])): ?>
                    <li><a href="mailto:<?= esc($cfg['contato_email']) ?>" class="hover:text-slate-900"><?= esc($cfg['contato_email']) ?></a></li>
                <?php endif; ?>
                <?php if (!empty($cfg['contato_endereco'])): ?>
                    <li class="text-slate-600 leading-relaxed"><?= esc($cfg['contato_endereco']) ?></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="md:col-span-4">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Site</div>
            <ul class="text-sm space-y-1.5">
                <li><a href="<?= base_url('catalogo') ?>" class="text-slate-700 hover:text-slate-900">Catálogo</a></li>
                <li><a href="<?= base_url('orcamento-presencial') ?>" class="text-slate-700 hover:text-slate-900">Visita técnica</a></li>
                <li><a href="<?= base_url('contato') ?>" class="text-slate-700 hover:text-slate-900">Contato</a></li>
                <li><a href="<?= base_url('privacidade') ?>" class="text-slate-700 hover:text-slate-900">Política de Privacidade</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-200 py-5 px-4 max-w-6xl mx-auto text-xs text-slate-500">
        © <?= date('Y') ?> <?= esc($nomeSite) ?>. Todos os direitos reservados.
    </div>
</footer>

<?php if ($wpp): ?>
<a href="https://wa.me/<?= esc(preg_replace('/\D/', '', $wpp)) ?>" target="_blank" rel="noopener"
   class="fixed bottom-5 right-5 bg-green-500 hover:bg-green-600 text-white rounded-full p-3 shadow-md z-50 transition" aria-label="WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.82 11.82 0 018.413 3.488 11.824 11.824 0 013.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 01-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.881.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.881-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.982zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
    </svg>
</a>
<?php endif; ?>

<script>
document.getElementById('menu-mobile')?.addEventListener('click', () => {
    document.getElementById('menu-mobile-conteudo').classList.toggle('hidden');
});

document.querySelectorAll('[data-doc-toggle]').forEach(wrap => {
    const btn = wrap.querySelector('.btn-toggle-doc');
    if (!btn) return;
    btn.addEventListener('click', () => {
        const oculto = wrap.querySelector('.doc-real').classList.contains('hidden');
        wrap.querySelector('.doc-real').classList.toggle('hidden');
        wrap.querySelector('.doc-mask').classList.toggle('hidden');
        btn.textContent = oculto ? 'ocultar' : 'mostrar';
    });
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('<?= base_url('sw.js') ?>').catch(() => {});
    });
}
</script>

<?php // === Scripts customizados antes do </body> === ?>
<?php if (!empty($cfg['tracking_body_extra'])): ?>
    <?= $cfg['tracking_body_extra'] ?>
<?php endif; ?>
</body>
</html>
