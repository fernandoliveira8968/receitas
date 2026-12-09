# Receitas - TP01

**Fernando Miguel Gomes Oliveira**, **22501873**
**Desenvolvimento para Web e Dispositivos Móveis**, **PWS1**

# Introdução

Site de receitas público. Cada receita pertence a uma categoria (1:N)

Tabela Principal - receitas
Tabela secundária - categorias

# Como correr o projeto

Requisitos: PHP, Composer, MySQL

1. Baixar os ficheiros do projeto e entrar na pasta;

2. Instalar as dependências;
composer install

3. Criar os ficheiros ".env" e gerar a key;
cp .env.example .env
php artisan key:generate

4. Criar uma base de dados vazia no MySQL com o nome "receitas" e alterar os dados no ficheiro .env e criar as tabelas e dados de exemplo;
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=receitas
DB_USERNAME=root
DB_PASSWORD=

php artisan migrate:fresh --seed

6. Arrancar o servidor com php artisan serve e abrir http://127.0.0.1:8000;

*Este projeto teve o uso de IA para:*
*- Criação de receitas de exemplo no ReceitasSeeder.php;*
*- Estilização com CSS e grande parte do código HTML (boilerplate code)*
*- Resolução de erros por falha de atenção (falta de imports, falta de virgulas ou ponto e virgulas, etc)*
*- Revisão final de código para correção de erros e otimização de código. Sempre feito por mim manualmente, nunca com puro e único "copiar e colar"*