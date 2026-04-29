<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProdutoModel;

class Catalogo extends BaseController
{
    public function index()
    {
        $categoriaSlug = $this->request->getGet('categoria');
        $busca = trim((string) $this->request->getGet('q'));

        $produtoModel = new ProdutoModel();
        $categoriaModel = new CategoriaModel();

        $categoria = null;
        $produtos = [];

        if ($busca !== '') {
            $produtos = $produtoModel->buscar($busca);
        } elseif ($categoriaSlug) {
            $categoria = $categoriaModel->where('slug', $categoriaSlug)->first();
            if ($categoria) $produtos = $produtoModel->porCategoria((int) $categoria['id']);
        } else {
            $produtos = $produtoModel->ativos();
        }

        return view('site/catalogo', [
            'titulo'         => 'Catálogo',
            'produtos'       => $produtos,
            'categorias'     => $categoriaModel->ativas(),
            'categoriaAtiva' => $categoria,
            'busca'          => $busca,
        ]);
    }

    public function produto(string $slug)
    {
        $produtoModel = new ProdutoModel();
        $base = $produtoModel->where('slug', $slug)->where('situacao', 1)->first();
        if (! $base) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $produto = $produtoModel->comOpcoes((int) $base['id']);

        $descCurta = $produto['descricao_curta'] ?? null;
        $descLonga = $produto['descricao'] ?? null;
        $metaDesc  = $descCurta ?: ($descLonga ? mb_substr(strip_tags($descLonga), 0, 160) : ('Solicite orçamento para ' . $produto['nome'] . '. Vidros sob medida e instalação especializada.'));

        $imagem = !empty($produto['imagem']) ? upload_url($produto['imagem']) : null;

        $schemaProduto = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Product',
            'name'        => $produto['nome'],
            'description' => $metaDesc,
            'image'       => $imagem,
            'sku'         => 'P' . $produto['id'],
            'brand'       => ['@type' => 'Brand', 'name' => config_site('site_nome', 'Vidraçaria')],
            'offers'      => [
                '@type'         => 'Offer',
                'price'         => (float) ($produto['preco_base'] ?? 0),
                'priceCurrency' => 'BRL',
                'availability'  => 'https://schema.org/InStock',
                'url'           => current_url(),
            ],
        ];

        return view('site/produto', [
            'titulo'        => $produto['nome'],
            'produto'       => $produto,
            'metaDescricao' => $metaDesc,
            'metaImagem'    => $imagem,
            'ogTipo'        => 'product',
            'schemaExtra'   => array_filter($schemaProduto),
        ]);
    }
}
