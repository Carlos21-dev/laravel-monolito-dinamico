# Laravel Monolito Dinâmico

## 1. Sobre o projeto

Projeto de estudo de arquitetura monolítica utilizando Laravel,
Docker e PostgreSQL.

O objetivo é compreender a configuração de um ambiente de
desenvolvimento, implementar uma página Hello World, realizar
testes automatizados e utilizar o Git para versionamento.

## 2. Tecnologias utilizadas

- WSL2 e Ubuntu 24.04 LTS
- Visual Studio Code
- Docker Desktop
- Docker Compose
- PHP 8.5
- Laravel 13
- PostgreSQL 18
- Composer
- Pest
- Git e GitHub

## 3. Preparando o ambiente

Antes de executar o projeto, é necessário instalar e configurar
as seguintes ferramentas.

### WSL e Ubuntu

O WSL permite utilizar um ambiente Linux dentro do Windows.

Abra o PowerShell como administrador e execute:

```powershell
wsl --install -d Ubuntu-24.04
```

Reinicie o computador, caso seja solicitado, e configure
seu usuário e senha do Ubuntu.

Para verificar a instalação:

```powershell
wsl -l -v
```

O Ubuntu deverá estar utilizando a versão 2 do WSL.

Para acessar o Ubuntu:

```powershell
wsl -d Ubuntu-24.04
```

### Git

O Git é responsável pelo versionamento do projeto.

No terminal do Ubuntu, execute:

```bash
sudo apt update
sudo apt install -y git
```

Verifique a instalação:

```bash
git --version
```

### Docker Desktop

O Docker permite executar a aplicação e o banco de dados
sem instalar essas ferramentas diretamente no computador.

Download:
https://www.docker.com/products/docker-desktop/

Após instalar, abra o Docker Desktop e acesse:

Settings > Resources > WSL Integration

Habilite a integração com Ubuntu-24.04.

No terminal do Ubuntu, verifique a instalação:

```bash
docker --version
docker compose version
docker info
```

Mantenha o Docker Desktop aberto durante a execução do projeto.

### Visual Studio Code

O VS Code será utilizado para visualizar e editar o código.

Download:
https://code.visualstudio.com/download

Após instalar, abra o VS Code, pressione Ctrl + Shift + X
e instale a extensão WSL, desenvolvida pela Microsoft.

Não é necessário instalar PHP, Laravel, Composer ou PostgreSQL
diretamente no computador.

## 4. Clonando o projeto

No terminal do Ubuntu, execute:

```bash
mkdir -p ~/projetos
cd ~/projetos
git clone https://github.com/Carlos21-dev/laravel-monolito.git
cd laravel-monolito-dinamico
code .
```

- mkdir: cria uma pasta para armazenar os projetos.
- cd: acessa um diretório.
- git clone: baixa o projeto do GitHub.
- code .: abre o projeto no VS Code.

Caso o repositório seja privado, será necessário possuir
permissão de acesso e autenticar-se no GitHub.

Todos os próximos comandos devem ser executados no terminal
do Ubuntu, dentro da pasta laravel-monolito.

## 5. Configurando o ambiente

Crie o arquivo .env, caso ainda não exista:

```bash
cp -n .env.example .env
```

Esse comando copia o modelo das configurações do projeto.

Abra o arquivo:

```bash
code .env
```

