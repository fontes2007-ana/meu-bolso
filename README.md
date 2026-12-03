\# Meu Bolso



Sistema web de controle financeiro pessoal, feito para o Trabalho Final de Desenvolvimento Web III (IFSudeste MG, Campus Muriaé).



\*\*Integrante:\*\* ANA CLARA FONTES



O usuário registra receitas e despesas, organiza por categorias e acompanha o saldo de cada mês.



\## Tecnologias



\- API: Laravel 12 com Sanctum (autenticação por token) e SQLite

\- Front-end: Vue 3 com Vue Router, Pinia e Axios



\## Funcionalidades



\- Cadastro, login e logout

\- CRUD de categorias (nome e cor)

\- CRUD de lançamentos (descrição, valor, tipo, data, categoria e observação)

\- Resumo do mês com receitas, despesas e saldo

\- Filtros por mês, tipo e categoria, e busca pela descrição

\- Mensagens de sucesso e erro após cada operação



\## Como rodar



\### API (`api-controle-financeiro`)



&#x20;   composer install

&#x20;   copy .env.example .env

&#x20;   php artisan key:generate

&#x20;   php artisan migrate

&#x20;   php artisan serve



A API fica em http://127.0.0.1:8000.



\### Front-end (`front-controle-financeiro`)



&#x20;   npm install

&#x20;   npm run dev



O front fica em http://localhost:5173. O endereço da API está no arquivo `.env` (`VITE\_API\_URL`).



\## Endpoints



| Método | Rota | Descrição |

|---|---|---|

| POST | /api/register | Cadastro |

| POST | /api/login | Login |

| POST | /api/logout | Logout |

| GET/POST | /api/categorias | Listar e criar categorias |

| GET/PUT/DELETE | /api/categorias/{id} | Ver, editar e excluir categoria |

| GET/POST | /api/lancamentos | Listar (com filtros) e criar lançamentos |

| GET | /api/lancamentos/resumo | Receitas, despesas e saldo do mês |

| GET/PUT/DELETE | /api/lancamentos/{id} | Ver, editar e excluir lançamento |



\## Rotas do front



/login, /cadastro, /lancamentos, /lancamentos/novo, /lancamentos/:id/editar e /categorias. As rotas internas exigem login.

