# Projeto: sistema_satisfacao

Este projeto cria um sistema de satisfação de atendimento containerizado usando Docker, PHP (Apache) e MySQL.

Conteúdo:
- app/: código-fonte PHP e CSS
- mysql-init/: script SQL que inicializa o banco de dados e a tabela
- docker-compose.yml: define os serviços (app, mysql, phpmyadmin)
- Dockerfile: imagem da aplicação baseada em php:8.2-apache
- .env: variáveis de ambiente

Como o projeto está organizado (resumo):

- app/index.php: formulário e listagem de avaliações
- app/salvar.php: processa o POST e salva no banco
- app/conexao.php: cria a conexão PDO
- app/style.css: estilo moderno e responsivo
- mysql-init/init.sql: cria banco sistema_curso e tabela satisfacao

Requisitos atendidos (resumo):
- Uso de Docker Compose com 3 containers: app, mysql (MySQL 8) e phpmyadmin
- Banco criado automaticamente via init.sql
- App usa PDO para inserir e ler avaliações
- Dockerfile usa php:8.2-apache, instala pdo_mysql e habilita rewrite
- Porta da app mapeada para 8081 e phpMyAdmin para 8080
- Volume persistente mysql_data

Conceitos explicados

1) O que são containers?
Containers são unidades leves e portáteis que empacotam uma aplicação e suas dependências. Eles isolam processos usando recursos do kernel, permitindo que a mesma aplicação rode consistentemente em qualquer ambiente que suporte Docker.

2) Monolítico vs containerizado
- Monolítico: toda a aplicação (UI, lógica, banco) roda em um único processo/servidor. Pode ser mais simples inicialmente, mas escala e manutenção são mais difíceis.
- Containerizado: divide componentes em serviços independentes (por exemplo: app, banco, ferramenta de administração). Facilita deploy, escalabilidade e isolamento de falhas.

3) Persistência de dados
No Docker, dados em containers são efêmeros por padrão. Para persistência, usamos volumes (ex.: mysql_data) que armazenam os dados fora do ciclo de vida do container, mantendo-os mesmo após reinicializações ou recriações.

4) Comunicação entre containers
Containers na mesma rede do Docker Compose conseguem se comunicar pelo nome do serviço. Por isso a aplicação usa "mysql" como host do banco — o Docker resolve esse nome para o IP do container MySQL.

Comandos úteis

- Construir e subir os containers em background (recomendado):
  docker-compose up -d --build

- Ver logs do serviço app:
  docker-compose logs -f app

- Entrar no container da aplicação (por exemplo, para debug):
  docker-compose exec app bash

- Parar e remover containers:
  docker-compose down

Acesso após iniciar

- Sistema (aplicação): http://localhost:8081
- phpMyAdmin: http://localhost:8080  (usuário: root, senha definida em .env)

Observações finais

- Os arquivos possuem comentários didáticos em português para facilitar entendimento.
- Em produção, reveja práticas de segurança: não versionar senhas, usar usuários com permissões limitadas, configurar backups e TLS.

