<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<h1 class="text-2xl font-bold mb-6">Configurações do site</h1>

<div class="grid md:grid-cols-2 gap-4 mb-6">
    <a href="<?= base_url('admin/configuracoes/tema') ?>" class="block bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-xl p-5 hover:shadow-md transition group">
        <div class="flex items-center gap-4">
            <div class="bg-white/10 p-2.5 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h7"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold">Conteúdo da home</div>
                <div class="text-sm text-slate-300">Quais seções aparecem na página inicial.</div>
            </div>
            <svg class="h-5 w-5 text-slate-400 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </div>
    </a>

    <a href="<?= base_url('admin/configuracoes/integracoes') ?>" class="block bg-gradient-to-r from-emerald-700 to-emerald-600 text-white rounded-xl p-5 hover:shadow-md transition group">
        <div class="flex items-center gap-4">
            <div class="bg-white/10 p-2.5 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold">Integrações & marketing</div>
                <div class="text-sm text-emerald-100">Google Analytics, Meta Pixel, RD Station…</div>
            </div>
            <svg class="h-5 w-5 text-emerald-200 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </div>
    </a>
</div>

<form method="post" enctype="multipart/form-data" action="<?= base_url('admin/configuracoes/salvar') ?>" class="space-y-6 max-w-3xl">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h2 class="font-semibold border-b pb-2">Identidade</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nome do site</label>
                <input type="text" name="site_nome" value="<?= esc($cfg['site_nome'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Slogan</label>
                <input type="text" name="site_slogan" value="<?= esc($cfg['site_slogan'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Descrição</label>
                <textarea name="site_descricao" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg"><?= esc($cfg['site_descricao'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Cor primária</label>
                <input type="color" name="cor_primaria" value="<?= esc($cfg['cor_primaria'] ?? '#0ea5e9') ?>" class="h-10 w-20 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full text-sm">
                <?php if (!empty($cfg['logo'])): ?>
                    <img src="<?= esc(upload_url($cfg['logo'])) ?>" class="mt-2 h-12">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Favicon</label>
                <input type="file" name="favicon" accept=".ico,.png,.svg,.jpg,.jpeg,.webp,image/*" class="w-full text-sm">
                <?php if (!empty($cfg['favicon'])): ?>
                    <div class="mt-2 flex items-center gap-2">
                        <img src="<?= esc(upload_url($cfg['favicon'])) ?>" class="h-8 w-8 rounded border border-slate-200">
                        <span class="text-xs text-slate-500">favicon atual</span>
                    </div>
                <?php endif; ?>
                <p class="text-xs text-slate-500 mt-1">Ícone exibido na aba do navegador. PNG/SVG/ICO até 1 MB.</p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Banner da home</label>
                <input type="file" name="banner" accept="image/*" class="w-full text-sm">
                <?php if (!empty($cfg['banner'])): ?>
                    <img src="<?= esc(upload_url($cfg['banner'])) ?>" class="mt-2 h-16 rounded">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Título do banner</label>
                <input type="text" name="banner_titulo" value="<?= esc($cfg['banner_titulo'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Subtítulo do banner</label>
                <input type="text" name="banner_subtitulo" value="<?= esc($cfg['banner_subtitulo'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h2 class="font-semibold border-b pb-2">Contato</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Telefone</label>
                <input type="text" name="contato_telefone" value="<?= esc($cfg['contato_telefone'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">WhatsApp (com DDI/DDD, só números)</label>
                <input type="text" name="contato_whatsapp" value="<?= esc($cfg['contato_whatsapp'] ?? '') ?>" placeholder="5511999999999" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">E-mail</label>
                <input type="email" name="contato_email" value="<?= esc($cfg['contato_email'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Endereço</label>
                <input type="text" name="contato_endereco" value="<?= esc($cfg['contato_endereco'] ?? '') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h2 class="font-semibold border-b pb-2">Formas de pagamento</h2>
        <p class="text-sm text-slate-500">Defina os meios aceitos. Você pode ajustar por orçamento ao responder.</p>

        <div class="grid md:grid-cols-3 gap-3">
            <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition">
                <input type="checkbox" name="pagamento_aceita_pix" value="1" <?= ($cfg['pagamento_aceita_pix'] ?? '1') === '1' ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                <div>
                    <div class="font-semibold text-slate-900">PIX</div>
                    <div class="text-xs text-slate-500">À vista, sem taxa</div>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition">
                <input type="checkbox" name="pagamento_aceita_cartao" value="1" <?= ($cfg['pagamento_aceita_cartao'] ?? '1') === '1' ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                <div>
                    <div class="font-semibold text-slate-900">Cartão de crédito</div>
                    <div class="text-xs text-slate-500">Parcelado em até X vezes</div>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition">
                <input type="checkbox" name="pagamento_aceita_dinheiro" value="1" <?= ($cfg['pagamento_aceita_dinheiro'] ?? '1') === '1' ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                <div>
                    <div class="font-semibold text-slate-900">Dinheiro</div>
                    <div class="text-xs text-slate-500">Pago no ato</div>
                </div>
            </label>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Chave PIX</label>
                <input type="text" name="pagamento_pix_chave" value="<?= esc($cfg['pagamento_pix_chave'] ?? '') ?>" placeholder="CPF/CNPJ, e-mail ou telefone" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                <p class="text-xs text-slate-500 mt-1">Mostrada ao cliente quando ele escolher PIX.</p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Desconto à vista no PIX (%)</label>
                <div class="relative">
                    <input type="number" min="0" max="50" step="0.5" name="pagamento_pix_desconto_percentual" value="<?= esc($cfg['pagamento_pix_desconto_percentual'] ?? '5') ?>" class="w-full px-4 py-2 pr-8 border border-slate-300 rounded-lg">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500">%</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">Aplicado automaticamente quando cliente escolher PIX no momento da aprovação. Use 0 para desativar.</p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Cartão — máximo de parcelas</label>
                <input type="number" name="pagamento_max_parcelas" min="1" max="24" value="<?= esc($cfg['pagamento_max_parcelas'] ?? '6') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                <p class="text-xs text-slate-500 mt-1">Número padrão. Pode ajustar por orçamento.</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Observações sobre pagamento</label>
                <textarea name="pagamento_observacoes" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg" placeholder="Ex: Acima de 3 parcelas, juros de 1,5%/mês."><?= esc($cfg['pagamento_observacoes'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h2 class="font-semibold border-b pb-2">Área de atendimento</h2>
        <p class="text-sm text-slate-500">Defina as cidades atendidas. Quando o cliente preencher um CEP fora dessa lista, vê um aviso.</p>

        <div>
            <label class="block text-sm font-medium mb-1">Cidades atendidas</label>
            <textarea name="area_cidades_atendidas" rows="6" class="w-full px-4 py-2 border border-slate-300 rounded-lg font-mono text-sm" placeholder="São Paulo&#10;Osasco&#10;Guarulhos&#10;Barueri"><?= esc($cfg['area_cidades_atendidas'] ?? '') ?></textarea>
            <p class="text-xs text-slate-500 mt-1">Uma cidade por linha. Não diferencia maiúsculas/minúsculas. Deixe vazio para atender qualquer cidade.</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mensagem para clientes fora da área</label>
            <input type="text" name="area_aviso_fora_regiao" value="<?= esc($cfg['area_aviso_fora_regiao'] ?? 'Sua cidade está fora da nossa área de atendimento padrão. Você ainda pode solicitar o orçamento — entraremos em contato.') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <h2 class="font-semibold border-b pb-2">Prova social na home</h2>
        <p class="text-sm text-slate-500 -mt-2">Estes números aparecem na home como "trust strip". Deixe em branco para ocultar a seção.</p>
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Anos de mercado</label>
                <input type="text" name="home_stats_anos" value="<?= esc($cfg['home_stats_anos'] ?? '') ?>" placeholder="Ex: 15" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Obras realizadas</label>
                <input type="text" name="home_stats_obras" value="<?= esc($cfg['home_stats_obras'] ?? '') ?>" placeholder="Ex: 1200" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Clientes atendidos</label>
                <input type="text" name="home_stats_clientes" value="<?= esc($cfg['home_stats_clientes'] ?? '') ?>" placeholder="Ex: 800" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
            </div>
        </div>

        <h2 class="font-semibold border-b pb-2 pt-4">Depoimentos (até 3)</h2>
        <p class="text-sm text-slate-500 -mt-2">Adicione depoimentos reais de clientes. Apenas depoimentos com texto preenchido aparecem na home.</p>

        <?php for ($i = 1; $i <= 3; $i++): ?>
            <div class="border border-slate-200 rounded-lg p-4 space-y-3">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Depoimento #<?= $i ?></div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Texto</label>
                    <textarea name="home_dep<?= $i ?>_texto" rows="3" placeholder="O que o cliente disse..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"><?= esc($cfg['home_dep' . $i . '_texto'] ?? '') ?></textarea>
                </div>
                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nome</label>
                        <input type="text" name="home_dep<?= $i ?>_autor" value="<?= esc($cfg['home_dep' . $i . '_autor'] ?? '') ?>" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Cidade</label>
                        <input type="text" name="home_dep<?= $i ?>_cidade" value="<?= esc($cfg['home_dep' . $i . '_cidade'] ?? '') ?>" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <button class="bg-sky-500 hover:bg-sky-600 text-white px-6 py-2 rounded-lg font-medium">Salvar configurações</button>
</form>

<?= $this->endSection() ?>