Confira as configurações do PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel_monolito
DB_USERNAME=laravel
DB_PASSWORD=
```

Preencha DB_PASSWORD com uma senha de sua escolha para
uma instalação nova. Caso o banco já exista, utilize
a senha original.

Confira também:

```env
APP_URL=http://localhost:8186
APP_PORT=8186
LOCAL_UID=1000
LOCAL_GID=1000
```

Para verificar os identificadores do usuário Linux:

```bash
id -u
id -g
```

Caso sejam diferentes de 1000, ajuste LOCAL_UID e LOCAL_GID.

Nunca envie o arquivo .env ou senhas reais ao GitHub.

## 6. Construindo a imagem Docker

```bash
docker compose build app
```

Esse comando prepara o ambiente PHP utilizando as
instruções definidas no Dockerfile.

## 7. Instalando as dependências

```bash
docker compose run --rm --no-deps app composer install
```

O Composer instala as bibliotecas necessárias para
o funcionamento do Laravel.

A pasta vendor será criada automaticamente.

## 8. Gerando a chave da aplicação

Na primeira instalação, caso APP_KEY esteja vazia no .env:

```bash
docker compose run --rm --no-deps app php artisan key:generate
```

Esse comando gera a chave de segurança do Laravel.

## 9. Iniciando os contêineres

```bash
docker compose up -d
```

Inicializa a aplicação Laravel e o PostgreSQL.

Para verificar se os contêineres estão funcionando:

```bash
docker compose ps
```

Os serviços app e db deverão estar em execução.
O PostgreSQL deverá apresentar o status healthy.

## 10. Configurando o banco de dados

## 10. Configurando o banco de dados

```bash
docker compose exec app php artisan migrate
```

Executa as migrations e cria as tabelas necessárias.

Para verificar as migrations:

```bash
docker compose exec app php artisan migrate:status
```

### Populando o banco de dados

Acesse o PostgreSQL:

```bash
docker compose exec db psql -U laravel -d laravel_monolito
```

Insira a mensagem na tabela names, caso esteja vazia:

```sql
INSERT INTO names (name) VALUES ('Hello World!');
```

Confira o registro:

```sql
SELECT * FROM names;
```

Para sair do PostgreSQL:

```sql
\q
```

A página Hello World consome a informação diretamente
do banco de dados. Ao alterar o registro no PostgreSQL
e atualizar a página, a mensagem será atualizada.

## 11. Acessando a aplicação

Abra o navegador e acesse:

http://localhost:8185/hello-world

Resultado esperado:

Hello World!

## 12. Estrutura do projeto

```text
laravel-monolito/
├── app/                  # Código-fonte PHP
├── bootstrap/            # Inicialização do Laravel
├── config/               # Configurações
├── database/             # Migrations
├── public/               # Entrada da aplicação
├── resources/            # Interfaces e recursos visuais
├── routes/               # Rotas
├── storage/              # Logs e arquivos da aplicação
├── tests/                # Testes automatizados
├── vendor/               # Dependências PHP
├── .env                  # Configurações locais
├── .env.example          # Modelo de configuração
├── artisan               # Comandos do Laravel
├── composer.json         # Dependências PHP
├── composer.lock         # Versões das dependências
├── Dockerfile            # Construção da imagem PHP
├── docker-compose.yml    # Gerenciamento dos contêineres
└── README.md             # Documentação do projeto
```

Estrutura resumida dos principais arquivos e diretórios.

O projeto possui uma única aplicação Laravel, organizada
em arquitetura monolítica e utilizando o padrão MVC.

## 13. Testes automatizados

```bash
docker compose exec app php artisan test
```

Executa os testes automatizados existentes utilizando o Pest.

Resultado esperado:

3 passed (4 assertions)

## 14. Versionamento

- main: versão principal do projeto.
- develop: integração do desenvolvimento.
- feature/hello-world: desenvolvimento da funcionalidade.


Fluxo de integração:

feature → develop → main

## 15. Executando novamente o projeto

Após a configuração inicial, basta abrir o Docker Desktop,
acessar o Ubuntu e executar:

```bash
cd ~/projetos/laravel-monolito
docker compose up -d
code .
```

Não é necessário repetir toda a instalação.

## 16. Desligando o projeto

```bash
docker compose stop
```

Interrompe os contêineres sem excluir os dados do PostgreSQL.

Não utilize docker compose down -v, pois essa opção
pode excluir o volume do banco de dados.