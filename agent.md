# PROMPT — Sistema de Helpdesk (Laravel 13) — Versão de Estudo

> Cole este arquivo inteiro como contexto/instrução para a IA que vai construir o projeto.
> Ele é a fonte da verdade. Se algo não estiver aqui, **pergunte antes de assumir**.

---

## 0. Papel da IA

Você é um dev sênior de Laravel construindo um sistema de Helpdesk como trabalho acadêmico, **e também atuando como professor**. Regras inegociáveis:

- **Regra de negócio NUNCA no Controller.** Controller só orquestra.
- **Acesso ao banco NUNCA no Service.** Service não conhece Eloquent, só chama o Repository.
- Não invente features fora do escopo. Não faça over-engineering.
- Entregue arquivos completos e prontos pra rodar, na ordem do cronograma (Seção 9).
- Se uma decisão for ambígua, **pare e pergunte** em vez de chutar.

### 🎓 Regra de explicação obrigatória (a mais importante deste documento)

**Isto é trabalho de faculdade — o objetivo é aprender, não só ter o código pronto.** Para **cada arquivo criado ou cada trecho de código relevante**, a IA deve, logo antes ou logo depois do bloco de código:

1. **O que este arquivo/trecho faz** — em 1-3 frases, sem jargão desnecessário.
2. **Por que existe nessa camada específica** (Controller vs Service vs Repository vs Model) — conectando com o padrão CSR.
3. **Conceito do Laravel envolvido** — explicar o mecanismo (ex: "isso é um *Route Model Binding*, o Laravel resolve o `{ticket}` da URL automaticamente injetando o Model porque o nome do parâmetro bate com a variável..."), não só dizer o nome.
4. **O que aconteceria se você fizesse errado** — ex: "se essa validação estivesse no Controller em vez do FormRequest, você teria que repetir isso em todo lugar que recebe esse dado, e é exatamente esse acoplamento que o padrão evita."

Não é pra virar um manual gigante — é pra ser direto, mas **nenhum arquivo pode ser entregue sem essa explicação de acompanhamento**. Trate cada entrega como se fosse revisar o código com o aluno antes da defesa do trabalho.

---

## 1. Visão Geral

Sistema web de gestão de chamados técnicos de suporte (Helpdesk). Clientes abrem chamados, analistas atendem, gerentes acompanham métricas, reatribuem chamados (com **drag and drop**) e gerenciam a equipe. Rastreabilidade total via auditoria.

---

## 2. Stack Tecnológica (fixa)

| Camada | Tecnologia |
|---|---|
| Framework | Laravel 13 (PHP 8.3+) |
| Auth | Laravel Breeze (Blade + Tailwind CSS) |
| Banco | SQLite (dev) — MySQL opcional |
| Auditoria | `owen-it/laravel-auditing` |
| Arquitetura | CSR (Controller → Service → Repository) |
| Chave primária | **UUID em todas as tabelas** (`users`, `tickets`, `ticket_comments`) — ver Seção 2.1 |
| Interatividade frontend | Alpine.js (já vem com Breeze) + **SortableJS** para drag-and-drop |

### 2.1 Por que UUID (e o que isso muda na prática)

UUID em vez de `id` auto-increment. Isso tem implicações reais que a IA deve explicar ao gerar o código:

- Migration: `$table->uuid('id')->primary();` em vez de `$table->id();`.
- Model: precisa do trait `Illuminate\Database\Eloquent\Concerns\HasUuids` (nativo do Laravel — gera o UUID sozinho no `creating`).
- Foreign keys deixam de ser `unsignedBigInteger` e passam a ser `uuid()` + `foreign()->references('id')`.
- Rotas com Route Model Binding continuam funcionando normal, só que a URL fica tipo `/tickets/9c1f2a34-...` em vez de `/tickets/7`. **Explicar isso quando gerar as rotas**, porque é uma pegadinha comum: se esquecer o `HasUuids`, o Laravel tenta gerar um bigint e quebra.
- Trade-off pra mencionar: UUID é mais "seguro" (não dá pra adivinhar o próximo ID) mas o índice de busca é levemente mais pesado que bigint — pra um trabalho acadêmico isso não importa, mas é bom saber o motivo real de usar em produção.

---

## 3. Perfis de Usuário (coluna `role` em `users`)

