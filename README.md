# Laravel Monolito Dinâmico

## 1. Sobre o projeto

Projeto de estudo de arquitetura monolítica utilizando
Laravel, Docker e PostgreSQL.

A aplicação exibe uma mensagem Hello World armazenada
no banco de dados. Quando o registro é alterado no
PostgreSQL, a página apresenta o novo conteúdo após
ser atualizada.

## 2. Tecnologias utilizadas

- WSL2 e Ubuntu
- Visual Studio Code
- Docker Desktop
- Docker Compose
- PHP 8.5
- Laravel 13
- PostgreSQL 18
- Composer
- Pest
- SQLite (ambiente de testes)
- Git e GitHub

## 3. Preparando o ambiente

### WSL e Ubuntu

O WSL permite executar um ambiente Linux dentro do Windows.

Caso ainda não esteja instalado, abra o PowerShell como
administrador e execute:

```powershell
wsl --install -d Ubuntu-24.04
```

Reinicie o computador, caso seja solicitado.

Abra o Ubuntu e configure seu usuário e senha.

Verifique a instalação pelo PowerShell:

```powershell
wsl -l -v
```

A distribuição deverá utilizar o WSL2.

Caso já possua um Ubuntu compatível configurado,
não é necessário instalar outra distribuição.

### Git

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

Download:
https://www.docker.com/products/docker-desktop/

Após instalar, abra o Docker Desktop e acesse:

Settings > General

Habilite a utilização do WSL2.

Depois, acesse:

Settings > Resources > WSL Integration

Habilite a integração com a distribuição Ubuntu utilizada.

No terminal do Ubuntu, execute:

```bash
docker --version
docker compose version
docker info
```

Mantenha o Docker Desktop em execução.

### Visual Studio Code

Download:
https://code.visualstudio.com/download

Após instalar, pressione Ctrl + Shift + X e instale
a extensão WSL, desenvolvida pela Microsoft.

Não é necessário instalar PHP, Composer, Laravel,
Node.js ou PostgreSQL diretamente no computador para
executar a funcionalidade Hello World.

## 4. Clonando o projeto

No terminal do Ubuntu, execute:

```bash
mkdir -p ~/projetos
cd ~/projetos
git clone -b main https://github.com/Carlos21-dev/laravel-monolito-dinamico.git
cd laravel-monolito-dinamico
code .
```

- mkdir: cria um diretório.
- cd: acessa um diretório.
- git clone: baixa o projeto do GitHub.
- code .: abre o projeto no VS Code.

Todos os próximos comandos devem ser executados no
terminal do Ubuntu, dentro da pasta do projeto.

## 5. Configurando o ambiente (.env)

Crie o arquivo de configuração local:

```bash
cp -n .env.example .env
```

Esse comando copia todas as configurações do modelo
.env.example sem sobrescrever um arquivo .env existente.

Abra o arquivo:

```bash
code .env
```

IMPORTANTE: não apague o conteúdo completo do arquivo.
Altere somente as variáveis indicadas abaixo, preservando
as demais configurações originais.

### Configurações da aplicação

```env
APP_NAME="Laravel Monolito Dinamico"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8186
```

- APP_NAME: nome da aplicação.
- APP_ENV: ambiente de desenvolvimento.
- APP_KEY: chave de segurança do Laravel.
- APP_DEBUG: exibição de erros durante o desenvolvimento.
- APP_URL: endereço da aplicação.

Na primeira instalação, mantenha APP_KEY vazia.
Ela será preenchida posteriormente pelo Laravel.

Caso já exista uma chave válida, preserve seu valor.

### Configurações do PostgreSQL

