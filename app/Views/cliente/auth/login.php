<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold mb-1">Entrar</h1>
        <p class="text-sm text-slate-500 mb-6">Acesse sua conta para acompanhar orçamentos.</p>

        <form method="post" action="<?= base_url('cliente/login') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                <input type="email" name="email" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none ring-brand">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Senha</label>
                <input type="password" name="senha" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none ring-brand">
            </div>
            <button class="w-full btn-brand text-white font-medium py-2.5 rounded-lg">Entrar</button>
        </form>

        <p class="text-sm text-slate-500 text-center mt-6">
            Não tem conta?
            <a href="<?= base_url('cliente/cadastro') ?>" class="text-brand font-medium">Cadastre-se</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
