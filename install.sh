#!/usr/bin/env bash
# ============================================================
#  BI Smart Lab — Script de instalação
#  Compatível com: Linux, macOS, Windows (Git Bash)
#  Uso: bash install.sh
# ============================================================

set -e

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
RED='\033[0;31m'
BOLD='\033[1m'
NC='\033[0m'

echo ""
echo -e "${CYAN}============================================${NC}"
echo -e "${CYAN}   BI Smart Lab — Instalação Laravel       ${NC}"
echo -e "${CYAN}============================================${NC}"
echo ""

# ── 1. Verificar PHP ──────────────────────────────────────
echo -e "${YELLOW}[1/7] Verificando PHP...${NC}"
if ! command -v php &>/dev/null; then
    echo -e "${RED}ERRO: PHP não encontrado. Instale PHP 8.2+${NC}"
    exit 1
fi
PHP_VERSION=$(php -r "echo PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;")
echo -e "${GREEN}✓ PHP $PHP_VERSION encontrado${NC}"

# ── 2. Verificar Composer ─────────────────────────────────
echo -e "${YELLOW}[2/7] Verificando Composer...${NC}"
if ! command -v composer &>/dev/null; then
    echo -e "${RED}ERRO: Composer não encontrado. Instale em https://getcomposer.org${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Composer encontrado${NC}"

# ── 3. Instalar/atualizar dependências ────────────────────
echo -e "${YELLOW}[3/7] Instalando dependências (composer update)...${NC}"
composer update --no-interaction --prefer-dist --optimize-autoloader
echo -e "${GREEN}✓ Dependências instaladas${NC}"

# ── 4. Configurar .env ────────────────────────────────────
echo -e "${YELLOW}[4/7] Configurando .env...${NC}"
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        echo -e "${GREEN}✓ Arquivo .env criado a partir do .env.example${NC}"
    else
        echo -e "${RED}ERRO: .env.example não encontrado${NC}"
        exit 1
    fi
else
    echo -e "${GREEN}✓ Arquivo .env já existe${NC}"
fi

# ── 5. Gerar APP_KEY ──────────────────────────────────────
echo -e "${YELLOW}[5/7] Gerando APP_KEY...${NC}"
php artisan key:generate --ansi
echo -e "${GREEN}✓ Chave da aplicação gerada${NC}"

# ── 6. Banco de dados ─────────────────────────────────────
echo ""
echo -e "${CYAN}============================================${NC}"
echo -e "${BOLD}   Configure o banco de dados no .env      ${NC}"
echo -e "${CYAN}============================================${NC}"
echo ""
echo -e "  Abra o arquivo ${YELLOW}.env${NC} e preencha:"
echo -e "    ${YELLOW}DB_DATABASE${NC}=bismart_db"
echo -e "    ${YELLOW}DB_USERNAME${NC}=seu_usuario"
echo -e "    ${YELLOW}DB_PASSWORD${NC}=sua_senha"
echo ""
echo -e "  Crie o banco no MySQL (se ainda não existir):"
echo -e "    ${CYAN}CREATE DATABASE bismart_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;${NC}"
echo ""
read -p "  Pressione ENTER após configurar o banco para continuar..."
echo ""

# ── 7. Migrations + Seed ──────────────────────────────────
echo -e "${YELLOW}[6/7] Executando migrations...${NC}"
php artisan migrate --force
echo -e "${GREEN}✓ Migrations executadas${NC}"

echo -e "${YELLOW}[7/7] Populando dados iniciais...${NC}"
php artisan db:seed --force
echo -e "${GREEN}✓ Dados iniciais inseridos${NC}"

# ── Permissões (Linux/Mac apenas) ─────────────────────────
if [[ "$OSTYPE" != "msys" && "$OSTYPE" != "win32" && "$OSTYPE" != "cygwin" ]]; then
    chmod -R 775 storage bootstrap/cache 2>/dev/null || true
fi

# ── Resultado ─────────────────────────────────────────────
echo ""
echo -e "${CYAN}============================================${NC}"
echo -e "${GREEN}   ✅  Instalação concluída com sucesso!   ${NC}"
echo -e "${CYAN}============================================${NC}"
echo ""
echo -e "  Inicie o servidor:"
echo -e "    ${YELLOW}php artisan serve${NC}"
echo ""
echo -e "  Site público:    ${CYAN}http://localhost:8000${NC}"
echo -e "  Login admin:     ${CYAN}http://localhost:8000/login${NC}"
echo ""
echo -e "  Credenciais admin:"
echo -e "    E-mail: ${YELLOW}admin@bismartlab.com.br${NC}"
echo -e "    Senha:  ${YELLOW}bismart@2024${NC}"
echo ""
