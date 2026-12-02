# tipi05-davilla
Projeto integrador Back-End da turma TIPI 05 - SENAC SMP


## Executar o DaVilla

1. Copie `src/.env.example` para `src/.env`.
2. Inicie os servicos com `docker compose up --build -d`.
3. Instale as dependencias PHP com `docker compose run --rm composer install`.
4. Gere a chave com `docker compose exec php php artisan key:generate`.
5. Crie ou atualize as tabelas com `docker compose exec php php artisan migrate --force`.

O site fica disponivel em `http://localhost:8081`. Para carregar os registros de demonstracao de `backup/db_davilla.sql`, importe o arquivo no banco `davilla` antes de executar as migrations. A migration do projeto completa o esquema antigo e adapta os nomes das tabelas sem apagar os registros.
O arquivo `backup/ajustarNoBanco.sql` e um script manual legado. Use o fluxo de migrations acima; esse script tenta recriar colunas e inserir dados, podendo falhar ou duplicar registros.
