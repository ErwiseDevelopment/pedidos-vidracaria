<?php

if (! function_exists('config_site')) {
    function config_site(?string $chave = null, ?string $padrao = null)
    {
        static $cache = null;
        if ($cache === null) {
            $cache = (new \App\Models\ConfiguracaoModel())->todas();
        }
        if ($chave === null) return $cache;
        return $cache[$chave] ?? $padrao;
    }
}

if (! function_exists('config_site_reset')) {
    function config_site_reset(): void
    {
        $GLOBALS['__cfg_reset'] = true;
    }
}

if (! function_exists('moeda')) {
    function moeda($valor): string
    {
        return 'R$ ' . number_format((float) $valor, 2, ',', '.');
    }
}

if (! function_exists('valor_com_desconto')) {
    /**
     * Calcula o valor após aplicar desconto.
     * Se houver desconto_valor, subtrai esse valor.
     * Se houver desconto_percentual, aplica o percentual.
     * Se ambos, soma os dois descontos.
     */
    function valor_com_desconto(?float $valor, ?float $descontoValor, ?float $descontoPercentual): float
    {
        $base = (float) ($valor ?? 0);
        $desc = (float) ($descontoValor ?? 0);
        if ($descontoPercentual) {
            $desc += $base * ((float) $descontoPercentual / 100);
        }
        return max(0, $base - $desc);
    }
}

if (! function_exists('valor_aprovado_orcamento')) {
    /**
     * Soma os preco_total dos itens APROVADOS pelo cliente.
     * Se ainda não foi aprovado, soma todos.
     */
    function valor_aprovado_orcamento(array $orcamento): float
    {
        $aprovado = ($orcamento['status'] ?? '') === 'aprovado' || ($orcamento['status'] ?? '') === 'concluido';
        $total = 0;
        foreach (($orcamento['itens'] ?? []) as $i) {
            if ($aprovado) {
                $a = $i['aprovado'] ?? null;
                if ($a !== '1' && $a !== 1) continue;
            }
            $total += (float) $i['preco_total'];
        }
        return round($total, 2);
    }
}

if (! function_exists('valor_a_pagar')) {
    /**
     * Calcula o valor a pagar considerando:
     *  - itens aprovados (se status='aprovado'/'concluido')
     *  - forma de pagamento escolhida (PIX dá desconto configurado)
     */
    function valor_a_pagar(array $orcamento): array
    {
        $base = valor_aprovado_orcamento($orcamento);
        $forma = $orcamento['forma_pagamento_escolhida'] ?? null;
        $descontoPix = 0;

        if ($forma === 'pix') {
            $pct = (float) (config_site('pagamento_pix_desconto_percentual', '5') ?: 5);
            $descontoPix = round($base * $pct / 100, 2);
        }

        return [
            'base'        => $base,
            'desconto_pix'=> $descontoPix,
            'pct_pix'     => (float) (config_site('pagamento_pix_desconto_percentual', '5') ?: 5),
            'final'       => round($base - $descontoPix, 2),
            'forma'       => $forma,
        ];
    }
}

if (! function_exists('parcelar')) {
    /**
     * Retorna array [n => valor_da_parcela] de 1x até $maxParcelas.
     * Sem juros — divisão simples.
     */
    function parcelar(?float $valor, int $maxParcelas): array
    {
        $valor = (float) ($valor ?? 0);
        $max = max(1, min(24, $maxParcelas));
        $out = [];
        for ($n = 1; $n <= $max; $n++) {
            $out[$n] = round($valor / $n, 2);
        }
        return $out;
    }
}

if (! function_exists('data_br')) {
    function data_br(?string $iso): string
    {
        if (! $iso) return '';
        $ts = strtotime($iso);
        return $ts ? date('d/m/Y', $ts) : (string) $iso;
    }
}

