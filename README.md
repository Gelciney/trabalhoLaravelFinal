# Biblioteca (Laravel 12)

Aplicação CRUD de livros com upload de capa (PNG/JPG), uso de sessões e cookies, login simples e tema claro/escuro.

## Funcionalidades
- CRUD completo de livros (título, autor, ano e capa opcional).
- Upload de capa em `storage/app/public/capas` (PNG/JPG) e remoção automática ao trocar/excluir.
- Cookie `ultimo_livro` mostrando o último livro cadastrado.
- Tema claro/escuro armazenado em sessão.
- Login simples baseado em sessão para criar/editar/excluir.

## Pré-requisitos
- PHP 8.2+
- Composer
- Node 18+ (para build do Vite, se quiser usar)
- MySQL (padrão, pode ajustar para PostgreSQL/SQL Server)

## Configuração
1. Instale dependências:
   ```bash
   composer install
   ```
2. Copie `.env.example` para `.env` e configure o banco MySQL:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=trabalho_final
   DB_USERNAME=seu_usuario
   DB_PASSWORD=sua_senha
   ```
   Credenciais de login simples (podem ser alteradas):
   ```
   APP_LOGIN_EMAIL=admin@example.com
   APP_LOGIN_PASSWORD=secret
   FILESYSTEM_DISK=public
   SESSION_DRIVER=database
   ```
3. Gere a key de app:
   ```bash
   php artisan key:generate
   ```
4. Rode as migrações (inclui tabela de sessões):
   ```bash
   php artisan migrate
   ```
5. Crie o link simbólico para exibir capas:
   ```bash
   php artisan storage:link
   ```
6. Suba o servidor:
   ```bash
   php artisan serve
   ```

## Uso
- Acesso público: listar livros e ver tema claro/escuro.
- Acesso autenticado: cadastrar/editar/excluir livros. Faça login em `/login` com as credenciais configuradas em `.env`.

## Repositório público
Após receber o acesso ao GitHub/GitLab, basta rodar:
```bash
git remote add origin <url-do-repositorio>
git push -u origin main
```
e enviar o link público para avaliação.