Localize as variáveis DB_ e configure:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel_monolito
DB_USERNAME=laravel
DB_PASSWORD=
```

Preencha DB_PASSWORD com uma senha de sua escolha.

Em um banco de dados existente, utilize a senha
configurada originalmente.

O DB_HOST utiliza o nome do serviço PostgreSQL
definido no Docker Compose.

### Configurações do Docker

Confira as seguintes variáveis:

```env
APP_PORT=8186
LOCAL_UID=1000
LOCAL_GID=1000
```

Verifique os identificadores do usuário Linux:

```bash
id -u
id -g
```

Caso os valores sejam diferentes de 1000, ajuste
LOCAL_UID e LOCAL_GID conforme os resultados.

Salve o arquivo com Ctrl + S.

Nunca envie o arquivo .env, senhas ou chaves de
segurança ao GitHub.

## 6. Construindo a imagem Docker

Primeiro, valide as configurações:

```bash
docker compose config --quiet
```

Se não apresentar erros, prossiga:

```bash
docker compose build app
```

Esse comando constrói a imagem PHP utilizando
as instruções do Dockerfile.

## 7. Instalando as dependências

```bash
docker compose run --rm --no-deps app composer install
```

O Composer instala as bibliotecas necessárias para
o funcionamento do Laravel.

A pasta vendor será criada automaticamente.

## 8. Gerando a chave da aplicação

Confirme que existe a variável APP_KEY no arquivo .env.

Na primeira instalação, caso esteja vazia, execute:

```bash
docker compose run --rm --no-deps app php artisan key:generate
```

Esse comando gera a chave de segurança do Laravel.

Resultado esperado:

Application key set successfully.

Não é necessário gerar uma nova chave sempre que
iniciar o projeto.

## 9. Inicializando os contêineres

```bash
docker compose up -d
```

Inicializa os serviços da aplicação e do PostgreSQL.

Verifique o funcionamento:

```bash
docker compose ps
```

Resultado esperado:

- app: em execução na porta 8186.
- db: em execução com status healthy.

## 10. Configurando o banco de dados

Execute as migrations:

```bash
docker compose exec app php artisan migrate
```

Esse comando cria as tabelas necessárias no PostgreSQL,
incluindo a tabela names.

Verifique as migrations:

```bash
docker compose exec app php artisan migrate:status
```

As migrations executadas deverão apresentar o status Ran.

### Populando o banco de dados

Acesse o PostgreSQL:

```bash
docker compose exec db psql -U laravel -d laravel_monolito
```

Confira os registros existentes:

```sql
SELECT * FROM names;
```

Em uma instalação nova, com a tabela vazia, insira
a mensagem:

```sql
INSERT INTO names (name) VALUES ('Hello World!');
```

Consulte novamente:

```sql
SELECT * FROM names;
```

Resultado esperado:

| id | name         |
|----|--------------|
| 1  | Hello World! |

A aplicação consulta especificamente o registro de ID 1.

Não insira a mensagem novamente se o registro já existir.

Para sair do PostgreSQL:

```sql
\q
```

## 11. Acessando a aplicação

Abra o navegador e acesse:

http://localhost:8186/hello-world

Resultado esperado:

Hello World!

### Verificando o dinamismo

Acesse novamente o PostgreSQL:

```bash
docker compose exec db psql -U laravel -d laravel_monolito
```

Altere temporariamente a mensagem:

```sql
UPDATE names SET name = 'Hello Laravel!' WHERE id = 1;
```

Atualize a página no navegador.

O novo conteúdo deverá ser exibido sem modificar
o código PHP.

Restaure a mensagem original:

```sql
UPDATE names SET name = 'Hello World!' WHERE id = 1;
```

Saia do PostgreSQL:

```sql
\q
```

## 12. Estrutura do projeto

```text
laravel-monolito-dinamico/
├── app/                # Código-fonte PHP
├── bootstrap/          # Inicialização do Laravel
├── config/             # Configurações
├── database/           # Migrations
├── public/             # Entrada da aplicação
├── resources/          # Views e recursos visuais
├── routes/             # Rotas
├── storage/            # Logs e arquivos internos
├── tests/              # Testes automatizados
├── vendor/             # Dependências PHP
├── .env                # Configurações locais
├── .env.example        # Modelo de configuração
├── .gitignore          # Arquivos ignorados pelo Git
├── .dockerignore       # Arquivos ignorados no build
├── artisan             # Comandos do Laravel
├── composer.json       # Dependências PHP
├── composer.lock       # Versões das dependências
├── Dockerfile          # Construção da imagem PHP
├── docker-compose.yml  # Gerenciamento dos serviços
├── phpunit.xml         # Configuração dos testes
└── README.md           # Documentação
```

Estrutura resumida dos principais arquivos e diretórios.

O projeto utiliza arquitetura monolítica.

A funcionalidade Hello World utiliza Route, Controller,
Query Builder e View.

Fluxo da aplicação:

```text
Navegador
    |
    v