if (! function_exists('mascarar_documento')) {
    function mascarar_documento(?string $documento): string
    {
        if (! $documento) return '—';
        $d = preg_replace('/\D/', '', $documento);
        if (strlen($d) === 11) {
            return substr($d, 0, 3) . '.***.***-' . substr($d, -2);
        }
        if (strlen($d) === 14) {
            return substr($d, 0, 2) . '.***.***/' . substr($d, 8, 4) . '-' . substr($d, -2);
        }
        return str_repeat('*', max(0, strlen($d) - 4)) . substr($d, -4);
    }
}

if (! function_exists('documento_revelavel')) {
    /**
     * Renderiza o documento mascarado com botão "mostrar/ocultar".
     * Requer o JS do layout admin/site (auto-attach via [data-doc-toggle]).
     */
    function documento_revelavel(?string $documento): string
    {
        if (! $documento) return '<span class="text-slate-400">—</span>';
        $mask = mascarar_documento($documento);
        return '<span data-doc-toggle class="inline-flex items-center gap-2">'
             . '<span class="doc-mask font-mono text-xs">' . esc($mask) . '</span>'
             . '<span class="doc-real font-mono text-xs hidden">' . esc($documento) . '</span>'
             . '<button type="button" class="btn-toggle-doc text-xs text-brand hover:underline">mostrar</button>'
             . '</span>';
    }
}

if (! function_exists('slugify')) {
    function slugify(string $texto): string
    {
        $texto = strtolower(trim($texto));
        $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
        $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
        return trim($texto, '-');
    }
}

if (! function_exists('logado_admin')) {
    function logado_admin(): bool
    {
        return (bool) session()->get('admin_id');
    }
}

if (! function_exists('logado_cliente')) {
    function logado_cliente(): bool
    {
        return (bool) session()->get('cliente_id');
    }
}

if (! function_exists('cliente_atual')) {
    function cliente_atual(): ?array
    {
        $id = session()->get('cliente_id');
        if (! $id) return null;
        return (new \App\Models\ClienteModel())->find($id);
    }
}

if (! function_exists('admin_atual')) {
    function admin_atual(): ?array
    {
        $id = session()->get('admin_id');
        if (! $id) return null;
        return (new \App\Models\UsuarioModel())->find($id);
    }
}

if (! function_exists('usuario_tipo')) {
    function usuario_tipo(): ?string
    {
        $u = admin_atual();
        return $u['tipo'] ?? null;
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return usuario_tipo() === 'admin';
    }
}

if (! function_exists('is_vidraceiro')) {
    function is_vidraceiro(): bool
    {
        return usuario_tipo() === 'vidraceiro';
    }
}

if (! function_exists('upload_url')) {
    function upload_url(?string $arquivo): ?string
    {
        if (! $arquivo) return null;
        return base_url('uploads/' . $arquivo);
    }
}

if (! function_exists('telefone_normalizado')) {
    function telefone_normalizado(?string $telefone): ?string
    {
        if (! $telefone) return null;
        $d = preg_replace('/\D/', '', $telefone);
        if (! $d) return null;
        if (strlen($d) >= 10 && strlen($d) <= 11 && substr($d, 0, 2) !== '55') {
            $d = '55' . $d;
        }
        return $d;
    }
}

if (! function_exists('link_telefone')) {
    function link_telefone(?string $telefone): string
    {
        $num = telefone_normalizado($telefone);
        if (! $num) return '<span class="text-slate-400">—</span>';
        return '<a href="tel:+' . esc($num) . '" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-brand">'
             . '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.5a1 1 0 01-.5 1.21l-2.26 1.13a11 11 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.5 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>'
             . esc($telefone) . '</a>';
    }
}

if (! function_exists('link_whatsapp')) {
    function link_whatsapp(?string $telefone, string $mensagem = ''): string
    {
        $num = telefone_normalizado($telefone);
        if (! $num) return '';
        $url = 'https://wa.me/' . $num;
        if ($mensagem !== '') $url .= '?text=' . rawurlencode($mensagem);
        return '<a href="' . esc($url) . '" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-emerald-700 hover:text-emerald-900">'
             . '<svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413"/></svg>'
             . 'WhatsApp</a>';
    }
}

