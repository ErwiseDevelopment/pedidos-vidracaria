<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProdutoModel;

class Sitemap extends BaseController
{
    public function index()
    {
        $urls = [
            ['loc' => base_url('/'),                     'changefreq' => 'weekly',  'priority' => '1.0'],
            ['loc' => base_url('catalogo'),              'changefreq' => 'weekly',  'priority' => '0.9'],
            ['loc' => base_url('orcamento-presencial'),  'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => base_url('contato'),               'changefreq' => 'yearly',  'priority' => '0.5'],
            ['loc' => base_url('privacidade'),           'changefreq' => 'yearly',  'priority' => '0.3'],
        ];

        foreach ((new CategoriaModel())->where('situacao', 1)->findAll() as $c) {
            if (!empty($c['slug'])) {
                $urls[] = [
                    'loc'        => base_url('catalogo?categoria=' . urlencode($c['slug'])),
                    'changefreq' => 'weekly',
                    'priority'   => '0.7',
                ];
            }
        }

        foreach ((new ProdutoModel())->where('situacao', 1)->findAll() as $p) {
            if (!empty($p['slug'])) {
                $urls[] = [
                    'loc'        => base_url('produto/' . $p['slug']),
                    'lastmod'    => !empty($p['updated_at']) ? date('Y-m-d', strtotime($p['updated_at'])) : null,
                    'changefreq' => 'monthly',
                    'priority'   => '0.8',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            if (!empty($u['lastmod']))    $xml .= "    <lastmod>{$u['lastmod']}</lastmod>\n";
            if (!empty($u['changefreq'])) $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            if (!empty($u['priority']))   $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }
}
