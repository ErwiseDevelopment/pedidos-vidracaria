<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php
$cfg = config_site();
$nome = $cfg['site_nome'] ?? 'Vidraçaria';
$emailContato = $cfg['contato_email'] ?? 'contato@vidracaria.local';
$enderecoEmpresa = $cfg['contato_endereco'] ?? '';
?>

<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 md:p-10">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Política de Privacidade</h1>
        <p class="text-sm text-slate-500 mb-8">Atualizada em <?= date('d/m/Y') ?></p>

        <div class="prose prose-slate max-w-none space-y-6 text-slate-700 leading-relaxed">
            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">1. Quem somos</h2>
                <p>
                    <strong><?= esc($nome) ?></strong> é o controlador dos dados pessoais coletados neste site,
                    nos termos da Lei Geral de Proteção de Dados (Lei nº 13.709/2018 — LGPD).
                    <?php if ($enderecoEmpresa): ?>
                        Estamos localizados em <?= esc($enderecoEmpresa) ?>.
                    <?php endif; ?>
                </p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">2. Quais dados coletamos</h2>
                <p>Coletamos os seguintes dados quando você solicita um orçamento ou se cadastra:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 ml-2">
                    <li><strong>Identificação:</strong> nome, e-mail, telefone, CPF ou CNPJ (opcional), razão social e nome fantasia (pessoa jurídica).</li>
                    <li><strong>Endereço:</strong> CEP, rua, número, complemento, bairro, cidade, estado.</li>
                    <li><strong>Dados de acesso:</strong> senha (armazenada de forma criptografada), data de cadastro.</li>
                    <li><strong>Dados de orçamento:</strong> produtos solicitados, configurações, valores e observações.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">3. Por que coletamos</h2>
                <p>Usamos seus dados exclusivamente para:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 ml-2">
                    <li>Elaborar, responder e dar continuidade ao seu orçamento.</li>
                    <li>Entrar em contato sobre o pedido (e-mail, telefone, WhatsApp).</li>
                    <li>Emitir documentos fiscais quando aplicável.</li>
                    <li>Cumprir obrigações legais e fiscais.</li>
                </ul>
                <p class="mt-2">A base legal é o <strong>consentimento</strong> do titular e a <strong>execução do contrato/orçamento</strong> solicitado por você.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">4. Com quem compartilhamos</h2>
                <p>Não vendemos nem compartilhamos seus dados com terceiros para fins de marketing.
                   Podemos compartilhar informações apenas com:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 ml-2">
                    <li>Prestadores de serviço estritamente necessários (transporte, instalação, contabilidade), sob obrigação de confidencialidade.</li>
                    <li>Autoridades públicas, quando exigido por lei ou ordem judicial.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">5. Segurança</h2>
                <p>Adotamos medidas técnicas e administrativas para proteger seus dados:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 ml-2">
                    <li>Senhas criptografadas (hash) — nem nós temos acesso à senha em texto.</li>
                    <li>CPF/CNPJ exibidos de forma mascarada nas listagens internas.</li>
                    <li>Acesso restrito ao painel administrativo por login e senha.</li>
                    <li>Conexão segura (HTTPS) no ambiente de produção.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">6. Seus direitos</h2>
                <p>Conforme a LGPD, você tem direito a, a qualquer momento:</p>
                <ul class="list-disc list-inside space-y-1 mt-2 ml-2">
                    <li>Confirmar a existência de tratamento dos seus dados.</li>
                    <li>Acessar seus dados.</li>
                    <li>Corrigir dados incompletos, inexatos ou desatualizados.</li>
                    <li>Solicitar a anonimização, bloqueio ou eliminação de dados desnecessários ou tratados em desconformidade.</li>
                    <li>Solicitar a portabilidade dos dados.</li>
                    <li>Revogar o consentimento.</li>
                </ul>
                <p class="mt-2">
                    Se você tem cadastro,
                    <a href="<?= base_url('cliente/orcamentos') ?>" class="text-brand font-medium hover:underline">acesse a área do cliente</a>
                    para excluir sua conta. Para outras solicitações, entre em contato pelo e-mail abaixo.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">7. Retenção</h2>
                <p>
                    Mantemos seus dados pelo tempo necessário ao atendimento do orçamento e ao cumprimento
                    de obrigações legais (ex.: 5 anos para fins fiscais).
                    Após este prazo, dados pessoais são anonimizados ou excluídos.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">8. Cookies</h2>
                <p>
                    Usamos cookies de sessão estritamente necessários para o funcionamento do site
                    (manter você logado, lembrar do carrinho de orçamento). Não usamos cookies de
                    rastreamento de marketing.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">9. Contato — Encarregado de Dados (DPO)</h2>
                <p>
                    Para exercer seus direitos ou esclarecer dúvidas sobre esta política, entre em contato:
                </p>
                <p class="mt-2">
                    <strong>E-mail:</strong>
                    <a href="mailto:<?= esc($emailContato) ?>" class="text-brand hover:underline"><?= esc($emailContato) ?></a>
                </p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-slate-900 mb-2">10. Alterações</h2>
                <p>
                    Esta política pode ser atualizada. Sempre que houver alteração relevante,
                    avisaremos por e-mail (se você for cadastrado) ou nesta página.
                </p>
            </section>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
