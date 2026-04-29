# Sistema de Pedidos — Vidraçaria

> Documento de consulta rápida do estado do projeto.
> Atualizado em 2026-04-28.

**Stack:** CodeIgniter 4 · MySQL · Tailwind (CDN) · PWA · Laragon (Windows)

**Acesso local:** `http://sistema-pedidos.local:8180/`
**Admin login:** `/admin/login` · `admin@vidracaria.local` / `admin123`

---

## 🌐 Site público (`/`)

| Rota | O que faz |
|---|---|
| `/` | Home com hero, categorias, destaques, CTA visita técnica, "como funciona" |
| `/catalogo` | Lista produtos por categoria, busca |
| `/produto/{slug}` | Wizard 3 passos (configurações → medidas → revisão) com swatches de cor, sugestões de medidas, prevenção de duplicatas, opção "configurar outra variação" |
| `/carrinho` + `/carrinho/checkout` | Lista de itens · solicita orçamento · cria conta automática se não logado |
| `/orcamento/{codigo}` | Visão pública do orçamento — link permanente, aprovação com modal (itens + forma de pagamento + desconto PIX 5%) |
| `/pedido/{codigo}` | Visão pública do pedido — parcelas, instalação prevista, **confirmação de data** pelo cliente |
| `/orcamento-presencial` | Form de **visita técnica** (data sugerida + período) |
| `/visita/{codigo}` | Acompanhamento da visita |
| `/privacidade` · `/contato` | LGPD + canais |

---

## 👤 Portal do cliente (`/cliente`)

Dashboard central com tabs: **Início · Orçamentos · Pedidos · Visitas · Perfil**

- Stat cards por área + atividade recente mesclada (orçamentos + pedidos + visitas)
- Cadastro automático no checkout (senha temporária na tela de sucesso)
- Exclusão de conta com anonimização (LGPD)
- Header do site mostra botão "Minha área" que leva ao dashboard

---

## 🛠 Painel admin (`/admin`)

**Sidebar:**
1. **Dashboard** — stats + aprovados aguardando pedido + calendário 14 dias de instalações + bloco financeiro
2. **Pedidos** — status (em produção / aguardando instalação / finalizado / cancelado) · imprimir formal · folha de croqui quadriculada
3. **Orçamentos** — CRUD + responder com forma de pagamento, desconto, valor por item · cliente avulso ou cadastrado
4. **Visitas técnicas** — confirmar data sugerida pelo cliente · mensagem
5. **Financeiro** — contas a receber/pagar com filtros por mês/situação · sincronizado com parcelas dos pedidos
6. **Produtos** — modelos prontos (Box Frontal/L/U, Janela, Porta, Espelho…), upload imagem, opções inline com swatch
7. **Grupos de opções** — cor/espessura/perfil etc. central, com override por produto via JSON
8. **Categorias · Clientes · Usuários · Configurações** (logo, banner, contato, área atendida, pagamento, % PIX, cor brand)

---

## 💾 Esquema do banco

### Catálogo
- `categorias` (slug, ordem, situacao)
- `produtos` (categoria_id, slug, preco_base, **unidade**: un / m2 / m2_l / m2_u / ml, imagem, destaque)
- `produto_opcoes` + `produto_opcao_valores` (legacy + casos específicos)
- **`grupos_opcoes`** + `grupo_opcao_valores` (centralizados, reusáveis)
- `produto_grupo` com `valores_override` JSON (override per-produto)

### Comercial
- `orcamentos` (codigo ORC*, status: pendente/respondido/aprovado/recusado/concluido/cancelado, forma_pagamento, desconto_valor/percentual, parcelas_max, **forma_pagamento_escolhida** pelo cliente)
- `orcamento_itens` (aprovado por item, desconto_valor, observacoes, **largura/altura/lado_b/lado_c**)

### Operacional
- `pedidos` (codigo PED*, instalação prevista + **instalacao_confirmada_em**, status: em_producao/aguardando_instalacao/finalizado/cancelado, forma_pagamento, valor_total)
- `pedido_itens`

### Apoio
- `clientes` (PF/PJ, documento, razao_social/nome_fantasia, endereço completo, observações)
- `usuarios` (admin)
- `configuracoes` (key/value: pagamento_*, area_*, cor_primaria, contato_*, banner_*, site_*)
- `visitas` (codigo VIS*, data_sugerida + periodo, data_confirmada + periodo_confirmado, status)

### Financeiro
- `contas` (tipo receber/pagar, descricao, **pedido_id** (FK opcional), categoria, valor, vencimento, pago_em, forma_pagamento, observacoes)
  - Categorias automáticas: `entrada_pedido`, `saldo_pedido`, `parcela_unica`, `parcela_pedido`
  - Categorias avulsas: `aluguel`, `fornecedor`, `salario`, `imposto`, etc

---

## ⚙️ Lógicas centrais

| Cálculo | Onde |
|---|---|
| Preço por unidade / m² / m² em L / m² em U / metro linear | `App\Libraries\Carrinho::calcularPreco` |
| Dimensões esperadas por unidade | `Carrinho::dimensoesEsperadas` |
| Detecção de duplicata no carrinho | `Carrinho::signature` (md5 produto+opções+medidas) |
| Desconto PIX automático | `valor_a_pagar()` em `app_helper.php` |
| Geração de pedido com 1/2/N parcelas | `Admin\Pedidos::gerar` + `criarContasParcelas` |
| Sincronização pedido ↔ contas | `Admin\Pedidos::pagamento` ↔ `Admin\Contas::pagar` |
| Mascaramento CPF/CNPJ | `mascarar_documento()` + `documento_revelavel()` |
| Slug único | `slugUnico()` em controllers de Produto/Categoria |
| Validação de área atendida (CEP) | JS no partial `campos_cliente` (ViaCEP + lista de cidades) |

