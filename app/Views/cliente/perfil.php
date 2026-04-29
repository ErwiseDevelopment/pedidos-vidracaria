<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?= view('partials/cliente_nav') ?>

<div class="max-w-3xl mx-auto px-4 pb-10">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Meu perfil</h1>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-6">
        <h2 class="font-semibold text-slate-900 mb-4">Dados cadastrados</h2>
        <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div><dt class="text-xs text-slate-500">Nome</dt><dd class="font-medium"><?= esc($cliente['nome']) ?></dd></div>
            <div><dt class="text-xs text-slate-500">Tipo</dt><dd><?= ($cliente['tipo_pessoa'] ?? 'fisica') === 'juridica' ? 'Pessoa Jurídica' : 'Pessoa Física' ?></dd></div>
            <?php if (!empty($cliente['documento'])): ?>
                <div>
                    <dt class="text-xs text-slate-500"><?= ($cliente['tipo_pessoa'] ?? '') === 'juridica' ? 'CNPJ' : 'CPF' ?></dt>
                    <dd><?= documento_revelavel($cliente['documento']) ?></dd>
                </div>
            <?php endif; ?>
            <div><dt class="text-xs text-slate-500">E-mail</dt><dd><?= esc($cliente['email']) ?></dd></div>
            <?php if (!empty($cliente['telefone'])): ?>
                <div><dt class="text-xs text-slate-500">Telefone</dt><dd><?= esc($cliente['telefone']) ?></dd></div>
            <?php endif; ?>
            <?php if (!empty($cliente['cidade'])): ?>
                <div><dt class="text-xs text-slate-500">Cidade</dt><dd><?= esc($cliente['cidade']) ?><?php if (!empty($cliente['estado'])): ?> / <?= esc($cliente['estado']) ?><?php endif; ?></dd></div>
            <?php endif; ?>
        </dl>
    </div>

    <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
        <h2 class="font-semibold text-red-900 mb-2 flex items-center gap-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Excluir minha conta
        </h2>
        <p class="text-sm text-red-800 mb-4">
            Esta ação é <strong>irreversível</strong>. Seus dados pessoais (nome, e-mail, CPF/CNPJ, telefone, endereço)
            serão anonimizados e a conta desativada. Os orçamentos passados serão mantidos no nosso histórico
            <strong>sem qualquer identificação pessoal</strong>, conforme nossas obrigações legais e fiscais.
        </p>
        <p class="text-sm text-red-800 mb-4">
            Para confirmar, digite <strong class="font-mono bg-white px-2 py-0.5 rounded">EXCLUIR</strong> no campo abaixo:
        </p>
        <form method="post" action="<?= base_url('cliente/perfil/excluir') ?>" onsubmit="return confirm('Tem certeza? Esta ação não pode ser desfeita.');" class="flex gap-2">
            <?= csrf_field() ?>
            <input type="text" name="confirma" required pattern="EXCLUIR" placeholder="Digite EXCLUIR" class="flex-1 px-4 py-2.5 border border-red-300 bg-white rounded-xl focus:outline-none focus:ring-2 focus:ring-red-300">
            <button class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl">Excluir conta</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
