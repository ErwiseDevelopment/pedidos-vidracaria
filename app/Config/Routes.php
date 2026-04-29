<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// === SITE PÚBLICO ===
$routes->get('/', 'Home::index');
$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('contato', 'Home::contato');
$routes->get('privacidade', 'Home::privacidade');

$routes->get('catalogo', 'Catalogo::index');
$routes->get('produto/(:segment)', 'Catalogo::produto/$1');

// Carrinho (sessão)
$routes->group('carrinho', static function ($routes) {
    $routes->get('/', 'Carrinho::index');
    $routes->post('adicionar/(:num)', 'Carrinho::adicionar/$1');
    $routes->post('remover/(:segment)', 'Carrinho::remover/$1');
    $routes->post('limpar', 'Carrinho::limpar');
    $routes->get('checkout', 'Carrinho::checkout');
    $routes->post('finalizar', 'Carrinho::finalizar');
});
$routes->get('orcamento/sucesso/(:num)', 'Carrinho::sucesso/$1');

// Acesso público ao orçamento pelo código (sem login)
$routes->get('orcamento/(:segment)', 'Orcamento::ver/$1');
$routes->post('orcamento/(:segment)/aprovar', 'Orcamento::aprovar/$1');
$routes->post('orcamento/(:segment)/recusar', 'Orcamento::recusar/$1');

// Acesso público ao pedido pelo código
$routes->get('pedido/(:segment)', 'Pedido::ver/$1');
$routes->post('pedido/(:segment)/confirmar-instalacao', 'Pedido::confirmarInstalacao/$1');

// Visita técnica (orçamento presencial)
$routes->get('orcamento-presencial', 'Visita::form');
$routes->post('orcamento-presencial', 'Visita::salvar');
$routes->get('visita/(:segment)', 'Visita::ver/$1');

// === CLIENTE ===
$routes->group('cliente', static function ($routes) {
    $routes->get('login', 'Cliente\Auth::login');
    $routes->post('login', 'Cliente\Auth::autenticar');
    $routes->get('cadastro', 'Cliente\Auth::cadastro');
    $routes->post('cadastro', 'Cliente\Auth::salvarCadastro');
    $routes->get('sair', 'Cliente\Auth::sair');

    $routes->get('orcamentos', 'Cliente\Orcamentos::index');
    $routes->get('orcamentos/(:num)', 'Cliente\Orcamentos::ver/$1');
    $routes->post('orcamentos/aprovar/(:num)', 'Cliente\Orcamentos::aprovar/$1');
    $routes->post('orcamentos/recusar/(:num)', 'Cliente\Orcamentos::recusar/$1');

    $routes->get('/', 'Cliente\Dashboard::index');

    $routes->get('perfil', 'Cliente\Perfil::index');
    $routes->post('perfil/excluir', 'Cliente\Perfil::excluir');

    $routes->get('pedidos', 'Cliente\Pedidos::index');
    $routes->get('visitas', 'Cliente\Visitas::index');
});

// === ADMIN ===
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::autenticar');
$routes->get('admin/sair', 'Admin\Auth::sair');

