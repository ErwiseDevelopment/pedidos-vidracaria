<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php $editando = !empty($categoria); ?>
<h1 class="text-2xl font-bold mb-6"><?= $editando ? 'Editar' : 'Nova' ?> categoria</h1>

<form method="post" action="<?= $editando ? base_url('admin/categorias/atualizar/' . $categoria['id']) : base_url('admin/categorias/salvar') ?>" class="bg-white rounded-xl shadow-sm p-6 max-w-2xl space-y-4">
    <?= csrf_field() ?>
    <div>
        <label class="block text-sm font-medium mb-1">Nome *</label>
        <input type="text" name="nome" value="<?= esc(old('nome', $categoria['nome'] ?? '')) ?>" required class="w-full px-4 py-2 border border-slate-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Slug (deixe em branco para gerar)</label>
        <input type="text" name="slug" value="<?= esc(old('slug', $categoria['slug'] ?? '')) ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Ordem</label>
            <input type="number" name="ordem" value="<?= esc(old('ordem', $categoria['ordem'] ?? 0)) ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Situação</label>
            <select name="situacao" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                <option value="1" <?= ($categoria['situacao'] ?? 1) ? 'selected' : '' ?>>Ativa</option>
                <option value="0" <?= isset($categoria['situacao']) && !$categoria['situacao'] ? 'selected' : '' ?>>Inativa</option>
            </select>
        </div>
    </div>
    <div class="flex gap-2 pt-2">
        <button class="bg-sky-500 hover:bg-sky-600 text-white px-5 py-2 rounded-lg font-medium">Salvar</button>
        <a href="<?= base_url('admin/categorias') ?>" class="px-5 py-2 rounded-lg border border-slate-300 hover:bg-slate-50">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
