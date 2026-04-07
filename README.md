# BI Smart Lab — Landing Page Laravel

Landing page completa para consultoria em Power BI com painel administrativo,
autenticação via Laravel Breeze e banco de dados MySQL.

---

## 📁 Estrutura de Arquivos

```
bismart/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PublicController.php          ← Home, Sobre, Modelos, Contato
│   │   │   ├── Auth/
│   │   │   │   └── AuthenticatedSessionController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── BiModelController.php     ← CRUD de modelos BI
│   │   │       ├── TestimonialController.php ← CRUD de depoimentos
│   │   │       └── ContactController.php     ← Listagem de mensagens
│   │   ├── Middleware/
│   │   │   └── RedirectIfAuthenticated.php
│   │   └── Requests/
│   │       └── Auth/
│   │           └── LoginRequest.php
│   └── Models/
│       ├── BiModel.php
│       ├── Testimonial.php
│       └── Contact.php
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_bi_models_table.php
│   │   ├── ..._create_testimonials_table.php
│   │   └── ..._create_contacts_table.php
│   └── seeders/
│       └── DatabaseSeeder.php               ← Dados iniciais + admin user
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php                ← Layout público (navbar + footer)
│   │   │   └── admin.blade.php              ← Layout admin (sidebar)
│   │   ├── public/
│   │   │   ├── home.blade.php               ← Página inicial
│   │   │   ├── sobre.blade.php              ← Consultoria + FAQ
│   │   │   ├── modelos.blade.php            ← Galeria de dashboards
│   │   │   └── contato.blade.php            ← Formulário de contato
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── models/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── form.blade.php           ← Criar e editar modelo
│   │   │   ├── testimonials/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── form.blade.php
│   │   │   └── contacts/
│   │   │       └── index.blade.php
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   └── vendor/pagination/
│   │       └── default.blade.php            ← Paginação customizada
│   │
│   ├── css/  (fonte — copiar para public/css/)
│   └── js/   (fonte — copiar para public/js/)
│
├── public/
│   ├── css/
│   │   └── app.css                          ← Todos os estilos
│   └── js/
│       └── app.js                           ← Todos os comportamentos
│
├── routes/
│   ├── web.php                              ← Rotas públicas + admin
│   └── auth.php                             ← Rotas de autenticação
│
├── .env.example
└── composer.json
```

---

## 🚀 Instalação Passo a Passo

### 1. Criar projeto Laravel

```bash
composer create-project laravel/laravel bismart-landing
cd bismart-landing
```

### 2. Instalar Laravel Breeze (autenticação)

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

> Quando perguntar sobre "dark mode" e "opcional stack", selecione **Blade** e **No**.

### 3. Copiar os arquivos deste projeto

Copie todos os arquivos nas pastas correspondentes conforme a estrutura acima.

**Atenção:** Os arquivos em `public/css/app.css` e `public/js/app.js` substituem
os gerados pelo Breeze. O Breeze usa Vite/Tailwind — como este projeto usa CSS puro,
você pode remover o `vite.config.js` e o `package.json` do Breeze, ou simplesmente
não executar o `npm run build`.

### 4. Configurar o banco de dados

Edite o `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bismart_db
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Crie o banco no MySQL:

```sql
CREATE DATABASE bismart_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Executar migrations e seeder

```bash
php artisan migrate
php artisan db:seed
```

Isso cria todas as tabelas e insere:
- **Usuário admin:** `admin@bismartlab.com.br` / senha: `bismart@2024`
- **6 modelos de BI** de exemplo
- **3 depoimentos** de exemplo

### 6. Gerar chave da aplicação

```bash
php artisan key:generate
```

### 7. Ajustar o layout do Breeze

Após instalar o Breeze, ele sobrescreve o `routes/auth.php`. O arquivo deste
projeto é compatível, mas verifique se o Breeze não criou um `AuthenticatedSessionController`
diferente. Se criou, substitua pelo deste projeto (que redireciona para `/admin`).

### 8. Iniciar o servidor

```bash
php artisan serve
```

Acesse: **http://localhost:8000**

---

## 🔐 Acesso ao Painel Admin

URL: `http://localhost:8000/login`

```
E-mail: admin@bismartlab.com.br
Senha:  bismart@2024
```

Após o login, você será redirecionado para `/admin`.

---

## 📄 Páginas Públicas

| URL        | Página                                  |
|------------|-----------------------------------------|
| `/`        | Home com hero, serviços, modelos e CTA  |
| `/sobre`   | Consultoria detalhada, serviços e FAQ   |
| `/modelos` | Galeria de dashboards com filtro        |
| `/contato` | Formulário de solicitação               |

## 🛠️ Páginas Admin

| URL                    | Função                            |
|------------------------|-----------------------------------|
| `/admin`               | Dashboard com estatísticas        |
| `/admin/models`        | Listar / criar / editar / remover modelos BI |
| `/admin/testimonials`  | Listar / criar / editar / remover depoimentos |
| `/admin/contacts`      | Ver mensagens recebidas           |

---

## 🎨 Personalização

### Cores (CSS Variables em `public/css/app.css`)

```css
:root {
  --primary:  #4B0082;   /* Roxo escuro */
  --purple:   #8A2BE2;   /* Roxo médio  */
  --magenta:  #C026D3;   /* Magenta     */
  --orange:   #FF8C00;   /* Laranja     */
}
```

### Informações de contato

Edite diretamente nos Blade files:
- `resources/views/layouts/app.blade.php` → footer
- `resources/views/public/contato.blade.php` → informações de contato

### Novo usuário admin

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name'     => 'Seu Nome',
    'email'    => 'seu@email.com',
    'password' => bcrypt('sua-senha'),
]);
```

---

## 🔗 Como adicionar um modelo Power BI

1. Publique o relatório no Power BI Service
2. Vá em **Arquivo → Inserir relatório → Site ou portal**
3. Copie a URL do atributo `src` do `<iframe>` gerado
4. No admin: `/admin/models/create`
5. Cole a URL no campo "URL de Embed"

---

## 📦 Dependências

- **Laravel 11** — framework PHP
- **Laravel Breeze** — autenticação simples
- **MySQL** — banco de dados
- **Google Fonts** — Syne + DM Sans (carregados via CDN)

> Nenhuma dependência de NPM/Node é obrigatória. O CSS e JS são arquivos puros.
