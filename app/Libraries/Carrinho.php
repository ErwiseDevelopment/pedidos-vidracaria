<?php

namespace App\Libraries;

use App\Models\ProdutoModel;

class Carrinho
{
    private const KEY = 'carrinho';

    public function itens(): array
    {
        return session()->get(self::KEY) ?? [];
    }

    /**
     * Adiciona um item. Retorna true se adicionou; false se um item idêntico já existe.
     */
    public function adicionar(array $item): bool
    {
        $itens = $this->itens();
        $sig = self::signature($item);
        foreach ($itens as $existente) {
            if (($existente['signature'] ?? '') === $sig) {
                return false;
            }
        }
        $item['hash']      = bin2hex(random_bytes(4));
        $item['signature'] = $sig;
        $itens[] = $item;
        session()->set(self::KEY, $itens);
        return true;
    }

    /**
     * Hash determinístico baseado em produto + opções + medidas.
     * Itens com o mesmo signature são considerados idênticos.
     */
    public static function signature(array $item): string
    {
        $opcoes = $item['opcoes'] ?? [];
        if (is_array($opcoes)) ksort($opcoes);
        return md5(json_encode([
            'p' => $item['produto_id'] ?? null,
            'w' => $item['largura'] ?? null,
            'h' => $item['altura'] ?? null,
            'b' => $item['lado_b'] ?? null,
            'c' => $item['lado_c'] ?? null,
            'o' => $opcoes,
        ], JSON_UNESCAPED_UNICODE));
    }

    public function remover(string $hash): void
    {
        $itens = array_values(array_filter($this->itens(), fn($i) => $i['hash'] !== $hash));
        session()->set(self::KEY, $itens);
    }

    public function limpar(): void
    {
        session()->remove(self::KEY);
    }

    public function total(): float
    {
        return array_sum(array_map(fn($i) => (float) ($i['preco_total'] ?? 0), $this->itens()));
    }

    public function quantidade(): int
    {
        return count($this->itens());
    }

    /**
     * Retorna metadados sobre as dimensões esperadas para um tipo de cálculo.
     * Usado pelo front pra renderizar os campos certos.
     */
    public static function dimensoesEsperadas(string $unidade): array
    {
        return match ($unidade) {
            'm2'   => [['nome' => 'largura', 'rotulo' => 'Largura (m)'], ['nome' => 'altura', 'rotulo' => 'Altura (m)']],
            'm2_l' => [['nome' => 'largura', 'rotulo' => 'Lado A (m)'], ['nome' => 'lado_b', 'rotulo' => 'Lado B (m)'], ['nome' => 'altura', 'rotulo' => 'Altura (m)']],
            'm2_u' => [['nome' => 'largura', 'rotulo' => 'Lado A (m)'], ['nome' => 'lado_b', 'rotulo' => 'Lado B (m)'], ['nome' => 'lado_c', 'rotulo' => 'Lado C (m)'], ['nome' => 'altura', 'rotulo' => 'Altura (m)']],
            'ml'   => [['nome' => 'largura', 'rotulo' => 'Comprimento (m)']],
            default => [],
        };
    }

    public static function calcularPreco(array $produto, array $entrada): array
    {
        $preco = (float) $produto['preco_base'];
        $quantidade = max(1, (float) ($entrada['quantidade'] ?? 1));
        $largura = isset($entrada['largura']) ? (float) $entrada['largura'] : null;
        $altura  = isset($entrada['altura']) ? (float) $entrada['altura'] : null;
        $ladoB   = isset($entrada['lado_b']) ? (float) $entrada['lado_b'] : null;
        $ladoC   = isset($entrada['lado_c']) ? (float) $entrada['lado_c'] : null;

        $opcoesEscolhidas = [];

        foreach (($produto['opcoes'] ?? []) as $opcao) {
            $valorEnviado = $entrada['opcao_' . $opcao['id']] ?? null;

            if ($opcao['tipo'] === 'select' && $valorEnviado) {
                $idsEnviados = is_array($valorEnviado) ? $valorEnviado : [$valorEnviado];
                $rotulos = [];
                $precoPrimeiro = null;
                foreach ($idsEnviados as $idEnv) {
                    foreach ($opcao['valores'] as $v) {
                        if ((string) $v['id'] === (string) $idEnv) {
                            if ($precoPrimeiro === null) $precoPrimeiro = (float) $v['preco_adicional'];
                            $rotulos[] = $v['valor'];
                            break;
                        }
                    }
                }
                if ($precoPrimeiro !== null) $preco += $precoPrimeiro;
                if ($rotulos) $opcoesEscolhidas[$opcao['nome']] = implode(', ', $rotulos);
            } elseif (in_array($opcao['tipo'], ['numero', 'texto']) && $valorEnviado !== null && $valorEnviado !== '') {
                $opcoesEscolhidas[$opcao['nome']] = (string) $valorEnviado;
            }
        }

        $unitario = $preco;
        $multiplicador = $quantidade;

        switch ($produto['unidade']) {
            case 'm2':
                if ($largura && $altura) {
                    $multiplicador = $quantidade * ($largura * $altura);
                    $opcoesEscolhidas['Medidas'] = "{$largura}m × {$altura}m";
                }
                break;
            case 'm2_l':
                if ($largura && $ladoB && $altura) {
                    $multiplicador = $quantidade * (($largura + $ladoB) * $altura);
                    $opcoesEscolhidas['Medidas'] = "Lado A: {$largura}m · Lado B: {$ladoB}m · Altura: {$altura}m";
                }
                break;
            case 'm2_u':
                if ($largura && $ladoB && $ladoC && $altura) {
                    $multiplicador = $quantidade * (($largura + $ladoB + $ladoC) * $altura);
                    $opcoesEscolhidas['Medidas'] = "Lado A: {$largura}m · Lado B: {$ladoB}m · Lado C: {$ladoC}m · Altura: {$altura}m";
                }
                break;
            case 'ml':
                if ($largura) {
                    $multiplicador = $quantidade * $largura;
                    $opcoesEscolhidas['Comprimento'] = "{$largura}m";
                }
                break;
        }

        $total = round($unitario * $multiplicador, 2);

        return [
            'unitario'   => round($unitario, 2),
            'total'      => $total,
            'quantidade' => $quantidade,
            'largura'    => $largura,
            'altura'     => $altura,
            'lado_b'     => $ladoB,
            'lado_c'     => $ladoC,
            'opcoes'     => $opcoesEscolhidas,
        ];
    }
}