Route
    |
    v
Controller <--> PostgreSQL
    |
    v
View (Blade)
    |
    v
Resposta HTML
```

## 13. Testes automatizados

```bash
docker compose exec app php artisan test
```

Executa os testes automatizados utilizando o Pest.

O ambiente de testes utiliza SQLite em memória,
separado do PostgreSQL da aplicação.

Resultado esperado:

3 passed (4 assertions)

## 14. Versionamento

- main: versão principal do projeto.
- develop: integração do desenvolvimento.

O Git é utilizado para controle de versão e o GitHub
para armazenamento do repositório.

## 15. Executando novamente o projeto

Após realizar a configuração inicial, abra o
Docker Desktop e acesse o Ubuntu.

Execute:

```bash
cd ~/projetos/laravel-monolito-dinamico
docker compose up -d
code .
```

Acesse:

http://localhost:8186/hello-world

Não é necessário repetir a instalação das dependências,
gerar outra APP_KEY ou popular novamente o banco.

## 16. Desligando o projeto

```bash
docker compose stop
```

Interrompe os contêineres preservando os dados.

Não utilize docker compose down -v para desligar
o projeto, pois essa opção pode excluir o banco.

## 17. Solução de problemas

### No APP_KEY variable was found

Verifique se existe a variável APP_KEY no arquivo .env.

Caso o arquivo esteja incompleto, preserve uma cópia
local segura e utilize o .env.example como base.

Configure novamente as variáveis da seção 5.

Se ainda não existir uma chave válida, execute:

```bash
docker compose run --rm --no-deps app php artisan key:generate
```

### Erro de conexão com o banco

Confira DB_CONNECTION, DB_HOST, DB_DATABASE,
DB_USERNAME e DB_PASSWORD no arquivo .env.

Verifique os serviços:

```bash
docker compose ps
```

Limpe o cache das configurações:

```bash
docker compose exec app php artisan config:clear
```

### Página sem a mensagem Hello World

Verifique se as migrations foram executadas e se
existe o registro de ID 1 na tabela names.

### Contêiner apresentando erro

Consulte os logs da aplicação:

```bash
docker compose logs --tail=50 app
```

Consulte os logs do PostgreSQL:

```bash
docker compose logs --tail=50 db
```

## Integração Contínua (CI)

O projeto utiliza GitHub Actions para automatizar
a validação do código.

O pipeline está configurado no arquivo:

`.github/workflows/ci.yml`

### Quando o pipeline é executado?

- Push nas branches main, develop e ci/**.
- Pull Requests direcionados à main ou develop.

### Etapas do pipeline

1. Baixar o código do repositório.
2. Verificar o ambiente.
3. Preparar o arquivo .env.
4. Construir a imagem Docker.
5. Instalar as dependências com Composer.
6. Gerar a chave da aplicação.
7. Executar os testes automatizados com Pest.

Os testes utilizam SQLite em memória, sem depender
do PostgreSQL local.

### Acompanhamento

Os resultados podem ser consultados na aba Actions
do repositório no GitHub.

Caso algum teste apresente erro, o pipeline falhará.

O projeto utiliza somente CI, sem publicação
automática em um servidor de produção (CD).