$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('roteiro', 'Admin\Dashboard::roteiro');

    $routes->get('pedidos', 'Admin\Pedidos::index');
    $routes->post('pedidos/gerar/(:num)', 'Admin\Pedidos::gerar/$1');
    $routes->get('pedidos/(:num)', 'Admin\Pedidos::ver/$1');
    $routes->post('pedidos/atualizar/(:num)', 'Admin\Pedidos::atualizar/$1');
    $routes->post('pedidos/status/(:num)', 'Admin\Pedidos::status/$1');
    $routes->post('pedidos/pagamento/(:num)', 'Admin\Pedidos::pagamento/$1');
    $routes->get('pedidos/imprimir/(:num)', 'Admin\Pedidos::imprimir/$1');
    $routes->get('pedidos/croqui/(:num)', 'Admin\Pedidos::croqui/$1');

    $routes->get('orcamentos', 'Admin\Orcamentos::index');
    $routes->get('orcamentos/criar', 'Admin\Orcamentos::criar');
    $routes->post('orcamentos/salvar', 'Admin\Orcamentos::salvar');
    $routes->get('orcamentos/(:num)', 'Admin\Orcamentos::ver/$1');
    $routes->post('orcamentos/responder/(:num)', 'Admin\Orcamentos::responder/$1');
    $routes->post('orcamentos/atualizar-itens/(:num)', 'Admin\Orcamentos::atualizarItens/$1');
    $routes->post('orcamentos/entrega/(:num)', 'Admin\Orcamentos::entrega/$1');
    $routes->post('orcamentos/status/(:num)', 'Admin\Orcamentos::status/$1');

    $routes->get('produtos', 'Admin\Produtos::index');
    $routes->get('produtos/modelos', 'Admin\Produtos::modelos');
    $routes->get('produtos/criar', 'Admin\Produtos::criar');
    $routes->post('produtos/salvar', 'Admin\Produtos::salvar');
    $routes->get('produtos/editar/(:num)', 'Admin\Produtos::editar/$1');
    $routes->post('produtos/atualizar/(:num)', 'Admin\Produtos::atualizar/$1');
    $routes->post('produtos/excluir/(:num)', 'Admin\Produtos::excluir/$1');

    $routes->get('visitas', 'Admin\Visitas::index');
    $routes->get('visitas/(:num)', 'Admin\Visitas::ver/$1');
    $routes->post('visitas/atualizar/(:num)', 'Admin\Visitas::atualizar/$1');
    $routes->post('visitas/status/(:num)', 'Admin\Visitas::status/$1');
    $routes->post('visitas/remover-foto/(:num)', 'Admin\Visitas::removerFoto/$1');

    $routes->get('contas', 'Admin\Contas::index');
    $routes->get('contas/criar', 'Admin\Contas::criar');
    $routes->post('contas/salvar', 'Admin\Contas::salvar');
    $routes->get('contas/editar/(:num)', 'Admin\Contas::editar/$1');
    $routes->post('contas/atualizar/(:num)', 'Admin\Contas::atualizar/$1');
    $routes->post('contas/pagar/(:num)', 'Admin\Contas::pagar/$1');
    $routes->post('contas/excluir/(:num)', 'Admin\Contas::excluir/$1');

    $routes->get('grupos-opcoes', 'Admin\GruposOpcoes::index');
    $routes->get('grupos-opcoes/criar', 'Admin\GruposOpcoes::criar');
    $routes->post('grupos-opcoes/salvar', 'Admin\GruposOpcoes::salvar');
    $routes->get('grupos-opcoes/editar/(:num)', 'Admin\GruposOpcoes::editar/$1');
    $routes->post('grupos-opcoes/atualizar/(:num)', 'Admin\GruposOpcoes::atualizar/$1');
    $routes->post('grupos-opcoes/excluir/(:num)', 'Admin\GruposOpcoes::excluir/$1');

    $routes->get('categorias', 'Admin\Categorias::index');
    $routes->get('categorias/criar', 'Admin\Categorias::criar');
    $routes->post('categorias/salvar', 'Admin\Categorias::salvar');
    $routes->get('categorias/editar/(:num)', 'Admin\Categorias::editar/$1');
    $routes->post('categorias/atualizar/(:num)', 'Admin\Categorias::atualizar/$1');
    $routes->post('categorias/excluir/(:num)', 'Admin\Categorias::excluir/$1');

    $routes->get('clientes', 'Admin\Clientes::index');

    $routes->get('usuarios', 'Admin\Usuarios::index');
    $routes->get('usuarios/criar', 'Admin\Usuarios::criar');
    $routes->post('usuarios/salvar', 'Admin\Usuarios::salvar');
    $routes->get('usuarios/editar/(:num)', 'Admin\Usuarios::editar/$1');
    $routes->post('usuarios/atualizar/(:num)', 'Admin\Usuarios::atualizar/$1');
    $routes->post('usuarios/excluir/(:num)', 'Admin\Usuarios::excluir/$1');

    $routes->get('configuracoes', 'Admin\Configuracoes::index');
    $routes->post('configuracoes/salvar', 'Admin\Configuracoes::salvar');
    $routes->get('configuracoes/tema', 'Admin\Configuracoes::tema');
    $routes->post('configuracoes/tema/salvar', 'Admin\Configuracoes::salvarTema');
    $routes->get('configuracoes/integracoes', 'Admin\Configuracoes::integracoes');
    $routes->post('configuracoes/integracoes/salvar', 'Admin\Configuracoes::salvarIntegracoes');

    $routes->get('sistema', 'Admin\Sistema::index');
    $routes->post('sistema/migrar', 'Admin\Sistema::migrar');
    $routes->post('sistema/seed-catalogo', 'Admin\Sistema::seedCatalogo');
    $routes->post('sistema/whatsapp-disparar', 'Admin\Sistema::whatsappDisparar');
    $routes->post('sistema/limpar-cache', 'Admin\Sistema::limparCache');

    $routes->get('whatsapp', 'Admin\Whatsapp::index');
    $routes->post('whatsapp/config', 'Admin\Whatsapp::salvarConfig');
    $routes->post('whatsapp/instancia/criar', 'Admin\Whatsapp::criarInstancia');
    $routes->post('whatsapp/instancia/deletar', 'Admin\Whatsapp::deletarInstancia');
    $routes->get('whatsapp/qrcode', 'Admin\Whatsapp::qrcode');
    $routes->get('whatsapp/status', 'Admin\Whatsapp::statusJson');
    $routes->get('whatsapp/regua', 'Admin\Whatsapp::regua');
    $routes->post('whatsapp/regua/salvar/(:num)', 'Admin\Whatsapp::reguaSalvar/$1');
    $routes->get('whatsapp/mensagens', 'Admin\Whatsapp::mensagens');
    $routes->post('whatsapp/enviar-manual', 'Admin\Whatsapp::enviarManual');
});
