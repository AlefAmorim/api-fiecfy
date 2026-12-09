# API fiecfy

Este repositório contém a API REST do projeto <a href="https://github.com/AlefAmorim/Fiecfy" target="_blank">Fiecfy</a>, um clone do Spotify desenvolvido no 3º Módulo do Curso Técnico em Informática para a Internet. Por meio dele, aprendi sobre a arquitetura MVC e apliquei meus conhecimentos de forma prática utilizando a stack **PHP + Laravel**, com banco de dados **MySQL**.

## Stack utilizada

<img src="https://cdn.simpleicons.org/php/777BB4" width="100" height="100" alt="Ícone Linguagem PHP" />
<img src="https://cdn.simpleicons.org/laravel/FF2D20" width="100" height="100" alt="Ícone Framework Laravel" />
<img src="https://cdn.simpleicons.org/mysql/4479A1" width="100" height="100" alt="Ícone SGDB MySQL" />

## Setup do projeto

### Pré-requisitos

- PHP 8.2 ou superior
- Composer
- MySQL
- Git

### Passo a passo

1. Clone o repositório e instale as dependências:

```bash
git clone URL_DESTE_REPOSITORIO api-fiecfy
cd api-fiecfy
composer install
```

2. Crie o arquivo de ambiente (no Windows, use `copy` no lugar de `cp`) e gere a chave da aplicação:

```bash
cp .env.example .env
php artisan key:generate
```

3. Crie o banco de dados no MySQL:

```sql
CREATE DATABASE fiecfy(Ou um nome de sua preferência);
```

4. Configure o `.env`:

```env
APP_URL=http://localhost:8000
APP_FRONT_URL=http://localhost:5173(Ou a URL utilizada pelo seu front-end)

DB_CONNECTION=mysql
DB_HOST=seu_host
DB_PORT=sua_porta
DB_DATABASE=seu_banco
DB_USERNAME=seu_user
DB_PASSWORD=sua_senha

# O cadastro envia um e-mail de boas-vindas.
# Em desenvolvimento, "log" grava o e-mail em storage/logs.
MAIL_MAILER=log
```

5. Execute as migrations, crie o link dos uploads e inicie o servidor:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

A API estará em `http://localhost:8000/api`. Para testar, acesse `http://localhost:8000/api/test-api`.

## Autenticação

As rotas marcadas com 🔒 exigem o token retornado pelo login (Laravel Sanctum):

```http
Authorization: Bearer SEU_TOKEN
Accept: application/json
```

A senha precisa ter ao menos 8 caracteres e conter, **em sequência**, letra maiúscula, letra minúscula, caractere especial e número (ex.: `Senha@123`).

##  Rotas

Parâmetros com `*` são obrigatórios. Para enviar arquivos, use `multipart/form-data`; em rotas `PATCH` com arquivo, envie como `POST` com o campo `_method=PATCH`.

### Teste

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/test-api` | — | Verifica se a API está no ar | — |

### Autenticação

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/auth/register` | — | Cadastra um usuário | `name`\*, `email`\*, `password`\* |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/auth/login` | — | Autentica e retorna o token (`tkn`) | `email`\*, `password`\* |
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/auth/me` | 🔒 | Dados do usuário autenticado | — |

### Usuários

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/users/show-users` | 🔒 | Lista usuários | Query: `limit`, `page`, `term` |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/users/create-user` | 🔒 | Cria um usuário | `name`\*, `email`\*, `password`\* |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/users/update-user` | 🔒 | Atualiza o usuário autenticado | `name`, `email`, `password` |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/users/upload` | 🔒 | Envia a foto de perfil | `profile_pic`\* (arquivo) |