---

## 🔐 Compliance LGPD

- CSRF global · senhas com `password_hash` · `esc()` em todas as views
- CPF/CNPJ mascarado nas listagens · botão mostrar/ocultar nos detalhes
- Página `/privacidade` configurável · checkbox de consentimento no cadastro/checkout
- Direito de exclusão (anonimiza, preserva histórico fiscal)
- `.env`: comentário com `app.forceGlobalSecureRequests = true` para HTTPS em produção

---

## 📱 PWA

- `public/manifest.json` (nome, ícone, theme_color brand)
- `public/sw.js` (cache simples, exclui rotas autenticadas)
- Meta tags e ícone SVG

---

## 🗂 Estrutura de arquivos importante

```
app/
├── Config/
│   ├── Filters.php          # adminAuth + clienteAuth
│   └── Routes.php           # todas as rotas organizadas
├── Controllers/
│   ├── Home.php             # / · /contato · /privacidade
│   ├── Catalogo.php         # /catalogo · /produto/{slug}
│   ├── Carrinho.php         # /carrinho/* · auto-cria cliente
│   ├── Orcamento.php        # /orcamento/{codigo} público
│   ├── Pedido.php           # /pedido/{codigo} público + confirmar instalação
│   ├── Visita.php           # /orcamento-presencial · /visita/{codigo}
│   ├── Admin/               # Dashboard, Orcamentos, Pedidos, Visitas, Contas, Produtos, GruposOpcoes, Categorias, Clientes, Usuarios, Configuracoes, Auth
│   └── Cliente/             # Dashboard, Auth, Orcamentos, Pedidos, Visitas, Perfil
├── Filters/                 # AdminAuth, ClienteAuth
├── Helpers/
│   └── app_helper.php       # config_site, moeda, valor_a_pagar, mascarar_documento, status_*_badge, etc
├── Libraries/
│   ├── Carrinho.php         # sessão + cálculo de preço
│   └── TemplatesProduto.php # modelos prontos (Box Frontal/L/U, Janela, Porta, Espelho…)
├── Models/                  # CategoriaModel, ProdutoModel, GrupoOpcaoModel, ProdutoGrupoModel, OrcamentoModel, OrcamentoItemModel, PedidoModel, PedidoItemModel, VisitaModel, ClienteModel, ContaModel, ConfiguracaoModel, UsuarioModel
├── Database/Migrations/     # Schema versionado em 11+ migrations
└── Views/
    ├── layout/              # site.php (público) · admin.php (dashboard) · partials/cliente_nav
    ├── partials/            # campos_cliente (PJ/PF + CEP + máscara) · cliente_nav (tabs)
    ├── site/                # home, catalogo, produto, carrinho, checkout, orcamento_publico/sucesso, pedido_publico, visita_form/publico, contato, privacidade
    ├── cliente/             # dashboard, orcamentos/listar+detalhe, pedidos/listar, visitas/listar, perfil, auth/*
    └── admin/               # dashboard, orcamentos/*, pedidos/* (incl imprimir.php + croqui.php), visitas/*, contas/*, produtos/* (incl modelos.php + opcao_partial.php), grupos_opcoes/*, categorias/*, clientes/*, usuarios/*, configuracoes, auth/login
```

---

## 🚀 Comandos úteis

```bash
# Migrations
php spark migrate
php spark migrate:rollback
php spark db:seed InitialDataSeeder

# Servidor
php spark serve --port 8080

# Lint todos PHP
find app -name "*.php" -exec php -l {} \;
```

---

## 💡 Próximas opções (não implementadas)

- E-mail de notificação (precisa SMTP) — orçamento respondido, parcela vencendo, pedido confirmado
- Notificações no sino (in-app)
- Exportação CSV das contas para contabilidade
- Repetir conta (recorrência mensal — aluguel, salários)
- Anexar comprovantes de pagamento (PDF/imagem)
- Magic link em vez de senha temporária
- Listagens com filtros e busca por nome/telefone
- Criptografia em repouso de CPF/CNPJ
- Notificação cliente quando admin atualiza status do pedido
- Galeria de imagens múltiplas por produto
- Build do Tailwind para produção (substituir CDN)

---

## 🎨 Decisões de design / produto

- **Modelo de orçamento, não venda direta**: cliente solicita, admin responde com valor — comum em vidraçaria
- **Preços ocultos do cliente** até admin responder
- **Multi-grupo + override**: opções compartilhadas + customização por produto
- **PIX dá desconto** configurável (default 5%) aplicado automaticamente na aprovação
- **Pedido = snapshot** do orçamento aprovado (não muda mesmo se admin editar produtos depois)
- **Conta automática no checkout** + login automático com senha temporária
- **Admin define instalação prevista, cliente confirma** (handshake duplo)
- **Visita técnica é fluxo paralelo** — pode virar orçamento depois (ainda não automatizado)

---

## ⚠️ Notas técnicas

- `skipValidation(true)` é usado nos controllers para evitar conflitos com regras do Model — validação fica nos controllers
- `is_unique` no Model com placeholder `{id}` foi substituído por `slugUnico()` manual (CI4 tem comportamento inconsistente)
- Layouts: site usa `layout/site.php`, admin usa `layout/admin.php`, cliente usa `layout/site.php` + partial `cliente_nav`
- Apache do Laragon aponta para `public/` (configurado em `etc/apache2/sites-enabled/auto.sistema-pedidos.local.conf`)
- `public/.htaccess` usa `RewriteRule ^([\s\S]*)$ index.php?/$1 [L,NC,QSA]` (query-string, não PATH_INFO — PHP-CGI do Laragon não suporta PATH_INFO)
