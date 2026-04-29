<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <h1 class="text-2xl font-bold mb-1">Criar conta</h1>
        <p class="text-sm text-slate-500 mb-6">Cadastre-se para acompanhar seus orçamentos.</p>

        <form method="post" action="<?= base_url('cliente/cadastro') ?>" class="space-y-5">
            <?= csrf_field() ?>

            <?= view('partials/campos_cliente', ['prefixo' => 'campo', 'tema' => 'claro', 'incluir_observacoes_cliente' => true]) ?>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Senha <span class="text-red-500">*</span></label>
                <input type="password" name="senha" required minlength="6" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                <p class="text-xs text-slate-500 mt-1">Mínimo 6 caracteres</p>
            </div>

            <label class="flex items-start gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                <input type="checkbox" name="consentimento" value="1" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand">
                <span class="text-sm text-slate-700 leading-relaxed">
                    Li e aceito a <a href="<?= base_url('privacidade') ?>" target="_blank" class="text-brand font-medium hover:underline">Política de Privacidade</a>
                    e autorizo o tratamento dos meus dados conforme a LGPD para emissão de orçamentos e contato.
                </span>
            </label>

            <button class="w-full btn-brand text-white font-semibold py-3 rounded-xl">Cadastrar</button>
        </form>

        <p class="text-sm text-slate-500 text-center mt-6">
            Já tem conta? <a href="<?= base_url('cliente/login') ?>" class="text-brand font-medium">Entrar</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
