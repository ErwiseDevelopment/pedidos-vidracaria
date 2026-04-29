<?php

if (! function_exists('disparar_whatsapp')) {
    /**
     * Atalho seguro para disparar gatilho da régua. Nunca lança exceção — se algo
     * falhar (API fora, sem instância, número inválido), o erro vai pro log e
     * o fluxo do controller continua.
     *
     * @param string $chave  Chave do gatilho (ex: 'visita_confirmada')
     * @param array  $vars   Variáveis para substituição no template
     * @param array  $opcoes ['cliente_telefone'=>'…', 'referencia_tipo'=>'visita', 'referencia_id'=>1]
     */
    function disparar_whatsapp(string $chave, array $vars, array $opcoes = []): void
    {
        try {
            (new \App\Services\WhatsappService())->dispararGatilho($chave, $vars, $opcoes);
        } catch (\Throwable $e) {
            log_message('error', '[whatsapp] Falha ao disparar ' . $chave . ': ' . $e->getMessage());
        }
    }
}

if (! function_exists('endereco_resumo')) {
    /** Endereço em uma linha curta para usar em templates de WhatsApp. */
    function endereco_resumo(array $e): string
    {
        $partes = array_filter([
            trim(($e['endereco'] ?? '') . (!empty($e['numero']) ? ', ' . $e['numero'] : '')),
            $e['bairro'] ?? null,
            $e['cidade'] ?? null,
        ]);
        return implode(' · ', $partes);
    }
}
