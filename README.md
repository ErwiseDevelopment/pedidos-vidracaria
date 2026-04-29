# Sistema de Pedidos — Vidraçaria

Sistema web de catálogo e orçamentos para vidraçarias, com:

- **Catálogo público** com categorias, busca e produtos com **opções dinâmicas** (cor, espessura, dimensões em m², etc.)
- **Cálculo automático de preço estimado** em tempo real (incluindo área para vidros sob medida)
- **Solicitação de orçamento** via carrinho de sessão (não exige cadastro, mas o cliente pode se cadastrar para acompanhar)
- **Área do cliente** com login, listagem e detalhe dos orçamentos (aprovar / recusar resposta)
- **Painel administrativo** com CRUD de produtos (com upload de imagem e opções), categorias, usuários, clientes e configurações do site (logo, banner, contato, cor)
- **Gestão de orçamentos** pelo admin: responder com valor final, mensagem e mudar status
- **PWA**: o site pode ser instalado como app no celular
- **Tailwind CSS** via CDN — interface bonita, responsiva, mobile-first
- **Segurança**: CSRF ativado, escape em todas as views, autenticação por filtro, senhas com `password_hash`, validação server-side, exclusões via POST

## Stack

- CodeIgniter 4 (PHP 8.1+)
- MySQL/MariaDB
- Tailwind CSS (CDN)
- Service Worker + Web App Manifest

## Instalação

1. **Clone e instale dependências:**
   ```bash
   composer install
   ```

2. **Configure o `.env`** (já está pronto, ajuste se necessário):
   ```env
   CI_ENVIRONMENT = development
   app.baseURL = 'http://sistema-pedidos.test/'
   database.default.hostname = localhost
   database.default.database = vidracaria
   database.default.username = root
   database.default.password =
   ```

3. **Crie o banco de dados** chamado `vidracaria` (ou ajuste no `.env`).

4. **Rode as migrations e o seeder inicial:**
   ```bash
   php spark migrate
   php spark db:seed InitialDataSeeder
   ```

5. **Acesse:**
   - Site: `http://sistema-pedidos.test/` (ou `http://localhost:8080/` via `php spark serve`)
   - Admin: `http://sistema-pedidos.test/admin/login`

## Credenciais padrão (admin)

- **E-mail:** `admin@vidracaria.local`
- **Senha:** `admin123`

⚠️ **Troque a senha imediatamente após o primeiro login** em `Admin → Usuários`.

## Estrutura

```
app/
├── Config/
│   ├── Filters.php       # CSRF + filtros adminAuth e clienteAuth
│   └── Routes.php        # Todas as rotas organizadas
├── Controllers/
│   ├── Home.php          # Home pública
│   ├── Catalogo.php      # Listagem e detalhe de produto
│   ├── Carrinho.php      # Carrinho/orçamento (sessão)
│   ├── Admin/            # Dashboard, Produtos, Categorias, Orçamentos, Usuários, Clientes, Configurações, Auth
│   └── Cliente/          # Auth, Orçamentos do cliente
├── Filters/
│   ├── AdminAuth.php
│   └── ClienteAuth.php
├── Helpers/
│   └── app_helper.php    # config_site(), moeda(), slugify(), logado_*, status_badge()
├── Libraries/
│   └── Carrinho.php      # Carrinho de sessão + cálculo de preço
├── Models/               # Usuario, Cliente, Categoria, Produto, ProdutoOpcao, ProdutoOpcaoValor, Orcamento, OrcamentoItem, Configuracao
├── Database/
│   ├── Migrations/       # 9 migrations
│   └── Seeds/            # InitialDataSeeder (admin + categorias + produto exemplo)
└── Views/
    ├── layout/           # site.php (público) e admin.php
    ├── site/             # home, catalogo, produto, carrinho, checkout, sucesso, contato
    ├── cliente/          # auth/login, auth/cadastro, orcamentos/*
    └── admin/            # dashboard, auth/login, produtos/*, categorias/*, orcamentos/*, usuarios/*, clientes/*, configuracoes
public/
├── manifest.json         # PWA
├── sw.js                 # Service Worker
├── icons/                # Ícone PWA
└── uploads/              # Imagens de produtos, logo e banner (gitignored)
```

## Tipos de opção dinâmica de produto

Ao cadastrar um produto, é possível criar quantas opções quiser. Tipos:

- **Seleção (lista)** — cor, espessura, perfil, etc. Cada valor pode ter acréscimo (+R$).
- **Dimensão (L × A)** — largura × altura em metros. Combine com unidade `m²` para cálculo automático por área.
- **Número** — campo numérico livre (ex: quantidade especial).
- **Texto** — campo livre para o cliente preencher.

A unidade do produto define o cálculo:
- `un` — preço × quantidade
- `m2` — preço × largura × altura × quantidade
- `ml` — preço × largura × quantidade

## Fluxo de orçamento

1. Cliente abre o catálogo, escolhe produto, configura opções e clica em **Adicionar ao orçamento**.
2. No carrinho, vê o resumo e clica em **Solicitar orçamento**.
3. Preenche dados (ou faz login para já vir preenchido) e envia.
4. Admin recebe no painel com status **pendente**, responde com valor final e mensagem.
5. Cliente vê a resposta na área do cliente (se cadastrado) e pode **Aprovar** ou **Recusar**.
6. Admin marca como **concluído** quando entregar.

## Status de orçamento

`pendente` → `respondido` → `aprovado` / `recusado` → `concluido` (ou `cancelado` a qualquer hora)

## PWA — instalar como app

No Chrome/Edge mobile, o navegador oferece "Adicionar à tela inicial" automaticamente. No iOS, abrir no Safari e usar "Compartilhar → Adicionar à tela de início".

Para customizar:
- Substitua `public/icons/icon.svg` pelo ícone próprio
- Edite `public/manifest.json` para nome/cores específicos

## Segurança implementada

- ✅ CSRF token em todos os forms
- ✅ Escape (`esc()`) em todas as saídas das views
- ✅ Validação server-side em todos os controllers
- ✅ Senhas com `password_hash(..., PASSWORD_DEFAULT)` + `password_verify`
- ✅ Filtros `adminAuth` e `clienteAuth` protegendo rotas sensíveis
- ✅ Exclusões via POST (não via GET)
- ✅ `is_unique` em e-mails (admin e cliente)
- ✅ ORM (sem SQL bruto) → sem injection
- ✅ Upload com validação de tipo/tamanho

## Próximos passos sugeridos

- E-mail de notificação ao admin quando chega novo orçamento (`CodeIgniter\Email`)
- Notificação ao cliente quando o orçamento é respondido
- Galeria de múltiplas imagens por produto
- Build do Tailwind (substituir CDN por arquivo compilado em produção)
- Backup automatizado do banco