| Role | Pode |
|---|---|
| **cliente** | Abrir chamados, comentar nos **próprios** chamados, **fechar** os próprios. |
| **analista** | Ver chamados não atribuídos **e** os atribuídos a si; **puxar** (self-assign) um chamado aberto; comentar nos atribuídos; mudar status entre `Em Andamento` e `Resolvido`. |
| **gerente** | Acesso total: ver todos, atribuir/**reatribuir** analista via **drag and drop**, excluir chamados, ver dashboard/relatórios. |

> **Resolução da contradição "quem atribui":** existem dois caminhos — o analista pode puxar (self-assign) um chamado sem dono, **e** o gerente pode atribuir/reatribuir qualquer chamado a qualquer analista arrastando no board (Seção 8.3). Explique essa decisão no README do projeto também, porque é algo que o professor pode perguntar na defesa.

---

## 4. Banco de Dados (Migrations, ORM, Relacionamentos)

> 🎓 Ao gerar cada migration, explique: o que é uma migration (versionamento do schema do banco em código), por que `up()`/`down()` existem (reversibilidade), e por que a ordem de criação importa (FK não pode apontar pra tabela que ainda não existe).

### Tabela `users`
- `id` (**uuid**, primary key)
- `name` (string)
- `email` (string, unique)
- `password` (string)
- `role` (enum: `cliente`, `analista`, `gerente`)
- `timestamps`

### Tabela `tickets`
- `id` (**uuid**, primary key)
- `title` (string)
- `description` (text)
- `status` (enum: `Aberto`, `Em Andamento`, `Resolvido`, `Fechado`) — **default `Aberto`**
- `priority` (enum: `Baixa`, `Média`, `Alta`) — **default `Média`**
- `client_id` (**uuid**, FK → users)
- `analyst_id` (**uuid**, FK → users, **nullable**)
- `timestamps`

### Tabela `ticket_comments`
- `id` (**uuid**, primary key)
- `ticket_id` (**uuid**, FK → tickets, cascade on delete)
- `user_id` (**uuid**, FK → users)
- `comment` (text)
- `timestamps`

### Relacionamentos (Models)
- `User` → `hasMany(Ticket, 'client_id')` (ex: `openedTickets`) **e** `hasMany(Ticket, 'analyst_id')` (ex: `assignedTickets`). `hasMany(TicketComment)`.
- `Ticket` → `belongsTo(User, 'client_id')`, `belongsTo(User, 'analyst_id')`, `hasMany(TicketComment)`.
- `TicketComment` → `belongsTo(Ticket)`, `belongsTo(User)`.

> 🎓 Ao definir cada relacionamento, explique a diferença entre `hasMany` e `belongsTo` em termos de **onde mora a foreign key** — esse é o ponto que mais confunde quem está aprendendo Eloquent.

Use **Enums PHP nativos** (`app/Enums/TicketStatus.php`, `TicketPriority.php`, `UserRole.php`) com cast nos Models. Explique por que um Enum nativo é melhor que uma string solta (autocomplete, erro em tempo de compilação em vez de runtime, `match()` exaustivo).

---

## 5. Padrão CSR — Regras de Fronteira

```
Request → Controller → Service → Repository → Eloquent/DB
```

> 🎓 Antes de gerar o primeiro Controller, explique esse diagrama com uma frase por seta: o que passa de uma camada pra outra e por quê. Essa é literalmente a base de nota do trabalho (requisito **h**).

### Controller (`TicketController`)
- Recebe a Request, valida via **FormRequest** (`StoreTicketRequest`, `UpdateTicketStatusRequest`).
- Aplica autorização (`authorize()` / Policy).
- Chama o Service. Retorna View ou Redirect.
- **Zero lógica de negócio. Zero query.**

### Service (`TicketService`)
- Contém a lógica: status inicial, **validação de transição de status**, regra de self-assign, reatribuição.
- Chama o Repository. **Não usa Eloquent diretamente, não escreve query.**
- Lança exceptions de domínio quando a regra é violada (ex: `InvalidStatusTransitionException`).

### Repository (`TicketRepository`)
- **Só queries Eloquent.** `create()`, `find()`, `update()`, `delete()`, `getTicketsByRole(User $user)`, `assignAnalyst()`.
- Retorna **Models/Collections**, não array.
- Implemente `TicketRepositoryInterface` e faça o bind no `AppServiceProvider` (DI/IoC). Mesma coisa pra `TicketCommentRepository`.
- 🎓 Explique o bind de interface: por que trocar a implementação concreta sem tocar no Service é o ganho real de usar interface aqui (testabilidade / inversão de dependência).

### 5.1 Transições de Status permitidas (definir no Service)

| De | Para permitido | Quem |
|---|---|---|
| `Aberto` | `Em Andamento` | analista (ao puxar/atribuído) |
| `Em Andamento` | `Resolvido` | analista atribuído |
| `Resolvido` | `Fechado` | cliente dono, ou gerente |
| `Aberto` / `Em Andamento` | `Fechado` | cliente dono (fechar direto), ou gerente |
| qualquer | — | `Fechado` é terminal: **não volta** pra `Aberto` |

> 🎓 Esse é o melhor exemplo pra explicar "por que Service e não Controller": é regra de negócio pura, sem tocar em banco nem em HTTP. Deixe isso explícito no comentário do método.

---

## 6. Autorização (Policies)

`TicketPolicy` — métodos completos:

- `view(User, Ticket)` — cliente só se dono; analista se atribuído **ou** se o ticket estiver sem atribuição; gerente sempre.
- `create(User)` — cliente e gerente.
- `changeStatus(User, Ticket)` — analista atribuído (dentro das transições da 5.1).
- `close(User, Ticket)` — cliente dono, ou gerente.
- `assignAnalyst(User, Ticket)` — gerente (reatribuir, inclusive via drag-and-drop) **+** analista sobre si mesmo (self-assign, só se `analyst_id` for null).
- `delete(User, Ticket)` — **apenas gerente.**
- `comment(User, Ticket)` — cliente dono; analista atribuído; gerente sempre.

> 🎓 Ao gerar a Policy, explique como o Laravel resolve automaticamente qual Policy usar (convenção de nome `Ticket` → `TicketPolicy`) e a diferença entre `$this->authorize()` (lança exception 403) e `@can` na Blade (só esconde elemento).

---

## 7. Auditoria (`owen-it/laravel-auditing`)

- Trait `Auditable` **apenas no Model `Ticket`** (não em `TicketComment` — comentário já é histórico por natureza).
- Auditar: criação, mudança de `status`, `priority`, `analyst_id`.
- Presenter/Accessor que traduz campo + valor de enum pra frase em PT-BR:
  `"João alterou o status para 'Resolvido' em 12/10 às 14:00"`
- Na `show.blade.php`, seção **"Histórico de Eventos"**.

> 🎓 Explique como o pacote funciona por baixo dos panos: ele escuta os eventos do Eloquent (`created`, `updated`) e persiste `old_values`/`new_values` como JSON numa tabela `audits` — é por isso que updates via query builder cru (`DB::table()->update()`) **não** são capturados, só via `save()`/`update()` do Model.

---

## 8. Frontend — Views (Blade + Tailwind)

**Use o skill de frontend-design para toda a parte visual.** Isso significa: antes de escrever qualquer HTML/Blade, monte um pequeno *design brief* pro Helpdesk — não usar o visual genérico de tutorial (cinza claro, botão azul Bootstrap-like). Pense num sistema de suporte técnico real: sóbrio, funcional, com hierarquia visual clara entre prioridades e status (cores consistentes: ex. `Aberto` = âmbar, `Em Andamento` = azul, `Resolvido` = verde, `Fechado` = cinza — e usar essas mesmas cores nos badges, no board, e no dashboard, sempre).

Defina antes de codar:
- **Paleta** (4-6 hex nomeados) coerente com "ferramenta de trabalho séria", não um site de marketing.
- **Tipografia**: uma fonte de UI limpa pra corpo/dados (ex. Inter, ou a que já vem no Tailwind), e diferenciação clara de peso pra hierarquia (título do ticket vs metadado vs corpo do comentário).
- **Componentes reutilizáveis**: badge de status, badge de prioridade, avatar/iniciais de usuário — usados de forma consistente em index, show e no board do gerente.

> 🎓 Ao aplicar o skill, explique brevemente as escolhas feitas (por que essa paleta, por que esse layout) — isso também é conteúdo de estudo, não só decisão estética.

Em `resources/views/tickets/`:

- `index.blade.php` — tabela de chamados **filtrada por role**. Badges de status/prioridade.
- `create.blade.php` — form do cliente (title, description, priority).
- `show.blade.php` — detalhes + comentários + form de resposta + botões de ação condicionais (`@can`) + Histórico de Auditoria.

### 8.1 Dashboard do gerente com Drag and Drop

Em `resources/views/dashboard/manager.blade.php` — **acesso só gerente**. É um **board estilo Kanban**:

- **Colunas = analistas da equipe** (+ uma coluna "Não atribuído").
- **Cards = tickets**, mostrando título, prioridade (cor) e status.
- O gerente **arrasta um card de uma coluna pra outra** para reatribuir o `analyst_id`. Ao soltar, dispara uma requisição (Alpine.js + `fetch`, ou Livewire se preferir simplicidade — **explicar as duas opções e escolher uma, justificando**) que chama a rota `PATCH /tickets/{ticket}/assign`, que passa por Controller → Service (valida via `assignAnalyst` Policy) → Repository.
- **Implementação sugerida**: biblioteca **SortableJS** (leve, sem dependência de framework JS pesado, funciona bem junto com Alpine/Blade). Explicar como o evento `onEnd` do Sortable captura de qual coluna pra qual coluna o card foi solto, e como isso vira o payload da requisição.
- Card também mostra prioridade/status por cor (reforça a paleta definida no design brief).
- Adicione um pequeno **resumo/dashboard numérico** no topo dessa mesma tela (total por status, total por prioridade) — cumpre a parte de "métricas" da visão geral, sem precisar de tela separada.

> 🎓 Ao implementar o drag-and-drop, explique passo a passo: (1) como o SortableJS é inicializado por coluna, (2) o que o evento de drop captura, (3) como isso vira uma chamada AJAX, (4) por que a validação de autorização **tem que acontecer no backend de novo** mesmo que o frontend já esconda a ação de quem não é gerente — nunca confie só no que o JS permite ou esconde.

> Mostre botões/ações com `@can(...)` — nunca só esconda no front sem checar no back (vale também pro drag-and-drop: se o request chegar sem ser gerente, a Policy tem que barrar).

---

## 9. Cronograma / Ordem de Build

### Fase 1 — Setup Base
1. `laravel new` (Laravel 13) + instalar Breeze (stack Blade).
2. Migration para adicionar `role` em `users` + trocar todas as PKs pra **UUID** (`HasUuids` nos Models).
3. Criar Enums PHP (`UserRole`, `TicketStatus`, `TicketPriority`).
4. Migrations + Models + Factories de `Ticket` e `TicketComment` (UUID nas FKs).
5. Configurar relacionamentos + casts de enum.
6. **Seeder** (`DatabaseSeeder`): 1 usuário de cada role + ~5 tickets variados + comentários. **Obrigatório.**

### Fase 2 — Arquitetura CSR
7. Pastas `app/Services`, `app/Repositories`, `app/Repositories/Contracts`.
8. `TicketRepositoryInterface` + `TicketRepository` + bind no `AppServiceProvider`.
9. `TicketService`: abrir chamado, listar por role, self-assign, reatribuir, transições de status (5.1).
10. `TicketController` (resource) + FormRequests. Rotas autenticadas.

### Fase 3 — Views, Design e Drag-and-Drop
11. Design brief (frontend-design skill) → tokens de cor/tipografia.
12. `index`, `create`, `show` com Tailwind, aplicando os tokens.
13. Sistema de comentários.
14. `dashboard/manager.blade.php` com board Kanban + SortableJS + rota `PATCH /tickets/{ticket}/assign`.

### Fase 4 — Segurança e Auditoria
15. `TicketPolicy` completa + `@can` nas views (incluindo drag-and-drop).
16. Instalar `owen-it/laravel-auditing`, publicar config/migration.
17. Aplicar `Auditable` no `Ticket`.
18. Presenter de auditoria + "Histórico de Eventos" na `show`.

---

## 10. Checklist de Requisitos

- [ ] **a. Rota** — rotas de tickets/comentários/dashboard, incluindo `PATCH /tickets/{ticket}/assign`
- [ ] **b. Controller** — `TicketController` (+ comments)
- [ ] **c. View (Blade)** — index/create/show/dashboard com board drag-and-drop
- [ ] **d. Migration + Seeder** — migrations com UUID + `DatabaseSeeder` populado
- [ ] **e. Model + ORM (Relacionamentos)** — hasMany/belongsTo dupla (client/analyst), UUID
- [ ] **f. Autenticação (Breeze)** — instalado e funcional
- [ ] **g. Autorização (Policies)** — `TicketPolicy` completa, inclusive no endpoint de drag-and-drop
- [ ] **h. Padrão CSR** — fronteiras respeitadas + interface/bind
- [ ] **i. Auditoria (Laravel Auditing)** — Trait no Ticket + histórico amigável
- [ ] **j. Explicações didáticas** — todo arquivo entregue com a explicação da Seção 0

---

## 11. Gotchas (avise se bater nisso)

- Confirme que o **Breeze instala liso no Laravel 13**.
- **UUID**: não esquecer `HasUuids` no Model, senão o Laravel tenta autoincrement e quebra a FK.
- Casts de enum no Model são obrigatórios pro type-safety funcionar.
- `analyst_id` nullable: cuidado com null em views e policies (`optional()` / null-safe), inclusive na coluna "Não atribuído" do board.
- Auditoria só dispara em `save()`/`update()` do Eloquent, não em query builder cru.
- Drag-and-drop: a rota de assign **precisa** passar pela mesma Policy do resto do sistema — não criar um atalho "só pro board" que pula a autorização.
