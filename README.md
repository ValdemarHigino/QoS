 Sistema de Playlist Musical

Projeto académico desenvolvido no âmbito da disciplina Qualidade nos Sistemas de Informação, com foco na implementação prática de testes automatizados reais, execução em múltiplos ambientes (local e Docker) e integração com pipelines de Integração Contínua (CI/CD) através do GitHub Actions.

 Autores e Colaboradores

Valdemar Higino Vita Maladila

Sofia Kindembi Ernesto Lumueno

 Colaborador

Eng. Balduino Fernando

 Objetivo do Projeto

O objetivo principal deste projeto é demonstrar, de forma prática e funcional, os seguintes conceitos:

Desenvolvimento de uma aplicação web funcional

Persistência real de dados em base de dados relacional

Escrita e execução de testes automatizados reais

Execução do sistema em:

Ambiente local (bare metal)

Ambiente containerizado (Docker)

Implementação de CI/CD com GitHub Actions

Garantia de qualidade e validação do comportamento do sistema

 Funcionalidades Implementadas

 Cadastro de Artistas

 Cadastro de Músicas

 Associação entre artistas e músicas

 Listagem de artistas cadastrados

 Listagem de músicas com respetivos artistas

 Remoção de artistas

 Remoção de músicas
 Interface web simples, clara e funcional
 Persistência de dados em PostgreSQL

Testes automatizados com PHPUnit

 Execução via Docker ou diretamente no sistema

 Tecnologias Utilizadas

PHP 8.28

PostgreSQL

PDO (PHP Data Objects)

Docker

Docker Compose

PHPUnit

GitHub Actions

HTML5

CSS3

 Estrutura do Projeto
playphp/
│
├── public/
│   ├── index.php
│   ├── gravar_artista.php
│   ├── gravar_musica.php
│   ├── apagar_artista.php
│   ├── apagar_musica.php
│   └── css/
│       └── style.css
│
├── src/
│   └── db.php
│
├── tests/
│   ├── ArtistTest.php
│   └── MusicTest.php
│
├── .github/
│   └── workflows/
│       └── ci.yml
│
├── Dockerfile
├── docker-compose.yml
├── composer.json
├── phpunit.xml
└── README.md

 Base de Dados

O sistema utiliza PostgreSQL, com duas tabelas principais:

artists

musics

Cada música está associada a um artista através de uma chave estrangeira.

 Testes Automatizados

Os testes foram implementados com PHPUnit e validam:

Inserção de artistas

Inserção de músicas

Associação correta entre artista e música

Persistência real dos dados na base de dados

Os testes são executados:

Localmente

Automaticamente via GitHub Actions

 Execução com Docker

Para executar o projeto com Docker:

docker-compose up -d --build


A aplicação ficará disponível em:

http://localhost:8080

Integração Contínua (CI/CD)

O projeto utiliza GitHub Actions para:

Instalar dependências

Configurar ambiente

Executar testes automatizados

Validar o funcionamento do sistema a cada push

O workflow está definido em:

.github/workflows/ci.yml

Considerações Finais

Este projeto demonstra a aplicação prática dos conceitos de qualidade de software, testes reais, automação, containers e integração contínua, garantindo que o sistema funciona corretamente em diferentes ambientes e que os dados são realmente persistidos e validados.