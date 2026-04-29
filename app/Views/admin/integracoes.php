<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<div class="mb-6">
    <a href="<?= base_url('admin/configuracoes') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Configurações
    </a>
    <p class="text-sm text-slate-500">
        Cole aqui os IDs das ferramentas de marketing e analytics. Os scripts são carregados automaticamente em todas as páginas do site público (não no painel admin).
    </p>
</div>

<form method="post" action="<?= base_url('admin/configuracoes/integracoes/salvar') ?>" class="space-y-5 max-w-3xl">
    <?= csrf_field() ?>

    <!-- Google -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="h-9 w-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34a853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#fbbc05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#ea4335"/></svg>
            </div>
            <div>
                <h2 class="font-bold text-slate-900">Google</h2>
                <p class="text-xs text-slate-500">Analytics, Tag Manager e verificação de domínio.</p>
            </div>
        </div>
        <div class="p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Google Tag Manager ID</label>
                <input type="text" name="tracking_gtm_id" value="<?= esc($cfg['tracking_gtm_id'] ?? '') ?>" placeholder="GTM-XXXXXXX"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-sm focus:outline-none focus:border-slate-900">
                <p class="text-xs text-slate-500 mt-1">Recomendado se você usa várias ferramentas. Encontra em <a href="https://tagmanager.google.com" target="_blank" class="text-brand hover:underline">tagmanager.google.com</a>.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Google Analytics 4 — Measurement ID</label>
                <input type="text" name="tracking_ga4_id" value="<?= esc($cfg['tracking_ga4_id'] ?? '') ?>" placeholder="G-XXXXXXXXXX"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-sm focus:outline-none focus:border-slate-900">
                <p class="text-xs text-slate-500 mt-1">Use só se NÃO estiver usando GTM. Encontra em <a href="https://analytics.google.com" target="_blank" class="text-brand hover:underline">Admin → Streams de dados</a>.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Search Console — código de verificação</label>
                <input type="text" name="tracking_search_console" value="<?= esc($cfg['tracking_search_console'] ?? '') ?>" placeholder="abcdef1234567890..."
                       class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-xs focus:outline-none focus:border-slate-900">
                <p class="text-xs text-slate-500 mt-1">Apenas o conteúdo da meta tag <code class="text-xs bg-slate-100 px-1 rounded">google-site-verification</code>.</p>
            </div>
        </div>
    </div>

    <!-- Meta -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="h-9 w-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg>
            </div>
            <div>
                <h2 class="font-bold text-slate-900">Meta (Facebook / Instagram)</h2>
                <p class="text-xs text-slate-500">Pixel para anúncios e remarketing.</p>
            </div>
        </div>
        <div class="p-6">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Meta Pixel ID</label>
            <input type="text" name="tracking_meta_pixel" value="<?= esc($cfg['tracking_meta_pixel'] ?? '') ?>" placeholder="123456789012345"
                   class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-sm focus:outline-none focus:border-slate-900">
            <p class="text-xs text-slate-500 mt-1">Apenas o número. Encontra em <a href="https://business.facebook.com/events_manager" target="_blank" class="text-brand hover:underline">business.facebook.com/events_manager</a>.</p>
        </div>
    </div>

    <!-- RD Station -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="h-9 w-9 rounded-lg bg-cyan-50 text-cyan-700 flex items-center justify-center font-bold">
                RD
            </div>
            <div>
                <h2 class="font-bold text-slate-900">RD Station Marketing</h2>
                <p class="text-xs text-slate-500">Tracking de leads e automação.</p>
            </div>
        </div>
        <div class="p-6">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Token público (Public Token)</label>
            <input type="text" name="tracking_rd_token" value="<?= esc($cfg['tracking_rd_token'] ?? '') ?>" placeholder="abc123def456..."
                   class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-xs focus:outline-none focus:border-slate-900">
            <p class="text-xs text-slate-500 mt-1">Encontra em <strong>RD Station → Configurações → Integrações → Token de API público</strong>.</p>
        </div>
    </div>

    <!-- Heatmaps -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="h-9 w-9 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <div>
                <h2 class="font-bold text-slate-900">Heatmaps & gravação</h2>
                <p class="text-xs text-slate-500">Veja como o usuário navega no site.</p>
            </div>
        </div>
        <div class="p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Hotjar Site ID</label>
                <input type="text" name="tracking_hotjar_id" value="<?= esc($cfg['tracking_hotjar_id'] ?? '') ?>" placeholder="1234567"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-sm focus:outline-none focus:border-slate-900">
                <p class="text-xs text-slate-500 mt-1">Apenas o número do site ID. Encontra em <strong>Hotjar → Sites & Organizations</strong>.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Microsoft Clarity ID</label>
                <input type="text" name="tracking_clarity_id" value="<?= esc($cfg['tracking_clarity_id'] ?? '') ?>" placeholder="abcdef1234"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-sm focus:outline-none focus:border-slate-900">
                <p class="text-xs text-slate-500 mt-1">Alternativa gratuita ao Hotjar, da Microsoft. <a href="https://clarity.microsoft.com" target="_blank" class="text-brand hover:underline">clarity.microsoft.com</a>.</p>
            </div>
        </div>
    </div>

    <!-- Scripts customizados -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Scripts customizados</h2>
            <p class="text-xs text-slate-500 mt-0.5">Para qualquer ferramenta não listada acima. Cole o código completo (com tags <code class="text-xs bg-slate-100 px-1 rounded">&lt;script&gt;</code>).</p>
        </div>
        <div class="p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Scripts no <code class="text-xs bg-slate-100 px-1 rounded">&lt;head&gt;</code></label>
                <textarea name="tracking_head_extra" rows="6" placeholder='<script>...</script>&#10;<meta name="..." content="..." />'
                          class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-xs focus:outline-none focus:border-slate-900"><?= esc($cfg['tracking_head_extra'] ?? '') ?></textarea>
                <p class="text-xs text-slate-500 mt-1">Carregado em todas as páginas públicas, dentro do <code class="text-xs bg-slate-100 px-1 rounded">&lt;head&gt;</code>.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Scripts antes do <code class="text-xs bg-slate-100 px-1 rounded">&lt;/body&gt;</code></label>
                <textarea name="tracking_body_extra" rows="4" placeholder='<script>...</script>'
                          class="w-full px-3 py-2 border border-slate-300 rounded-md font-mono text-xs focus:outline-none focus:border-slate-900"><?= esc($cfg['tracking_body_extra'] ?? '') ?></textarea>
                <p class="text-xs text-slate-500 mt-1">Útil para chats (JivoChat, Tawk.to), widgets de prova social, etc.</p>
            </div>
        </div>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm flex items-start gap-3">
        <svg class="h-5 w-5 flex-shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div class="text-amber-900">
            <strong>Cole apenas códigos confiáveis.</strong> Os scripts são executados no navegador dos seus visitantes — código malicioso pode roubar dados, redirecionar para sites falsos ou desconfigurar o site. Em caso de dúvida, deixe em branco.
        </div>
    </div>

    <div class="flex justify-end">
        <button class="bg-slate-900 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-slate-800 transition">
            Salvar integrações
        </button>
    </div>
</form>

<?= $this->endSection() ?>
