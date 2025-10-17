# API — Produtos Favoritos do Usuário

Este projeto é uma API cujo objetivo é gerenciar os produtos favoritos do usuário, oferecendo endpoints para cadastro, listagem e remoção de favoritos, com foco em desempenho e estabilidade.

## Decisões e arquitetura

- Rate limiting no login: proteção contra abuso de requisições (limite de 100 requisições por minuto por IP).
- Cache-aside: melhora de performance e redução de carga no banco, utilizando cache para leitura e invalidando/atualizando no fluxo de escrita.
- Abordagem DDD adaptada:
  - Services para regras de negócio,
  - Repositories para acesso ao banco e gerenciamento do cache-aside,
  - Adapters para integração com APIs externas e provedor de cache.
- Banco de dados: PostgreSQL.

## Pré-requisitos

Você pode executar o projeto de duas formas: via Docker (recomendado, com Laravel Sail) ou localmente.

- Docker e Docker Compose (recomendado) — para usar via Laravel Sail
- OU ambiente local:
  - PHP 8.2+ (recomendado 8.3/8.4)
  - Composer 2.x
  - PostgreSQL 13+ (recomendado 14+)
  - Redis (opcional, recomendado para cache; caso não use, defina CACHE_DRIVER=file)

## Configuração do ambiente (.env)

Copie o arquivo de exemplo e ajuste as variáveis:


## Instalação do ambiente

- git clone https://github.com/cerf/my-products.git
- cd my-products
- cp .env.example .env
- docker-compose up -d --build
- docker-compose exec laravel composer install
- docker-compose exec laravel php artisan migrate
