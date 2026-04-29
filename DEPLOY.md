# Deploy via cPanel + Git

Este projeto foi pensado para deploy em hospedagem cPanel **sem acesso SSH**, usando o recurso "Git Version Control" do cPanel.

---

## Pré-requisitos

- Hospedagem com cPanel (HostGator, Hostinger, KingHost, etc.)
- Recurso **"Git Version Control"** disponível no cPanel
- Banco MySQL criado no cPanel
- Repositório no GitHub (privado recomendado) com este código

---

## Primeiro deploy

### 1. Criar o banco no cPanel

No cPanel, vá em **MySQL Databases**:

1. Crie um banco (ex: `usuario_vidracaria`)
2. Crie um usuário e uma senha
3. Adicione o usuário ao banco com **ALL PRIVILEGES**

Anote: nome do banco, usuário, senha.

### 2. Conectar o repositório no cPanel

No cPanel, vá em **Git Version Control**:

1. Clique em **Create**
2. Em "Clone URL", cole a URL do GitHub:
   `https://USUARIO:TOKEN@github.com/USUARIO/REPO.git`
   (Use um Personal Access Token do GitHub, não a senha — gere em github.com/settings/tokens)
3. Em "Repository Path", coloque algo como `/home/SEU_USUARIO/repositories/vidracaria`
4. Em "Repository Name", `vidracaria`
5. Clique em **Create**

O cPanel vai clonar tudo (vendor incluído) na pasta indicada.

### 3. Apontar o domínio para a pasta `public/`

No cPanel:

- **Domains** → seu domínio → **Document Root**: aponte para `/home/SEU_USUARIO/repositories/vidracaria/public`

Se não puder mudar o Document Root, alternativa: na pasta `public_html/`, crie um `.htaccess` com:

```apacheconf
RewriteEngine On
RewriteRule ^(.*)$ /repositories/vidracaria/public/$1 [L]
```

### 4. Criar o `.env` no servidor

O `.env` **não vem do git** (está no `.gitignore`). Precisa ser criado manualmente.

No cPanel **File Manager**:

1. Navegue até `/home/SEU_USUARIO/repositories/vidracaria/`
2. Renomeie `.env.example` para `.env` (ou copie o conteúdo)
3. Edite o arquivo com:

```env
CI_ENVIRONMENT = production
app.baseURL = 'https://www.suavidracaria.com.br/'
app.forceGlobalSecureRequests = true

database.default.hostname = localhost
database.default.database = usuario_vidracaria
database.default.username = usuario_db
database.default.password = SUA_SENHA_AQUI
database.default.DBDriver = MySQLi

cookie.secure = true

whatsapp.api_url = https://api.evolution.com.br
whatsapp.api_key = sua_api_key_aqui
```

### 5. Permissões de pastas

No cPanel File Manager, marque com permissão **755** (ou 775):

- `writable/`
- `public/uploads/`

### 6. Rodar migrations pela primeira vez

Acesse o site no navegador, vá em:
**Login admin → menu Sistema → "Aplicar migrations"**

Se não conseguir logar (banco vazio sem admin), crie um admin manualmente via phpMyAdmin do cPanel:

```sql
INSERT INTO usuarios (nome, email, senha, tipo, situacao, created_at, updated_at)
VALUES ('Admin', 'admin@suavidracaria.com.br', '$2y$10$HASH_BCRYPT_AQUI', 'admin', 1, NOW(), NOW());
```

Para gerar um hash bcrypt:
- Use https://bcrypt-generator.com/ (10 rounds)
- Ou no PHP local: `php -r "echo password_hash('SUASENHA', PASSWORD_DEFAULT);"`

### 7. Carregar catálogo padrão (opcional)

No menu **Sistema** do admin, clique em **"Carregar catálogo padrão"** — cria as 5 categorias e 18 produtos iniciais.

### 8. Configurar tarefas agendadas (cron)

No cPanel, vá em **Cron Jobs** e adicione (uma vez por hora):

```
0 * * * * /usr/bin/php /home/SEU_USUARIO/repositories/vidracaria/spark whatsapp:disparar
```

Isso dispara lembretes de visita técnica e contas vencendo automaticamente.

Se o cPanel não permitir rodar `spark` por cron, alternativa: configure o cron pra fazer um GET em uma URL protegida:

```
0 * * * * curl -s "https://www.suavidracaria.com.br/cron/whatsapp" >/dev/null 2>&1
```

(precisa criar essa rota com token de proteção — não está implementada, peça se precisar)

---

## Atualizações (deploys subsequentes)

Fluxo:

1. **Local:** desenvolva, teste, commite e faça push:
   ```bash
   git add .
   git commit -m "descrição"
   git push origin main
   ```

2. **No cPanel:** vá em **Git Version Control** → encontre o repo → clique em **Manage** → **Pull or Deploy** → **Update from Remote**.

3. **Se a atualização incluir migrations:** entre no admin → **Sistema** → **Aplicar migrations**.

4. **Se mudou alguma view ou config cacheada:** **Sistema** → **Limpar cache**.

---

## Backup antes de migrations

**Sempre que for aplicar migrations em produção, faça backup primeiro.**

cPanel → **Backup** → **Download a MySQL Database Backup** → escolha o banco da vidraçaria.

Se algo der errado, restaure com **phpMyAdmin → Importar**.

---

## Para múltiplas vidraçarias

Cada vidraçaria roda como um deploy independente:

1. Crie um banco MySQL novo no cPanel para cada uma.
2. Crie um subdomínio ou pasta separada (ex: `vidracaria1.seudominio.com`, `vidracaria2.seudominio.com`).
3. Em **Git Version Control**, clone o mesmo repo em pastas diferentes.
4. Cada deploy tem seu próprio `.env` apontando pro banco dela.
5. Rode as migrations de cada uma pelo painel **Sistema** delas.

O código é o mesmo em todos os deploys. Só os bancos e os `.env` são separados.

---

## Troubleshooting

**"Erro 500 ao acessar"**
- Verifique se o `.env` foi criado e está no caminho certo (`/home/USUARIO/repositories/vidracaria/.env`)
- Verifique permissões: `writable/` e `public/uploads/` devem ter **755**
- Verifique log em `writable/logs/` (acesse pelo File Manager)

**"Composer not found"**
- Não é problema. O `vendor/` é commitado junto com o código, não precisa rodar composer no servidor.

**"Migrations falhando"**
- Faça backup do banco e tente novamente
- Veja o erro exato em **writable/logs/**
- Confira se o usuário do banco tem `ALL PRIVILEGES`

**"Site mostra 'CodeIgniter4 has been here'"**
- Document Root está apontando errado. Deve apontar para a pasta `public/` do projeto, não a raiz.

**"Imagens de upload não aparecem"**
- Permissão da pasta `public/uploads/` deve ser **755** (ou **775**)
- Confira se o caminho está correto no `.env` (deve refletir a URL pública)
