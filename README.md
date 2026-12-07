# Laravel Monolito Dinâmico

## 1. Sobre o projeto

Projeto de estudo de arquitetura monolítica. A rota `/hello-world` exibe a mensagem do registro de ID 1 da tabela `names` no PostgreSQL. Alterar esse registro modifica o conteúdo exibido, sem alterar o código PHP.

## 2. Tecnologias

- WSL2 (Ubuntu 24.04 LTS) e VS Code
- Docker Desktop e Docker Compose
- PHP 8.5, Laravel 13 e Composer
- PostgreSQL 18 (aplicação) e SQLite em memória (testes)
- Pest, Git, GitHub e GitHub Actions

## 3. Preparação do ambiente

No Windows, instale o WSL pelo PowerShell como administrador, caso ainda não esteja instalado:

```powershell
wsl --install -d Ubuntu-24.04
```

Reinicie se solicitado, abra o Ubuntu e configure o usuário. Confira a versão do WSL:

```powershell
wsl -l -v
```

A distribuição deve utilizar WSL2.

No Ubuntu, instale o Git, caso necessário:

```bash
sudo apt update
sudo apt install -y git
git --version
```

Configure sua identidade para os commits, substituindo os exemplos pelos seus dados:

```bash
git config --global user.name "Seu Nome"
git config --global user.email "seu-email@example.com"
```