### Gêneros

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/genres/list-genres` | — | Lista gêneros | Query: `limit`, `page` |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/genres/create-genre` | 🔒 | Cria um gênero | `name`\*, `description`\*, `cover_image` (arquivo) |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/genres/update-genre/{id}` | 🔒 | Atualiza um gênero | `name`, `cover_image` (arquivo) |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/genres/inactivate-genre/{id}` | 🔒 | Inativa um gênero (soft delete) | — |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/genres/activate-genre/{id}` | 🔒 | Reativa um gênero | — |
| ![DELETE](https://img.shields.io/badge/DELETE-F93E3E?style=flat-square) | `/api/genres/delete-genre/{id}` | 🔒 | Remove um gênero definitivamente | — |

### Artistas

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/artists/list-artists` | — | Lista artistas | Query: `limit`, `page`, `term` |
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/artists/search-artist/{id}` | — | Busca um artista e seus álbuns | — |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/artists/create-artist` | 🔒 | Cria um artista | `name`\*, `genre_id`\*, `profile_pic_url` (arquivo) |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/artists/update-artist/{id}` | 🔒 | Atualiza um artista | `name`, `genre_id`, `profile_pic_url` (arquivo) |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/artists/inactivate-artist/{id}` | 🔒 | Inativa um artista (soft delete) | — |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/artists/activate-artist/{id}` | 🔒 | Reativa um artista | — |
| ![DELETE](https://img.shields.io/badge/DELETE-F93E3E?style=flat-square) | `/api/artists/delete-artist/{id}` | 🔒 | Remove um artista definitivamente | — |

### Álbuns

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/albums/list-albums` | — | Lista álbuns | Query: `limit`, `page`, `term` |
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/albums/list-album/{id}` | — | Busca um álbum e suas músicas | — |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/albums/create-album` | 🔒 | Cria um álbum | `artist_id`\*, `title`\*, `release_year`\*, `cover_image` (arquivo) |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/albums/update-album/{id}` | 🔒 | Atualiza um álbum | `artist_id`, `title`, `release_year`, `cover_image` (arquivo) |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/albums/inactivate-album/{id}` | 🔒 | Inativa um álbum (soft delete) | — |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/albums/activate-album/{id}` | 🔒 | Reativa um álbum | — |
| ![DELETE](https://img.shields.io/badge/DELETE-F93E3E?style=flat-square) | `/api/albums/delete-album/{id}` | 🔒 | Remove um álbum definitivamente | — |

### Músicas

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/songs/list-songs` | — | Lista músicas | Query: `limit`, `page`, `term` |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/songs/create-song` | 🔒 | Cria uma música | `album_id`\*, `genre_id`\*, `title`\*, `duration_seconds`\*, `is_explicit`\*, `track_number`\*, `audio` (arquivo) |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/songs/update-song/{id}` | 🔒 | Atualiza uma música | `album_id`, `title`, `is_explicit`, `track_number` |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/songs/inactivate-song/{id}` | 🔒 | Inativa uma música (soft delete) | — |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/songs/activate-song/{id}` | 🔒 | Reativa uma música | — |
| ![DELETE](https://img.shields.io/badge/DELETE-F93E3E?style=flat-square) | `/api/songs/delete-song/{id}` | 🔒 | Remove uma música definitivamente | — |

### Playlists

| Método | Rota | Auth | Descrição | Parâmetros |
|---|---|:---:|---|---|
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/playlists/list-public-playlists` | — | Lista playlists públicas | Query: `limit`, `page`, `term` |
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/playlists/list-playlists` | 🔒 | Lista todas as playlists | Query: `limit`, `page` |
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/playlists/list-playlists-user` | 🔒 | Lista as playlists do usuário autenticado | — |
| ![GET](https://img.shields.io/badge/GET-61AFFE?style=flat-square) | `/api/playlists/get-playlist/{id}` | 🔒 | Busca uma playlist | — |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/playlists/create-playlist` | 🔒 | Cria uma playlist | `user_id`\*, `name`\*, `picture_url` (arquivo) |
| ![POST](https://img.shields.io/badge/POST-49CC90?style=flat-square) | `/api/playlists/add-song-playlist/{id}` | 🔒 | Adiciona uma música à playlist | `song_id`\* |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/playlists/update-playlist/{id}` | 🔒 | Atualiza uma playlist | `name`, `public`, `picture_url` (arquivo) |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/playlists/inactivate-playlist/{id}` | 🔒 | Inativa uma playlist (soft delete) | — |
| ![PATCH](https://img.shields.io/badge/PATCH-50E3C2?style=flat-square) | `/api/playlists/activate-playlist/{id}` | 🔒 | Reativa uma playlist | — |
| ![DELETE](https://img.shields.io/badge/DELETE-F93E3E?style=flat-square) | `/api/playlists/delete-playlist/{id}` | 🔒 | Remove uma playlist definitivamente | — |