if (! function_exists('link_mapa')) {
    function link_mapa(array $endereco): string
    {
        $partes = array_filter([
            $endereco['endereco'] ?? null,
            $endereco['numero'] ?? null,
            $endereco['bairro'] ?? null,
            $endereco['cidade'] ?? null,
            $endereco['estado'] ?? null,
            $endereco['cep'] ?? null,
        ]);
        if (empty($partes)) return '';
        $query = rawurlencode(implode(', ', $partes));
        $url = 'https://www.google.com/maps/search/?api=1&query=' . $query;
        return '<a href="' . esc($url) . '" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sky-700 hover:text-sky-900">'
             . '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'
             . 'Abrir no mapa</a>';
    }
}

if (! function_exists('endereco_formatado')) {
    function endereco_formatado(array $e): string
    {
        $linha1 = trim(($e['endereco'] ?? '') . (!empty($e['numero']) ? ', ' . $e['numero'] : '') . (!empty($e['complemento']) ? ' — ' . $e['complemento'] : ''));
        $linha2 = trim(($e['bairro'] ?? '') . (!empty($e['cidade']) ? ' · ' . $e['cidade'] : '') . (!empty($e['estado']) ? '/' . $e['estado'] : ''));
        $cep    = !empty($e['cep']) ? 'CEP ' . $e['cep'] : '';
        $partes = array_filter([$linha1, $linha2, $cep]);
        return $partes ? implode("\n", $partes) : '—';
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $estilos = [
            'pendente'   => ['bg-amber-50 text-amber-700',     'bg-amber-500'],
            'respondido' => ['bg-sky-50 text-sky-700',         'bg-sky-500'],
            'aprovado'   => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
            'recusado'   => ['bg-red-50 text-red-700',         'bg-red-500'],
            'concluido'  => ['bg-violet-50 text-violet-700',   'bg-violet-500'],
            'cancelado'  => ['bg-slate-100 text-slate-600',    'bg-slate-400'],
        ];
        [$bg, $dot] = $estilos[$status] ?? ['bg-slate-100 text-slate-700', 'bg-slate-400'];
        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium ' . $bg . '">'
             . '<span class="h-1.5 w-1.5 rounded-full ' . $dot . '"></span>'
             . esc(ucfirst($status)) . '</span>';
    }
}

if (! function_exists('status_visita_badge')) {
    function status_visita_badge(string $status): string
    {
        $estilos = [
            'pendente'   => ['bg-amber-50 text-amber-700',     'bg-amber-500',   'Pendente'],
            'confirmada' => ['bg-sky-50 text-sky-700',         'bg-sky-500',     'Confirmada'],
            'realizada'  => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500', 'Realizada'],
            'cancelada'  => ['bg-slate-100 text-slate-600',    'bg-slate-400',   'Cancelada'],
        ];
        [$bg, $dot, $rot] = $estilos[$status] ?? ['bg-slate-100 text-slate-700', 'bg-slate-400', ucfirst($status)];
        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium ' . $bg . '">'
             . '<span class="h-1.5 w-1.5 rounded-full ' . $dot . '"></span>' . esc($rot) . '</span>';
    }
}

if (! function_exists('status_pedido_badge')) {
    function status_pedido_badge(string $status): string
    {
        $estilos = [
            'em_producao'           => ['bg-sky-50 text-sky-700',         'bg-sky-500',     'Em produção'],
            'aguardando_instalacao' => ['bg-amber-50 text-amber-700',     'bg-amber-500',   'Aguardando instalação'],
            'finalizado'            => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500', 'Finalizado'],
            'cancelado'             => ['bg-slate-100 text-slate-600',    'bg-slate-400',   'Cancelado'],
        ];
        [$bg, $dot, $rotulo] = $estilos[$status] ?? ['bg-slate-100 text-slate-700', 'bg-slate-400', ucfirst($status)];
        return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium ' . $bg . '">'
             . '<span class="h-1.5 w-1.5 rounded-full ' . $dot . '"></span>'
             . esc($rotulo) . '</span>';
    }
}