Instale o [Docker Desktop](https://www.docker.com/products/docker-desktop/) no Windows. Em Settings > General, habilite o mecanismo WSL2; em Settings > Resources > WSL Integration, habilite a distribuição Ubuntu. Mantenha o Docker Desktop aberto.

No Ubuntu, confira:

```bash
docker --version
docker compose version
docker info
```

Instale o [VS Code](https://code.visualstudio.com/download) e a extensão WSL da Microsoft. Não é necessário instalar PHP, Composer, Node.js ou PostgreSQL diretamente no computador para executar o Hello World.

## 4. Clonar o repositório

No terminal do Ubuntu:

```bash
mkdir -p ~/projetos
cd ~/projetos
git clone -b main https://github.com/Carlos21-dev/laravel-monolito-dinamico.git
cd laravel-monolito-dinamico
code .
```

Se o projeto já estiver clonado, não clone novamente. Entre na pasta existente e confira `git remote -v` e `git status`. Se estiver na branch desejada, sem alterações pendentes e com remoto configurado, use `git pull --ff-only` para atualizar.

Todos os comandos seguintes devem ser executados no Ubuntu, dentro da pasta do projeto. Use `pwd` para conferir o diretório atual.

## 5. Configurar o .env

Crie o arquivo somente se ainda não existir:

```bash
if [ ! -f .env ]; then cp .env.example .env; fi
code .env
```

Preserve as demais configurações do arquivo. Ajuste as variáveis existentes, sem duplicá-las:

```env
APP_NAME="Laravel Monolito Dinamico"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8186

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=

APP_PORT=8186
LOCAL_UID=1000
LOCAL_GID=1000
```

**Importante:**

- Preencha `DB_PASSWORD` antes de iniciar o Docker. Em um volume existente, mantenha as credenciais originais. Os valores `laravel` e `root` acima correspondem ao ambiente local validado; se o banco existente utilizar outros nomes, preserve-os.
- O `.env.example` utiliza SQLite como conexão inicial. Altere para `pgsql` antes das migrations. O host deve ser `db`, nome do serviço Docker, e não `localhost`.
- Preserve a variável `APP_KEY`. Se estiver vazia na primeira instalação, ela será gerada mais adiante. Não substitua uma chave válida.
- A porta externa é 8186; a interna da aplicação é 8000.
- Nunca envie `.env`, senhas ou chaves para o GitHub.

Confira os identificadores Linux com `id -u` e `id -g` e ajuste `LOCAL_UID` e `LOCAL_GID` se necessário. Salve o arquivo.

## 6. Construir a imagem e instalar as dependências

```bash
docker compose config --quiet
docker compose build app
docker compose run --rm --no-deps app composer install
```

- `config --quiet`: valida a configuração; sem saída indica sucesso.
- `build app`: constrói a imagem PHP.
- `run --rm --no-deps`: cria um container temporário, remove-o após o comando e não inicia os serviços dependentes.
- `composer install`: instala as versões registradas no `composer.lock` e cria a pasta `vendor`.

Execute um comando por vez. Se houver erro, corrija antes de avançar. Instale as dependências antes de iniciar a aplicação.

## 7. Gerar a chave do Laravel

Somente se `APP_KEY` estiver vazia:

```bash
docker compose run --rm --no-deps app php artisan key:generate
```

Gera a chave de criptografia da aplicação. Não é necessário repetir em instalações já configuradas.

## 8. Iniciar os containers

```bash
docker compose up -d
docker compose ps
```

O serviço `app` deve estar em execução com a porta `127.0.0.1:8186->8000/tcp`, e `db` deve estar em execução com status `healthy`.

Confirme a conexão selecionada pelo Laravel:

```bash
docker compose exec app php artisan config:clear
docker compose exec app php artisan config:show database.default
```

O resultado de `database.default` deve ser `pgsql` antes de prosseguir.

## 9. Criar as tabelas

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
```

As migrations criam as tabelas pendentes, incluindo `names`. O status esperado é `Ran`. Se houver erro de conexão, não prossiga até corrigi-lo.

## 10. Inserir o Hello World no PostgreSQL

Acesse o banco utilizando as credenciais configuradas no container, sem precisar informar nomes fixos:

```bash
docker compose exec db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"'
```

No terminal do PostgreSQL, consulte:

```sql
SELECT * FROM names;
```

Em uma instalação nova, com a tabela vazia, insira a mensagem:

```sql
INSERT INTO names (name) VALUES ('Hello World!');
SELECT * FROM names;
```

Resultado esperado:

| id | name |
| --- | --- |
| 1 | Hello World! |

A aplicação consulta o ID 1. Se a tabela já tiver dados, não repita a inserção indiscriminadamente. Se o ID 1 estiver ausente, verifique os registros antes de restaurá-lo. Não é utilizado Seeder.

Saia do PostgreSQL:

```sql
\q
```

## 11. Acessar e validar a aplicação

Abra [http://localhost:8186/hello-world](http://localhost:8186/hello-world).

A página deve exibir `Hello World!`. A rota `/` exibe a página inicial do Laravel.

Para verificar o funcionamento dinâmico, entre novamente no PostgreSQL e, no banco local de estudo, execute:

```sql
UPDATE names SET name = 'Hello Laravel!' WHERE id = 1;
```

Atualize a página. Depois restaure a mensagem:

```sql
UPDATE names SET name = 'Hello World!' WHERE id = 1;
\q
```

## 12. Estrutura do projeto

```text
app/                    Código PHP e controllers
config/                 Configurações do Laravel
database/               Migrations
resources/              Views Blade e recursos
routes/                 Rotas
tests/                  Testes automatizados
vendor/                 Dependências geradas pelo Composer
.env                    Configuração local (não versionada)
.env.example            Modelo de configuração
Dockerfile              Construção da imagem PHP
docker-compose.yml      Serviços, rede e volume
composer.json           Dependências PHP
composer.lock           Versões das dependências
phpunit.xml             Configuração dos testes
.github/workflows/ci.yml Pipeline de CI
```

Fluxo: navegador → rota → controller → consulta PostgreSQL → view Blade → resposta HTML.

## 13. Testes automatizados

```bash
docker compose exec app php artisan test
```

Os testes utilizam Pest e SQLite em memória, separados do PostgreSQL da aplicação. O resultado observado no projeto foi `3 passed (4 assertions)`. A aprovação dos testes não substitui a validação da página com dados no PostgreSQL.

## 14. Versionamento e integração contínua (CI)

- `main`: branch principal.
- `develop`: integração das alterações de desenvolvimento.

Use `git status` para verificar alterações e `git branch -a` para listar branches locais e remotas.

O GitHub Actions utiliza `.github/workflows/ci.yml` para validar o projeto em pushes para `main`, `develop` e `ci/**`, e em pull requests destinados a `main` ou `develop`.

O fluxo prepara o ambiente, configura o `.env`, constrói a imagem Docker, instala dependências, gera a chave e executa os testes. Os resultados ficam na aba **Actions** do GitHub. O projeto possui CI, sem deploy automático (CD).

## 15. Executar novamente o projeto

Abra o Docker Desktop e o Ubuntu:

```bash
cd ~/projetos/laravel-monolito-dinamico
docker compose up -d
code .
```

Acesse http://localhost:8186/hello-world. Não é necessário gerar outra chave ou cadastrar a mensagem novamente se o ambiente e os dados foram preservados.

## 16. Parar o projeto

```bash
docker compose stop
```

Para os containers sem remover os dados. Não utilize `docker compose down -v` para encerrar o ambiente, pois a opção `-v` remove volumes e pode apagar os dados do PostgreSQL.

## 17. Solução de problemas

| Erro | Causa provável e solução |
| --- | --- |
| `no configuration file provided` | Entre na pasta do projeto com `cd ~/projetos/laravel-monolito-dinamico`. |
| `DB_PASSWORD is missing a value` | Preencha a senha no `.env` e valide com `docker compose config --quiet`. |
| `vendor/autoload.php` ausente | Execute `docker compose run --rm --no-deps app composer install` e depois `docker compose up -d`. |
| `No APP_KEY variable was found` | Confira a variável no `.env` e gere a chave se estiver vazia. |
| `Database connection [...] not configured` | Confira a grafia `DB_CONNECTION=pgsql` e limpe o cache de configuração. |
| `role ... does not exist` | Utilize o comando de acesso ao PostgreSQL da seção 10. Em volumes existentes, confira as credenciais originais. |
| `relation "names" does not exist` | Confira se a conexão é `pgsql` e execute as migrations nesse banco. |
| `404 Not Found` | Acesse `/hello-world`, não `/hello`. |
| Página em branco | Confira se o registro de ID 1 existe na tabela `names`. |

Para investigar containers e erros:

```bash
docker compose ps -a
docker compose logs --tail=50 app
docker compose logs --tail=50 db
```

Se alterar o `.env`, limpe o cache do Laravel e confira a conexão novamente. Se necessário, use `docker compose up -d` para aplicar mudanças na configuração dos serviços. Alterar credenciais no `.env` não modifica automaticamente usuários ou senhas de um PostgreSQL já inicializado.

Evite excluir imagens, containers ou volumes de outros projetos para resolver problemas de configuração.
