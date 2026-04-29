<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Adiciona headers extras de segurança que o SecureHeaders padrão do CI4 não cobre.
 * Aplicado globalmente após cada request.
 */
class HeadersExtras implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null) {}

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // HSTS — força HTTPS por 1 ano. Só envia em produção (em dev fica HTTP).
        if (ENVIRONMENT === 'production') {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Permissions-Policy — bloqueia recursos do browser que o site não usa.
        $response->setHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self), interest-cohort=()');

        // Cross-Origin-Opener-Policy — isolamento de janelas
        $response->setHeader('Cross-Origin-Opener-Policy', 'same-origin');

        return $response;
    }
}
