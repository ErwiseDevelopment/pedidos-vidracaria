<?php
/**
 * Partial de campos do cliente (PF/PJ, documento, endereço completo).
 * Variáveis esperadas:
 *   $dados   = array com valores atuais (nome, documento, etc) — pode estar vazio
 *   $prefixo = prefixo do id dos campos (default "campo")
 *   $tema    = "claro" (input bg-slate-50) ou "branco" (bg-white)
 */
$dados   = $dados ?? [];
$prefixo = $prefixo ?? 'campo';
$tema    = $tema ?? 'claro';
$bg      = $tema === 'branco' ? 'bg-white' : 'bg-slate-50';
$cls     = "w-full px-4 py-2.5 border border-slate-200 $bg rounded-xl ring-brand";
$lbl     = 'block text-sm font-medium text-slate-700 mb-1.5';
?>
<div class="grid md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="<?= $lbl ?>">Tipo de pessoa</label>
        <div class="inline-flex bg-slate-100 rounded-xl p-1">
            <label class="px-4 py-1.5 rounded-lg cursor-pointer text-sm font-medium has-[:checked]:bg-white has-[:checked]:shadow-sm has-[:checked]:text-slate-900 text-slate-600">
                <input type="radio" name="tipo_pessoa" value="fisica" class="sr-only" id="<?= $prefixo ?>-tipo-fisica" <?= ($dados['tipo_pessoa'] ?? 'fisica') === 'fisica' ? 'checked' : '' ?>>
                Pessoa Física
            </label>
            <label class="px-4 py-1.5 rounded-lg cursor-pointer text-sm font-medium has-[:checked]:bg-white has-[:checked]:shadow-sm has-[:checked]:text-slate-900 text-slate-600">
                <input type="radio" name="tipo_pessoa" value="juridica" class="sr-only" id="<?= $prefixo ?>-tipo-juridica" <?= ($dados['tipo_pessoa'] ?? '') === 'juridica' ? 'checked' : '' ?>>
                Pessoa Jurídica
            </label>
        </div>
    </div>

    <div class="md:col-span-2 grid md:grid-cols-2 gap-4 pj-fields" style="display:none">
        <div>
            <label class="<?= $lbl ?>">Razão Social</label>
            <input type="text" name="razao_social" id="<?= $prefixo ?>-razao_social" value="<?= esc($dados['razao_social'] ?? '') ?>" class="<?= $cls ?>">
        </div>
        <div>
            <label class="<?= $lbl ?>">Nome Fantasia</label>
            <input type="text" name="nome_fantasia" id="<?= $prefixo ?>-nome_fantasia" value="<?= esc($dados['nome_fantasia'] ?? '') ?>" class="<?= $cls ?>">
        </div>
    </div>

    <div>
        <label class="<?= $lbl ?>"><span class="rotulo-nome">Nome completo</span> <span class="text-red-500">*</span></label>
        <input type="text" name="nome" id="<?= $prefixo ?>-nome" value="<?= esc($dados['nome'] ?? old('nome')) ?>" required class="<?= $cls ?>">
    </div>
    <div>
        <label class="<?= $lbl ?>"><span class="rotulo-doc">CPF</span> <span class="text-slate-400 text-xs font-normal">(opcional)</span></label>
        <input type="text" name="documento" id="<?= $prefixo ?>-documento" value="<?= esc($dados['documento'] ?? old('documento')) ?>" class="<?= $cls ?>" placeholder="000.000.000-00">
    </div>

    <div>
        <label class="<?= $lbl ?>">E-mail <span class="text-red-500">*</span></label>
        <input type="email" name="email" id="<?= $prefixo ?>-email" value="<?= esc($dados['email'] ?? old('email')) ?>" required class="<?= $cls ?>">
    </div>
    <div>
        <label class="<?= $lbl ?>">Telefone <span class="text-red-500">*</span></label>
        <input type="tel" name="telefone" id="<?= $prefixo ?>-telefone" value="<?= esc($dados['telefone'] ?? old('telefone')) ?>" required class="<?= $cls ?>" placeholder="(11) 99999-9999">
    </div>

    <div>
        <label class="<?= $lbl ?>">CEP</label>
        <div class="relative">
            <input type="text" name="cep" id="<?= $prefixo ?>-cep" value="<?= esc($dados['cep'] ?? old('cep')) ?>" class="<?= $cls ?> pr-10" placeholder="00000-000" maxlength="9">
            <div id="<?= $prefixo ?>-cep-loading" class="absolute right-3 top-1/2 -translate-y-1/2 hidden">
                <svg class="animate-spin h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-1">Preenche o endereço automaticamente</p>
        <div id="<?= $prefixo ?>-area-aviso" class="hidden mt-2 text-sm bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-3 py-2"></div>
    </div>
    <div class="grid grid-cols-3 gap-2">
        <div class="col-span-2">
            <label class="<?= $lbl ?>">Cidade</label>
            <input type="text" name="cidade" id="<?= $prefixo ?>-cidade" value="<?= esc($dados['cidade'] ?? old('cidade')) ?>" class="<?= $cls ?>">
        </div>
        <div>
            <label class="<?= $lbl ?>">UF</label>
            <input type="text" name="estado" id="<?= $prefixo ?>-estado" value="<?= esc($dados['estado'] ?? old('estado')) ?>" maxlength="2" class="<?= $cls ?> uppercase">
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="<?= $lbl ?>">Endereço (rua/avenida)</label>
        <input type="text" name="endereco" id="<?= $prefixo ?>-endereco" value="<?= esc($dados['endereco'] ?? old('endereco')) ?>" class="<?= $cls ?>">
    </div>
    <div class="grid grid-cols-3 gap-2 md:col-span-2">
        <div>
            <label class="<?= $lbl ?>">Número</label>
            <input type="text" name="numero" id="<?= $prefixo ?>-numero" value="<?= esc($dados['numero'] ?? old('numero')) ?>" class="<?= $cls ?>">
        </div>
        <div class="col-span-2">
            <label class="<?= $lbl ?>">Complemento</label>
            <input type="text" name="complemento" id="<?= $prefixo ?>-complemento" value="<?= esc($dados['complemento'] ?? old('complemento')) ?>" class="<?= $cls ?>" placeholder="Apto, bloco, sala...">
        </div>
    </div>
    <div class="md:col-span-2">
        <label class="<?= $lbl ?>">Bairro</label>
        <input type="text" name="bairro" id="<?= $prefixo ?>-bairro" value="<?= esc($dados['bairro'] ?? old('bairro')) ?>" class="<?= $cls ?>">
    </div>

    <?php if (!empty($incluir_observacoes_cliente)): ?>
    <div class="md:col-span-2">
        <label class="<?= $lbl ?>">Observações do cliente</label>
        <textarea name="observacoes" id="<?= $prefixo ?>-observacoes" rows="3" class="<?= $cls ?>" placeholder="Preferências, restrições, contatos adicionais..."><?= esc($dados['observacoes'] ?? old('observacoes')) ?></textarea>
    </div>
    <?php endif; ?>
