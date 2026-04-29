<?php
// Espera $tel, $nome, $mensagemPadrao, $tipo, $id, $voltar
?>
<div id="modal-whatsapp" class="hidden fixed inset-0 bg-slate-900/50 z-50 items-center justify-center p-4" onclick="if(event.target===this) fecharModalWhats()">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full">
        <form method="post" action="<?= base_url('admin/whatsapp/enviar-manual') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="referencia_tipo" value="<?= esc($tipo) ?>">
            <input type="hidden" name="referencia_id" value="<?= esc($id) ?>">
            <input type="hidden" name="voltar" value="<?= esc($voltar) ?>">

            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-bold text-lg text-slate-900 flex items-center gap-2">
                    <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487 1.71.74 2.978 1.182 3.995 1.513 1.677.534 3.205.459 4.412.279 1.346-.201 2.873-1.175 3.276-2.31.405-1.135.405-2.107.284-2.31-.121-.205-.444-.328-.928-.574m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/></svg>
                    Enviar WhatsApp
                </h2>
            </div>

            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Para</label>
                        <input type="text" value="<?= esc($nome) ?>" disabled class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm text-slate-700">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                        <input type="text" name="numero" value="<?= esc($tel) ?>" required class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Mensagem</label>
                    <textarea name="texto" rows="6" required class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm"><?= esc($mensagemPadrao) ?></textarea>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="fecharModalWhats()" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium hover:bg-slate-50">Cancelar</button>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">Enviar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalWhats() { const m = document.getElementById('modal-whatsapp'); m.classList.remove('hidden'); m.classList.add('flex'); }
function fecharModalWhats() { const m = document.getElementById('modal-whatsapp'); m.classList.add('hidden'); m.classList.remove('flex'); }
</script>
