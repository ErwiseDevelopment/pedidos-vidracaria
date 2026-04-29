<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php
$urlPublico = base_url('orcamento/' . $orcamento['codigo']);
$contaCriada = session()->getFlashdata('conta_criada');
$contaExistente = session()->getFlashdata('conta_existente');
?>

<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="text-center mb-8">
        <div class="inline-flex h-20 w-20 rounded-full bg-emerald-50 text-emerald-600 items-center justify-center mb-5">
            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Orçamento enviado!</h1>
        <p class="text-slate-600">Recebemos sua solicitação. Responderemos em até 24h.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-4 text-center">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Código do orçamento</div>
        <div class="text-3xl font-bold text-brand mt-1 font-mono"><?= esc($orcamento['codigo']) ?></div>
    </div>

    <?php if ($contaCriada): ?>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 mb-6">
            <div class="flex items-start gap-3 mb-4">
                <div class="h-10 w-10 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-1">
                    <div class="font-semibold text-emerald-900">Conta criada para você</div>
                    <p class="text-sm text-emerald-800 mt-1">Para acompanhar este e os próximos orçamentos, você já está logado. Anote suas credenciais abaixo:</p>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 space-y-3 border border-emerald-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0 flex-1">
                        <div class="text-xs text-slate-500">E-mail (login)</div>
                        <div class="font-mono text-sm break-all" id="conta-email"><?= esc($contaCriada['email']) ?></div>
                    </div>
                    <button type="button" onclick="copiarTexto('conta-email', this)" class="text-xs bg-slate-100 hover:bg-slate-200 px-2.5 py-1.5 rounded-lg flex-shrink-0">Copiar</button>
                </div>
                <div class="flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                    <div class="min-w-0 flex-1">
                        <div class="text-xs text-slate-500">Senha temporária</div>
                        <div class="font-mono text-lg font-bold tracking-wider" id="conta-senha"><?= esc($contaCriada['senha']) ?></div>
                    </div>
                    <button type="button" onclick="copiarTexto('conta-senha', this)" class="text-xs bg-slate-100 hover:bg-slate-200 px-2.5 py-1.5 rounded-lg flex-shrink-0">Copiar</button>
                </div>
            </div>

            <p class="text-xs text-emerald-800 mt-3">
                <strong>Importante:</strong> guarde a senha — ela não será mostrada novamente. Recomendamos
                <a href="<?= base_url('cliente/perfil') ?>" class="font-semibold underline">alterar a senha no seu perfil</a> após o primeiro acesso.
            </p>
        </div>
    <?php elseif ($contaExistente): ?>
        <div class="bg-sky-50 border border-sky-200 rounded-2xl p-5 mb-6 flex items-start gap-3">
            <svg class="h-5 w-5 text-sky-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <div class="font-semibold text-sky-900">Conta vinculada</div>
                <p class="text-sm text-sky-800 mt-1">
                    Já existe uma conta com esse e-mail. Vinculamos esse orçamento à sua conta.
                    <a href="<?= base_url('cliente/login') ?>" class="font-semibold underline">Faça login</a> para ver todos os seus orçamentos.
                </p>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-sky-50 border border-sky-200 rounded-2xl p-5 mb-6">
        <div class="flex items-start gap-3 mb-3">
            <svg class="h-5 w-5 text-sky-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            <div>
                <div class="font-semibold text-sky-900">Acompanhe a qualquer momento</div>
                <div class="text-sm text-sky-800 mt-0.5">Salve este link nos favoritos. Quando respondermos, você verá o valor final, formas de pagamento e poderá aprovar ou recusar.</div>
            </div>
        </div>
        <div class="flex gap-2">
            <input type="text" id="link-publico" value="<?= esc($urlPublico) ?>" readonly
                   class="flex-1 px-3 py-2 bg-white border border-sky-200 rounded-lg text-sm font-mono text-slate-700">
            <button type="button" onclick="copiarLink()" id="btn-copiar"
                    class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg flex-shrink-0 inline-flex items-center gap-1.5">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                Copiar
            </button>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-2">
        <a href="<?= base_url('orcamento/' . $orcamento['codigo']) ?>" class="flex-1 btn-brand text-white text-center px-6 py-3 rounded-xl font-semibold inline-flex items-center justify-center gap-2">
            Ver meu orçamento agora
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="<?= base_url('/') ?>" class="px-6 py-3 border border-slate-200 rounded-xl text-center hover:bg-slate-50 font-medium">Voltar à home</a>
    </div>

    <?php if (! logado_cliente()): ?>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 mt-6 text-center">
            <p class="text-sm text-slate-600">
                Quer ver todos os seus orçamentos em um só lugar?
                <a href="<?= base_url('cliente/cadastro') ?>" class="text-brand font-semibold hover:underline">Criar conta</a>
            </p>
        </div>
    <?php endif; ?>
</div>

<script>
function copiarTexto(elId, btn) {
    const el = document.getElementById(elId);
    if (!el) return;
    navigator.clipboard.writeText(el.textContent.trim()).then(() => {
        const txt = btn.textContent;
        btn.textContent = 'Copiado!';
        btn.classList.add('bg-emerald-600', 'text-white');
        btn.classList.remove('bg-slate-100', 'hover:bg-slate-200');
        setTimeout(() => {
            btn.textContent = txt;
            btn.classList.remove('bg-emerald-600', 'text-white');
            btn.classList.add('bg-slate-100', 'hover:bg-slate-200');
        }, 2000);
    });
}

function copiarLink() {
    const input = document.getElementById('link-publico');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
        const btn = document.getElementById('btn-copiar');
        const txt = btn.innerHTML;
        btn.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Copiado!';
        btn.classList.add('bg-emerald-600');
        btn.classList.remove('bg-slate-900', 'hover:bg-slate-800');
        setTimeout(() => {
            btn.innerHTML = txt;
            btn.classList.remove('bg-emerald-600');
            btn.classList.add('bg-slate-900', 'hover:bg-slate-800');
        }, 2000);
    });
}
</script>

<?= $this->endSection() ?>
