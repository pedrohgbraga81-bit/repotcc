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
## Fluxo de pedidos e integração S.A.R.A.

O botão Adicionar à triagem cria uma solicitação na fila do projeto, sem registrar uma venda ou coletar dados pessoais. O admin acompanha os pedidos em /admin/pedidos. As etapas esperadas e o contrato da API com o dispositivo/Firebase estão em docs/sara-firebase-integration.md. O passo 5 acima aplica a migration que cria as tabelas da fila e dos eventos.

Configure SARA_DEVICE_TOKEN no .env do servidor antes de conectar o serviço Firebase. A Cloud Function deve usar o token no cabeçalho Authorization: Bearer. A integração Firebase ainda precisa ser implementada e configurada.
