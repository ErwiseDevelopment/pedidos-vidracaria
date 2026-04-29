<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php $editando = !empty($usuario); ?>
<h1 class="text-2xl font-bold mb-6"><?= $editando ? 'Editar' : 'Novo' ?> usuário</h1>

<form method="post" action="<?= $editando ? base_url('admin/usuarios/atualizar/' . $usuario['id']) : base_url('admin/usuarios/salvar') ?>" class="bg-white rounded-xl shadow-sm p-6 max-w-2xl space-y-4">
    <?= csrf_field() ?>
    <div>
        <label class="block text-sm font-medium mb-1">Nome *</label>
        <input type="text" name="nome" value="<?= esc(old('nome', $usuario['nome'] ?? '')) ?>" required class="w-full px-4 py-2 border border-slate-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">E-mail *</label>
        <input type="email" name="email" value="<?= esc(old('email', $usuario['email'] ?? '')) ?>" required class="w-full px-4 py-2 border border-slate-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">WhatsApp</label>
        <input type="text" name="whatsapp" value="<?= esc(old('whatsapp', $usuario['whatsapp'] ?? '')) ?>" placeholder="(11) 99999-9999" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
        <p class="text-xs text-slate-500 mt-1">Usado para receber notificações automáticas (novos orçamentos, visitas, etc.).</p>
    </div>
    <label class="flex items-center gap-2.5 p-3 border-2 border-slate-200 rounded-lg cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
        <input type="checkbox" name="recebe_notificacoes" value="1" <?= (int) ($usuario['recebe_notificacoes'] ?? 1) ? 'checked' : '' ?> class="h-4 w-4 text-emerald-600">
        <div>
            <div class="font-medium text-sm">Recebe notificações por WhatsApp</div>
            <div class="text-xs text-slate-500">Quando desligado, este usuário não recebe alertas automáticos.</div>
        </div>
    </label>
    <div>
        <label class="block text-sm font-medium mb-1">Senha <?= $editando ? '(deixe em branco para manter)' : '*' ?></label>
        <input type="password" name="senha" <?= $editando ? '' : 'required' ?> minlength="6" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Tipo *</label>
        <?php $tipoAtual = old('tipo', $usuario['tipo'] ?? 'admin'); ?>
        <select name="tipo" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            <option value="admin"      <?= $tipoAtual === 'admin'      ? 'selected' : '' ?>>Administrador (acesso total)</option>
            <option value="vidraceiro" <?= $tipoAtual === 'vidraceiro' ? 'selected' : '' ?>>Vidraceiro (visitas e pedidos)</option>
        </select>
        <p class="text-xs text-slate-500 mt-1">Vidraceiros podem consultar orçamentos, executar visitas técnicas e finalizar pedidos.</p>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Situação</label>
        <select name="situacao" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            <option value="1" <?= ($usuario['situacao'] ?? 1) ? 'selected' : '' ?>>Ativo</option>
            <option value="0" <?= isset($usuario['situacao']) && !$usuario['situacao'] ? 'selected' : '' ?>>Inativo</option>
        </select>
    </div>
    <div class="flex gap-2 pt-2">
        <button class="bg-sky-500 hover:bg-sky-600 text-white px-5 py-2 rounded-lg font-medium">Salvar</button>
        <a href="<?= base_url('admin/usuarios') ?>" class="px-5 py-2 rounded-lg border border-slate-300 hover:bg-slate-50">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
