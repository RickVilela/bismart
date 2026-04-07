# BI Smart Lab — PATCH de Instalação

Este ZIP contém os arquivos **corrigidos e novos** para aplicar
no projeto Laravel criado pelo `composer create-project`.

---

## ⚡ Passo a passo completo (do zero)

### PASSO 1 — Criar o projeto Laravel base

Abra o terminal na pasta onde quer instalar (ex: `C:\projects`) e rode:

```bash
composer create-project laravel/laravel bismart-landing
cd bismart-landing
```

Isso vai criar o projeto com o Laravel mais recente (11 ou 12) e um
`composer.lock` válido.

---

### PASSO 2 — Copiar os arquivos do ZIP principal (bismart_laravel.zip)

Extraia o `bismart_laravel.zip` e copie **todo o conteúdo da pasta `bismart/`**
para dentro de `bismart-landing/`, **substituindo** os arquivos existentes.

No Windows Explorer: copie e cole, confirmando "Substituir todos".

No terminal:
```bash
# Linux/Mac — ajuste o caminho conforme necessário
cp -r /caminho/para/bismart/* /caminho/para/bismart-landing/
```

---

### PASSO 3 — Aplicar este PATCH

Extraia este ZIP (`bismart_patch.zip`) e copie seu conteúdo
para dentro de `bismart-landing/`, **substituindo** quando solicitado.

Os arquivos deste patch corrigem:
- `composer.json` — suporte a Laravel 11 **e** 12
- `bootstrap/app.php` — compatível com ambas as versões
- `install.sh` — usa `composer update` em vez de `install`
- `app/Http/Middleware/RedirectIfAuthenticated.php` — corrigido
- `app/Http/Middleware/ValidateSignature.php` — adicionado (necessário)

---

### PASSO 4 — Configurar o banco de dados

Abra o arquivo `.env` na raiz do projeto e edite:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bismart_db
DB_USERNAME=root
DB_PASSWORD=sua_senha_aqui
```

Crie o banco no MySQL (via HeidiSQL, phpMyAdmin ou terminal):

```sql
CREATE DATABASE bismart_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

---

### PASSO 5 — Rodar o instalador

```bash
bash install.sh
```

Ou manualmente, passo a passo:

```bash
# Instalar/atualizar dependências
composer update

# Gerar chave da aplicação
php artisan key:generate

# Criar tabelas no banco
php artisan migrate

# Inserir dados iniciais (admin + exemplos)
php artisan db:seed
```

---

### PASSO 6 — Iniciar o servidor

```bash
php artisan serve
```

Acesse: **http://localhost:8000**

---

## 🔐 Credenciais do Admin

| Campo  | Valor                        |
|--------|------------------------------|
| URL    | http://localhost:8000/login  |
| E-mail | admin@bismartlab.com.br      |
| Senha  | bismart@2024                 |

---

## 🗂️ Páginas disponíveis

| URL             | Descrição                                  |
|-----------------|--------------------------------------------|
| `/`             | Home — hero, serviços, modelos, CTA        |
| `/sobre`        | Consultoria detalhada + FAQ completo       |
| `/modelos`      | Galeria de dashboards com filtro           |
| `/contato`      | Formulário de solicitação                  |
| `/login`        | Acesso ao painel administrativo            |
| `/admin`        | Dashboard admin (requer login)             |
| `/admin/models` | Gerenciar modelos BI (CRUD completo)       |

---

## ❓ Problemas comuns

### "Specified key was too long" no migrate
Adicione ao `app/Providers/AppServiceProvider.php`, dentro de `boot()`:
```php
\Illuminate\Support\Facades\Schema::defaultStringLength(191);
```

### "Class not found" após copiar arquivos
```bash
composer dump-autoload
```

### Página em branco / erro 500
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```
Verifique também `storage/logs/laravel.log` para o erro detalhado.

### Permissões no Linux/Mac
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```