</div>

<script>
(function() {
    const px = '<?= $prefixo ?>';
    const radios = document.querySelectorAll(`input[name="tipo_pessoa"]`);
    const pjBlocks = document.querySelectorAll('.pj-fields');
    const rotuloNome = document.querySelectorAll('.rotulo-nome');
    const rotuloDoc  = document.querySelectorAll('.rotulo-doc');

    function aplicarTipo() {
        const checked = document.querySelector(`input[name="tipo_pessoa"]:checked`);
        const tipo = checked ? checked.value : 'fisica';
        pjBlocks.forEach(b => b.style.display = tipo === 'juridica' ? 'grid' : 'none');
        rotuloNome.forEach(el => el.textContent = tipo === 'juridica' ? 'Responsável / Contato' : 'Nome completo');
        rotuloDoc.forEach(el => el.textContent = tipo === 'juridica' ? 'CNPJ' : 'CPF');
        const docField = document.getElementById(px + '-documento');
        if (docField) docField.placeholder = tipo === 'juridica' ? '00.000.000/0000-00' : '000.000.000-00';
    }
    radios.forEach(r => r.addEventListener('change', aplicarTipo));
    aplicarTipo();

    // Máscaras simples
    const maskCEP = (v) => v.replace(/\D/g, '').replace(/^(\d{5})(\d)/, '$1-$2').slice(0, 9);
    const maskCPF = (v) => v.replace(/\D/g, '').replace(/^(\d{3})(\d)/, '$1.$2').replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3').replace(/\.(\d{3})(\d)/, '.$1-$2').slice(0, 14);
    const maskCNPJ = (v) => v.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1.$2').replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3').replace(/\.(\d{3})(\d)/, '.$1/$2').replace(/(\d{4})(\d)/, '$1-$2').slice(0, 18);
    const maskTel = (v) => {
        v = v.replace(/\D/g, '').slice(0, 11);
        if (v.length > 10) return v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
        if (v.length > 6)  return v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
        if (v.length > 2)  return v.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
        return v;
    };

    const cep = document.getElementById(px + '-cep');
    const doc = document.getElementById(px + '-documento');
    const tel = document.getElementById(px + '-telefone');
    const uf  = document.getElementById(px + '-estado');

    cep && cep.addEventListener('input', (e) => { e.target.value = maskCEP(e.target.value); if (e.target.value.length === 9) buscarCEP(e.target.value); });
    doc && doc.addEventListener('input', (e) => {
        const tipo = document.querySelector(`input[name="tipo_pessoa"]:checked`)?.value || 'fisica';
        e.target.value = tipo === 'juridica' ? maskCNPJ(e.target.value) : maskCPF(e.target.value);
    });
    tel && tel.addEventListener('input', (e) => e.target.value = maskTel(e.target.value));
    uf  && uf.addEventListener('input', (e) => e.target.value = e.target.value.toUpperCase().replace(/[^A-Z]/g, '').slice(0, 2));

    async function buscarCEP(valor) {
        const cepLimpo = valor.replace(/\D/g, '');
        if (cepLimpo.length !== 8) return;
        const loader = document.getElementById(px + '-cep-loading');
        loader && loader.classList.remove('hidden');
        try {
            const r = await fetch(`https://viacep.com.br/ws/${cepLimpo}/json/`);
            const d = await r.json();
            if (d.erro) return;
            const setForce = (id, v) => { const el = document.getElementById(px + '-' + id); if (el) el.value = v || ''; };
            setForce('endereco', d.logradouro);
            setForce('bairro', d.bairro);
            setForce('cidade', d.localidade);
            setForce('estado', d.uf);
            const num = document.getElementById(px + '-numero');
            if (num) num.focus();
            verificarAreaAtendida(d.localidade);
        } catch (e) {} finally {
            loader && loader.classList.add('hidden');
        }
    }

    const CIDADES_ATENDIDAS = <?= json_encode(
        array_filter(array_map('trim', explode("\n", (string) config_site('area_cidades_atendidas'))))
    , JSON_UNESCAPED_UNICODE) ?>;
    const AVISO_FORA_AREA = <?= json_encode((string) config_site('area_aviso_fora_regiao', 'Sua cidade está fora da nossa área de atendimento padrão. Você ainda pode solicitar o orçamento — entraremos em contato.')) ?>;

    function normalizar(s) {
        return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
    }

    function verificarAreaAtendida(cidade) {
        const aviso = document.getElementById(px + '-area-aviso');
        if (!aviso) return;
        if (!CIDADES_ATENDIDAS.length) { aviso.classList.add('hidden'); return; }
        const c = normalizar(cidade);
        const atende = CIDADES_ATENDIDAS.some(x => normalizar(x) === c);
        if (atende) {
            aviso.classList.add('hidden');
            aviso.classList.remove('bg-amber-50', 'border-amber-200', 'text-amber-800');
        } else {
            aviso.classList.remove('hidden');
            aviso.textContent = AVISO_FORA_AREA;
        }
    }
})();
</script>
