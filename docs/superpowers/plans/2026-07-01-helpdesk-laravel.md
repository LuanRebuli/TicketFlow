# Helpdesk Laravel Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the academic Helpdesk system described in `agent.md`: Laravel 13, Breeze, SQLite, UUID primary keys, CSR architecture, role-based authorization, ticket comments, manager Kanban with drag-and-drop assignment, and ticket auditing.

**Architecture:** The application follows strict CSR: HTTP requests enter Controllers, Controllers authorize and delegate to Services, Services hold business rules and call Repository interfaces, Repositories are the only layer that uses Eloquent queries. Domain rules such as status transitions, self-assignment, reassignment, and closing tickets live in `app/Services/TicketService.php`.

**Tech Stack:** Laravel 13, PHP 8.3+, Laravel Breeze Blade/Tailwind/Alpine, SQLite, SortableJS, `owen-it/laravel-auditing`, PHPUnit feature/unit tests, native PHP Enums, UUID Eloquent models.

---

## Execution Assumptions

- The Laravel application will be scaffolded into the repository root `D:\Projects\TicketFlow`.
- The existing `agent.md` and `docs/` directory must be preserved before running any scaffold command.
- Use SQLite for local development and tests.
- Use PHPUnit tests under `tests/Feature` and `tests/Unit`.
- Use SortableJS through npm/Vite so the manager board is bundled with the Breeze frontend assets.
- Frontend ownership: Claude must implement all Blade/CSS/visual JavaScript work because Claude can invoke the `frontend-design` skill requested by `agent.md`. Codex should prepare backend contracts, route names, tests, and handoff prompts, but must not create or modify `resources/views/**/*.blade.php`, `resources/css/app.css`, or visual interaction code in `resources/js/app.js`.
- If Claude or the `frontend-design` skill is unavailable when a frontend task is reached, stop that frontend task and ask the user to run it with Claude instead of inventing the visual design in Codex.
- Every delivery response during implementation must include the teaching explanation required by Section 0 of `agent.md`: what the file/section does, why it belongs in that layer, the Laravel concept involved, and what breaks if implemented in the wrong layer.

## File Structure

### Framework and Configuration

- Modify: `.env`
- Modify: `.env.example`
- Modify: `composer.json`
- Modify: `package.json`
- Modify: `vite.config.js`
- Modify: `routes/web.php`
- Modify: `app/Providers/AppServiceProvider.php`
- Modify: `config/audit.php`

### Domain Enums

- Create: `app/Enums/UserRole.php`
- Create: `app/Enums/TicketStatus.php`
- Create: `app/Enums/TicketPriority.php`

### Database and Seed Data

- Modify: `database/migrations/0001_01_01_000000_create_users_table.php`
- Create: `database/migrations/2026_07_01_000001_create_tickets_table.php`
- Create: `database/migrations/2026_07_01_000002_create_ticket_comments_table.php`
- Create after package publish: `database/migrations/*_create_audits_table.php`
- Modify: `database/factories/UserFactory.php`
- Create: `database/factories/TicketFactory.php`
- Create: `database/factories/TicketCommentFactory.php`
- Modify: `database/seeders/DatabaseSeeder.php`

### Models

- Modify: `app/Models/User.php`
- Create: `app/Models/Ticket.php`
- Create: `app/Models/TicketComment.php`

### Repositories

- Create: `app/Repositories/Contracts/TicketRepositoryInterface.php`
- Create: `app/Repositories/Contracts/TicketCommentRepositoryInterface.php`
- Create: `app/Repositories/TicketRepository.php`
- Create: `app/Repositories/TicketCommentRepository.php`

### Services and Exceptions

- Create: `app/Services/TicketService.php`
- Create: `app/Services/TicketCommentService.php`
- Create: `app/Exceptions/InvalidStatusTransitionException.php`
- Create: `app/Exceptions/TicketAssignmentException.php`

### HTTP Layer

- Create: `app/Http/Controllers/TicketController.php`
- Create: `app/Http/Controllers/TicketCommentController.php`
- Create: `app/Http/Controllers/ManagerDashboardController.php`
- Create: `app/Http/Requests/StoreTicketRequest.php`
- Create: `app/Http/Requests/UpdateTicketStatusRequest.php`
- Create: `app/Http/Requests/AssignTicketRequest.php`
- Create: `app/Http/Requests/StoreTicketCommentRequest.php`
- Create: `app/Policies/TicketPolicy.php`

### Views and Frontend Assets (Claude-Owned)

- Claude modify: `resources/css/app.css`
- Claude modify: `resources/js/app.js`
- Claude create: `resources/views/components/status-badge.blade.php`
- Claude create: `resources/views/components/priority-badge.blade.php`
- Claude create: `resources/views/components/user-avatar.blade.php`
- Claude create: `resources/views/tickets/index.blade.php`
- Claude create: `resources/views/tickets/create.blade.php`
- Claude create: `resources/views/tickets/show.blade.php`
- Claude create: `resources/views/dashboard/manager.blade.php`

### Auditing

- Create: `app/Support/AuditEventPresenter.php`

### Documentation

- Create: `README.md`

### Tests

- Create: `tests/Unit/TicketServiceTest.php`
- Create: `tests/Feature/TicketAuthorizationTest.php`
- Create: `tests/Feature/TicketCrudTest.php`
- Create: `tests/Feature/TicketCommentTest.php`
- Create: `tests/Feature/ManagerDashboardTest.php`
- Create: `tests/Feature/TicketAuditTest.php`

---

## Task 1: Scaffold Laravel 13, Breeze, SQLite, and Frontend Dependencies

**Files:**
- Preserve: `agent.md`
- Preserve: `docs/superpowers/plans/2026-07-01-helpdesk-laravel.md`
- Create/Modify: Laravel scaffold files in repository root
- Modify: `.env`
- Modify: `.env.example`
- Modify: `package.json`

- [ ] **Step 1: Preserve existing planning files before scaffold**

Run:

```powershell
New-Item -ItemType Directory -Force .setup-backup
Copy-Item agent.md .setup-backup\agent.md -Force
Copy-Item docs .setup-backup\docs -Recurse -Force
```

Expected: `.setup-backup/agent.md` and `.setup-backup/docs` exist.

- [ ] **Step 2: Scaffold Laravel 13 into the current directory**

Run:

```powershell
laravel new . --force
```

Expected: Laravel creates `artisan`, `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `tests/`, `composer.json`, and `package.json`.

If the installer does not support Laravel 13 selection, run:

```powershell
composer create-project laravel/laravel:^13.0 . --prefer-dist
```

Expected: Composer installs Laravel 13 into the current directory.

- [ ] **Step 3: Restore preserved files**

Run:

```powershell
Copy-Item .setup-backup\agent.md agent.md -Force
Copy-Item .setup-backup\docs docs -Recurse -Force
```

Expected: `agent.md` and `docs/superpowers/plans/2026-07-01-helpdesk-laravel.md` are present after scaffold.

- [ ] **Step 4: Install Breeze with Blade**

Run:

```powershell
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
```

Expected: Breeze auth routes, views, Tailwind, Vite, and Alpine assets are installed.

- [ ] **Step 5: Install SortableJS and Laravel Auditing package**

Run:

```powershell
npm install sortablejs
composer require owen-it/laravel-auditing
php artisan vendor:publish --provider="OwenIt\Auditing\AuditingServiceProvider" --tag="config"
php artisan vendor:publish --provider="OwenIt\Auditing\AuditingServiceProvider" --tag="migrations"
```

Expected: `sortablejs` appears in `package.json`, `config/audit.php` exists, and an audits migration exists in `database/migrations`.

- [ ] **Step 6: Configure SQLite**

Set `.env`:

```dotenv
APP_NAME=TicketFlow
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Set `.env.example` with the same database connection values and without secrets:

```dotenv
APP_NAME=TicketFlow
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Create database file:

```powershell
New-Item -ItemType File -Force database\database.sqlite
php artisan key:generate
```

Expected: `database/database.sqlite` exists and `.env` has a generated `APP_KEY`.

- [ ] **Step 7: Run the base install verification**

Run:

```powershell
php artisan test
npm run build
```

Expected: PHPUnit passes for the fresh app and Vite builds successfully.

- [ ] **Step 8: Commit scaffold**

Run:

```bash
git add .
git commit -m "chore: scaffold Laravel helpdesk application"
```

Expected: Commit succeeds with scaffold, Breeze, SQLite config, SortableJS, and auditing package setup.

---

## Task 2: Add UUID Users, Roles, and Native Enums

**Files:**
- Create: `app/Enums/UserRole.php`
- Create: `app/Enums/TicketStatus.php`
- Create: `app/Enums/TicketPriority.php`
- Modify: `database/migrations/0001_01_01_000000_create_users_table.php`
- Modify: `app/Models/User.php`
- Modify: `database/factories/UserFactory.php`
- Create: `tests/Feature/UserUuidAndRoleTest.php`

- [ ] **Step 1: Write failing tests for UUID users and role enum cast**

Create `tests/Feature/UserUuidAndRoleTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserUuidAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_uses_uuid_primary_key_and_role_enum(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Cliente,
        ]);

        $this->assertTrue(Str::isUuid($user->id));
        $this->assertSame('string', $user->getKeyType());
        $this->assertFalse($user->getIncrementing());
        $this->assertSame(UserRole::Cliente, $user->role);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/UserUuidAndRoleTest.php
```

Expected: FAIL because `App\Enums\UserRole` does not exist or users still use integer IDs.

- [ ] **Step 3: Create native PHP enums**

Create `app/Enums/UserRole.php`:

```php
<?php

namespace App\Enums;

enum UserRole: string
{
    case Cliente = 'cliente';
    case Analista = 'analista';
    case Gerente = 'gerente';

    public function label(): string
    {
        return match ($this) {
            self::Cliente => 'Cliente',
            self::Analista => 'Analista',
            self::Gerente => 'Gerente',
        };
    }
}
```

Create `app/Enums/TicketStatus.php`:

```php
<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Aberto = 'Aberto';
    case EmAndamento = 'Em Andamento';
    case Resolvido = 'Resolvido';
    case Fechado = 'Fechado';

    public function label(): string
    {
        return $this->value;
    }
}
```

Create `app/Enums/TicketPriority.php`:

```php
<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Baixa = 'Baixa';
    case Media = 'Média';
    case Alta = 'Alta';

    public function label(): string
    {
        return $this->value;
    }
}
```

- [ ] **Step 4: Modify users migration to UUID and role**

In `database/migrations/0001_01_01_000000_create_users_table.php`, set the users table body to:

```php
Schema::create('users', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->enum('role', ['cliente', 'analista', 'gerente'])->default('cliente');
    $table->rememberToken();
    $table->timestamps();
});
```

Keep the password reset and sessions tables generated by Laravel/Breeze unchanged unless the framework version requires UUID user references. If a generated table references `users.id`, use `uuid('user_id')`.

- [ ] **Step 5: Modify User model for UUIDs, casts, and relationships**

Set `app/Models/User.php` to include:

```php
<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use HasUuids;
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function openedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'client_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'analyst_id');
    }

    public function ticketComments(): HasMany
    {
        return $this->hasMany(TicketComment::class);
    }
}
```

- [ ] **Step 6: Update UserFactory roles**

In `database/factories/UserFactory.php`, import `App\Enums\UserRole` and set:

```php
public function definition(): array
{
    return [
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'email_verified_at' => now(),
        'password' => static::$password ??= Hash::make('password'),
        'remember_token' => Str::random(10),
        'role' => UserRole::Cliente,
    ];
}

public function cliente(): static
{
    return $this->state(fn (array $attributes) => [
        'role' => UserRole::Cliente,
    ]);
}

public function analista(): static
{
    return $this->state(fn (array $attributes) => [
        'role' => UserRole::Analista,
    ]);
}

public function gerente(): static
{
    return $this->state(fn (array $attributes) => [
        'role' => UserRole::Gerente,
    ]);
}
```

- [ ] **Step 7: Run migration test**

Run:

```powershell
php artisan test tests/Feature/UserUuidAndRoleTest.php
```

Expected: PASS.

- [ ] **Step 8: Commit**

Run:

```bash
git add app/Enums app/Models/User.php database/migrations database/factories/UserFactory.php tests/Feature/UserUuidAndRoleTest.php
git commit -m "feat: add UUID users and role enums"
```

---

## Task 3: Add Ticket and TicketComment Models, Migrations, Factories, and Seeder

**Files:**
- Create: `database/migrations/2026_07_01_000001_create_tickets_table.php`
- Create: `database/migrations/2026_07_01_000002_create_ticket_comments_table.php`
- Create: `app/Models/Ticket.php`
- Create: `app/Models/TicketComment.php`
- Create: `database/factories/TicketFactory.php`
- Create: `database/factories/TicketCommentFactory.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Create: `tests/Feature/TicketModelRelationshipsTest.php`

- [ ] **Step 1: Write failing relationship and UUID tests**

Create `tests/Feature/TicketModelRelationshipsTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TicketModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_uses_uuid_enums_and_relationships(): void
    {
        $client = User::factory()->cliente()->create();
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forClient($client)->forAnalyst($analyst)->create([
            'status' => TicketStatus::EmAndamento,
            'priority' => TicketPriority::Alta,
        ]);
        $comment = TicketComment::factory()->forTicket($ticket)->forUser($client)->create();

        $this->assertTrue(Str::isUuid($ticket->id));
        $this->assertTrue(Str::isUuid($comment->id));
        $this->assertSame($client->id, $ticket->client->id);
        $this->assertSame($analyst->id, $ticket->analyst->id);
        $this->assertSame($ticket->id, $comment->ticket->id);
        $this->assertSame(TicketStatus::EmAndamento, $ticket->status);
        $this->assertSame(TicketPriority::Alta, $ticket->priority);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/TicketModelRelationshipsTest.php
```

Expected: FAIL because `Ticket` and `TicketComment` do not exist.

- [ ] **Step 3: Create tickets migration**

Create `database/migrations/2026_07_01_000001_create_tickets_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['Aberto', 'Em Andamento', 'Resolvido', 'Fechado'])->default('Aberto');
            $table->enum('priority', ['Baixa', 'Média', 'Alta'])->default('Média');
            $table->uuid('client_id');
            $table->uuid('analyst_id')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('analyst_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
```

- [ ] **Step 4: Create ticket comments migration**

Create `database/migrations/2026_07_01_000002_create_ticket_comments_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_comments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('ticket_id');
            $table->uuid('user_id');
            $table->text('comment');
            $table->timestamps();

            $table->foreign('ticket_id')->references('id')->on('tickets')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_comments');
    }
};
```

- [ ] **Step 5: Create Ticket model**

Create `app/Models/Ticket.php`:

```php
<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'client_id',
        'analyst_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function analyst(): BelongsTo
    {
        return $this->belongsTo(User::class, 'analyst_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class);
    }
}
```

- [ ] **Step 6: Create TicketComment model**

Create `app/Models/TicketComment.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketComment extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'comment',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

- [ ] **Step 7: Create factories**

Create `database/factories/TicketFactory.php`:

```php
<?php

namespace Database\Factories;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => TicketStatus::Aberto,
            'priority' => TicketPriority::Media,
            'client_id' => User::factory()->cliente(),
            'analyst_id' => null,
        ];
    }

    public function forClient(User $client): static
    {
        return $this->state(fn () => ['client_id' => $client->id]);
    }

    public function forAnalyst(?User $analyst): static
    {
        return $this->state(fn () => ['analyst_id' => $analyst?->id]);
    }

    public function status(TicketStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }

    public function priority(TicketPriority $priority): static
    {
        return $this->state(fn () => ['priority' => $priority]);
    }
}
```

Create `database/factories/TicketCommentFactory.php`:

```php
<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketCommentFactory extends Factory
{
    protected $model = TicketComment::class;

    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'user_id' => User::factory(),
            'comment' => fake()->paragraph(),
        ];
    }

    public function forTicket(Ticket $ticket): static
    {
        return $this->state(fn () => ['ticket_id' => $ticket->id]);
    }

    public function forUser(User $user): static
    {
        return $this->state(fn () => ['user_id' => $user->id]);
    }
}
```

- [ ] **Step 8: Create academic seed data**

Replace `database/seeders/DatabaseSeeder.php` with:

```php
<?php

namespace Database\Seeders;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::factory()->cliente()->create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@ticketflow.test',
        ]);

        $analyst = User::factory()->analista()->create([
            'name' => 'Analista Demo',
            'email' => 'analista@ticketflow.test',
        ]);

        $secondAnalyst = User::factory()->analista()->create([
            'name' => 'Analista Backup',
            'email' => 'backup@ticketflow.test',
        ]);

        $manager = User::factory()->gerente()->create([
            'name' => 'Gerente Demo',
            'email' => 'gerente@ticketflow.test',
        ]);

        $tickets = collect([
            Ticket::factory()->forClient($client)->forAnalyst(null)->create([
                'title' => 'Computador não liga',
                'description' => 'A estação de trabalho não inicia após queda de energia.',
                'status' => TicketStatus::Aberto,
                'priority' => TicketPriority::Alta,
            ]),
            Ticket::factory()->forClient($client)->forAnalyst($analyst)->create([
                'title' => 'Solicitar acesso ao ERP',
                'description' => 'Novo colaborador precisa de acesso ao módulo financeiro.',
                'status' => TicketStatus::EmAndamento,
                'priority' => TicketPriority::Media,
            ]),
            Ticket::factory()->forClient($client)->forAnalyst($analyst)->create([
                'title' => 'Impressora sem toner',
                'description' => 'Impressora do setor administrativo exibe alerta de toner.',
                'status' => TicketStatus::Resolvido,
                'priority' => TicketPriority::Baixa,
            ]),
            Ticket::factory()->forClient($client)->forAnalyst($secondAnalyst)->create([
                'title' => 'VPN desconectando',
                'description' => 'Conexão VPN cai após poucos minutos de uso remoto.',
                'status' => TicketStatus::EmAndamento,
                'priority' => TicketPriority::Alta,
            ]),
            Ticket::factory()->forClient($client)->forAnalyst($secondAnalyst)->create([
                'title' => 'Atualização de cadastro',
                'description' => 'Alterar telefone de contato no sistema interno.',
                'status' => TicketStatus::Fechado,
                'priority' => TicketPriority::Baixa,
            ]),
        ]);

        $tickets->each(function (Ticket $ticket) use ($client, $manager): void {
            TicketComment::factory()->forTicket($ticket)->forUser($client)->create([
                'comment' => 'Chamado registrado com os detalhes iniciais.',
            ]);

            TicketComment::factory()->forTicket($ticket)->forUser($manager)->create([
                'comment' => 'Acompanhamento registrado para fins de auditoria acadêmica.',
            ]);
        });
    }
}
```

- [ ] **Step 9: Run relationship tests and seed verification**

Run:

```powershell
php artisan test tests/Feature/TicketModelRelationshipsTest.php
php artisan migrate:fresh --seed
```

Expected: Test PASS, migrations run, and seeder creates demo users/tickets/comments.

- [ ] **Step 10: Commit**

Run:

```bash
git add app/Models database/migrations database/factories database/seeders tests/Feature/TicketModelRelationshipsTest.php
git commit -m "feat: add ticket data model and seed data"
```

---

## Task 4: Add Repository Interfaces, Repositories, and IoC Bindings

**Files:**
- Create: `app/Repositories/Contracts/TicketRepositoryInterface.php`
- Create: `app/Repositories/Contracts/TicketCommentRepositoryInterface.php`
- Create: `app/Repositories/TicketRepository.php`
- Create: `app/Repositories/TicketCommentRepository.php`
- Modify: `app/Providers/AppServiceProvider.php`
- Create: `tests/Feature/TicketRepositoryTest.php`

- [ ] **Step 1: Write failing repository tests**

Create `tests/Feature/TicketRepositoryTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_repository_filters_tickets_by_user_role(): void
    {
        $client = User::factory()->cliente()->create();
        $otherClient = User::factory()->cliente()->create();
        $analyst = User::factory()->analista()->create();
        $manager = User::factory()->gerente()->create();

        $clientTicket = Ticket::factory()->forClient($client)->create();
        $otherTicket = Ticket::factory()->forClient($otherClient)->create();
        $assignedTicket = Ticket::factory()->forClient($otherClient)->forAnalyst($analyst)->create();
        $unassignedTicket = Ticket::factory()->forClient($otherClient)->forAnalyst(null)->create();

        $repository = app(TicketRepositoryInterface::class);

        $this->assertTrue($repository->getTicketsByRole($client)->pluck('id')->contains($clientTicket->id));
        $this->assertFalse($repository->getTicketsByRole($client)->pluck('id')->contains($otherTicket->id));

        $analystIds = $repository->getTicketsByRole($analyst)->pluck('id');
        $this->assertTrue($analystIds->contains($assignedTicket->id));
        $this->assertTrue($analystIds->contains($unassignedTicket->id));
        $this->assertFalse($analystIds->contains($otherTicket->id));

        $this->assertCount(4, $repository->getTicketsByRole($manager));
        $this->assertSame(UserRole::Gerente, $manager->role);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/TicketRepositoryTest.php
```

Expected: FAIL because repository contracts do not exist.

- [ ] **Step 3: Create ticket repository contract**

Create `app/Repositories/Contracts/TicketRepositoryInterface.php`:

```php
<?php

namespace App\Repositories\Contracts;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface TicketRepositoryInterface
{
    public function create(array $data): Ticket;

    public function find(string $id): ?Ticket;

    public function update(Ticket $ticket, array $data): Ticket;

    public function delete(Ticket $ticket): bool;

    public function getTicketsByRole(User $user): Collection;

    public function assignAnalyst(Ticket $ticket, ?User $analyst): Ticket;

    public function getManagerBoardTickets(): Collection;
}
```

- [ ] **Step 4: Create comment repository contract**

Create `app/Repositories/Contracts/TicketCommentRepositoryInterface.php`:

```php
<?php

namespace App\Repositories\Contracts;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;

interface TicketCommentRepositoryInterface
{
    public function create(Ticket $ticket, User $user, string $comment): TicketComment;
}
```

- [ ] **Step 5: Create TicketRepository implementation**

Create `app/Repositories/TicketRepository.php`:

```php
<?php

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TicketRepository implements TicketRepositoryInterface
{
    public function create(array $data): Ticket
    {
        return Ticket::query()->create($data);
    }

    public function find(string $id): ?Ticket
    {
        return Ticket::query()
            ->with(['client', 'analyst', 'comments.user'])
            ->find($id);
    }

    public function update(Ticket $ticket, array $data): Ticket
    {
        $ticket->update($data);

        return $ticket->refresh();
    }

    public function delete(Ticket $ticket): bool
    {
        return (bool) $ticket->delete();
    }

    public function getTicketsByRole(User $user): Collection
    {
        return Ticket::query()
            ->with(['client', 'analyst'])
            ->when($user->role === UserRole::Cliente, fn ($query) => $query->where('client_id', $user->id))
            ->when($user->role === UserRole::Analista, function ($query) use ($user) {
                $query->where(function ($nested) use ($user) {
                    $nested->where('analyst_id', $user->id)
                        ->orWhereNull('analyst_id');
                });
            })
            ->latest()
            ->get();
    }

    public function assignAnalyst(Ticket $ticket, ?User $analyst): Ticket
    {
        $ticket->update([
            'analyst_id' => $analyst?->id,
        ]);

        return $ticket->refresh();
    }

    public function getManagerBoardTickets(): Collection
    {
        return Ticket::query()
            ->with(['client', 'analyst'])
            ->latest()
            ->get();
    }
}
```

- [ ] **Step 6: Create TicketCommentRepository implementation**

Create `app/Repositories/TicketCommentRepository.php`:

```php
<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use App\Repositories\Contracts\TicketCommentRepositoryInterface;

class TicketCommentRepository implements TicketCommentRepositoryInterface
{
    public function create(Ticket $ticket, User $user, string $comment): TicketComment
    {
        return TicketComment::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'comment' => $comment,
        ]);
    }
}
```

- [ ] **Step 7: Bind interfaces in AppServiceProvider**

In `app/Providers/AppServiceProvider.php`, import the contracts and implementations, then update `register()`:

```php
use App\Repositories\Contracts\TicketCommentRepositoryInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Repositories\TicketCommentRepository;
use App\Repositories\TicketRepository;

public function register(): void
{
    $this->app->bind(TicketRepositoryInterface::class, TicketRepository::class);
    $this->app->bind(TicketCommentRepositoryInterface::class, TicketCommentRepository::class);
}
```

- [ ] **Step 8: Run repository test**

Run:

```powershell
php artisan test tests/Feature/TicketRepositoryTest.php
```

Expected: PASS.

- [ ] **Step 9: Commit**

Run:

```bash
git add app/Repositories app/Providers/AppServiceProvider.php tests/Feature/TicketRepositoryTest.php
git commit -m "feat: add ticket repositories"
```

---

## Task 5: Add Ticket Services and Domain Exceptions

**Files:**
- Create: `app/Exceptions/InvalidStatusTransitionException.php`
- Create: `app/Exceptions/TicketAssignmentException.php`
- Create: `app/Services/TicketService.php`
- Create: `app/Services/TicketCommentService.php`
- Create: `tests/Unit/TicketServiceTest.php`

- [ ] **Step 1: Write failing service tests for transitions and assignment**

Create `tests/Unit/TicketServiceTest.php`:

```php
<?php

namespace Tests\Unit;

use App\Enums\TicketStatus;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\TicketAssignmentException;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_analyst_can_self_assign_unassigned_open_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst(null)->create();

        $updated = app(TicketService::class)->selfAssign($ticket, $analyst);

        $this->assertSame($analyst->id, $updated->analyst_id);
        $this->assertSame(TicketStatus::EmAndamento, $updated->status);
    }

    public function test_analyst_cannot_self_assign_ticket_that_already_has_analyst(): void
    {
        $assigned = User::factory()->analista()->create();
        $other = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($assigned)->create();

        $this->expectException(TicketAssignmentException::class);

        app(TicketService::class)->selfAssign($ticket, $other);
    }

    public function test_closed_ticket_is_terminal(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->status(TicketStatus::Fechado)->create();

        $this->expectException(InvalidStatusTransitionException::class);

        app(TicketService::class)->changeStatus($ticket, TicketStatus::Aberto, $manager);
    }

    public function test_assigned_analyst_can_resolve_in_progress_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()
            ->forAnalyst($analyst)
            ->status(TicketStatus::EmAndamento)
            ->create();

        $updated = app(TicketService::class)->changeStatus($ticket, TicketStatus::Resolvido, $analyst);

        $this->assertSame(TicketStatus::Resolvido, $updated->status);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Unit/TicketServiceTest.php
```

Expected: FAIL because services and exceptions do not exist.

- [ ] **Step 3: Create domain exceptions**

Create `app/Exceptions/InvalidStatusTransitionException.php`:

```php
<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidStatusTransitionException extends RuntimeException
{
    public static function forTransition(string $from, string $to): self
    {
        return new self("Transição de status inválida: {$from} para {$to}.");
    }
}
```

Create `app/Exceptions/TicketAssignmentException.php`:

```php
<?php

namespace App\Exceptions;

use RuntimeException;

class TicketAssignmentException extends RuntimeException
{
    public static function alreadyAssigned(): self
    {
        return new self('Este chamado já possui analista atribuído.');
    }

    public static function analystRoleRequired(): self
    {
        return new self('Somente usuários analistas podem receber chamados como analista.');
    }
}
```

- [ ] **Step 4: Create TicketService**

Create `app/Services/TicketService.php`:

```php
<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\TicketAssignmentException;
use App\Models\Ticket;
use App\Models\User;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TicketService
{
    public function __construct(
        private readonly TicketRepositoryInterface $tickets,
    ) {
    }

    public function listForUser(User $user): Collection
    {
        return $this->tickets->getTicketsByRole($user);
    }

    public function openTicket(User $client, array $data): Ticket
    {
        return $this->tickets->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => TicketStatus::Aberto,
            'client_id' => $client->id,
            'analyst_id' => null,
        ]);
    }

    public function selfAssign(Ticket $ticket, User $analyst): Ticket
    {
        if ($analyst->role !== UserRole::Analista) {
            throw TicketAssignmentException::analystRoleRequired();
        }

        if ($ticket->analyst_id !== null) {
            throw TicketAssignmentException::alreadyAssigned();
        }

        $ticket = $this->tickets->assignAnalyst($ticket, $analyst);

        return $this->changeStatus($ticket, TicketStatus::EmAndamento, $analyst);
    }

    public function assignAnalyst(Ticket $ticket, ?User $analyst): Ticket
    {
        if ($analyst !== null && $analyst->role !== UserRole::Analista) {
            throw TicketAssignmentException::analystRoleRequired();
        }

        return $this->tickets->assignAnalyst($ticket, $analyst);
    }

    public function changeStatus(Ticket $ticket, TicketStatus $to, User $actor): Ticket
    {
        $from = $ticket->status;

        if (! $this->canTransition($ticket, $from, $to, $actor)) {
            throw InvalidStatusTransitionException::forTransition($from->value, $to->value);
        }

        return $this->tickets->update($ticket, [
            'status' => $to,
        ]);
    }

    public function delete(Ticket $ticket): bool
    {
        return $this->tickets->delete($ticket);
    }

    public function managerBoardTickets(): Collection
    {
        return $this->tickets->getManagerBoardTickets();
    }

    private function canTransition(Ticket $ticket, TicketStatus $from, TicketStatus $to, User $actor): bool
    {
        if ($from === TicketStatus::Fechado) {
            return false;
        }

        if ($from === $to) {
            return true;
        }

        if ($actor->role === UserRole::Gerente) {
            return in_array($to, [TicketStatus::Fechado], true);
        }

        if ($actor->role === UserRole::Cliente && $ticket->client_id === $actor->id) {
            return in_array($to, [TicketStatus::Fechado], true)
                && in_array($from, [TicketStatus::Aberto, TicketStatus::EmAndamento, TicketStatus::Resolvido], true);
        }

        if ($actor->role === UserRole::Analista && $ticket->analyst_id === $actor->id) {
            return ($from === TicketStatus::Aberto && $to === TicketStatus::EmAndamento)
                || ($from === TicketStatus::EmAndamento && $to === TicketStatus::Resolvido);
        }

        return false;
    }
}
```

- [ ] **Step 5: Create TicketCommentService**

Create `app/Services/TicketCommentService.php`:

```php
<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use App\Repositories\Contracts\TicketCommentRepositoryInterface;

class TicketCommentService
{
    public function __construct(
        private readonly TicketCommentRepositoryInterface $comments,
    ) {
    }

    public function addComment(Ticket $ticket, User $user, string $comment): TicketComment
    {
        return $this->comments->create($ticket, $user, $comment);
    }
}
```

- [ ] **Step 6: Run service tests**

Run:

```powershell
php artisan test tests/Unit/TicketServiceTest.php
```

Expected: PASS.

- [ ] **Step 7: Commit**

Run:

```bash
git add app/Exceptions app/Services tests/Unit/TicketServiceTest.php
git commit -m "feat: add ticket services and domain rules"
```

---

## Task 6: Add TicketPolicy and Authorization Tests

**Files:**
- Create: `app/Policies/TicketPolicy.php`
- Create: `tests/Feature/TicketAuthorizationTest.php`

- [ ] **Step 1: Write failing policy tests**

Create `tests/Feature/TicketAuthorizationTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_view_only_own_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $otherClient = User::factory()->cliente()->create();
        $ownTicket = Ticket::factory()->forClient($client)->create();
        $otherTicket = Ticket::factory()->forClient($otherClient)->create();

        $this->assertTrue($client->can('view', $ownTicket));
        $this->assertFalse($client->can('view', $otherTicket));
    }

    public function test_manager_can_delete_and_assign_any_ticket(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->create();

        $this->assertTrue($manager->can('delete', $ticket));
        $this->assertTrue($manager->can('assignAnalyst', $ticket));
    }

    public function test_analyst_can_self_assign_only_unassigned_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $assigned = User::factory()->analista()->create();
        $unassignedTicket = Ticket::factory()->forAnalyst(null)->create();
        $assignedTicket = Ticket::factory()->forAnalyst($assigned)->create();

        $this->assertTrue($analyst->can('assignAnalyst', $unassignedTicket));
        $this->assertFalse($analyst->can('assignAnalyst', $assignedTicket));
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/TicketAuthorizationTest.php
```

Expected: FAIL because `TicketPolicy` does not exist.

- [ ] **Step 3: Create TicketPolicy**

Create `app/Policies/TicketPolicy.php`:

```php
<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function view(User $user, Ticket $ticket): bool
    {
        return match ($user->role) {
            UserRole::Cliente => $ticket->client_id === $user->id,
            UserRole::Analista => $ticket->analyst_id === $user->id || $ticket->analyst_id === null,
            UserRole::Gerente => true,
        };
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::Cliente, UserRole::Gerente], true);
    }

    public function changeStatus(User $user, Ticket $ticket): bool
    {
        return $user->role === UserRole::Analista && $ticket->analyst_id === $user->id;
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return ($user->role === UserRole::Cliente && $ticket->client_id === $user->id)
            || $user->role === UserRole::Gerente;
    }

    public function assignAnalyst(User $user, Ticket $ticket): bool
    {
        if ($user->role === UserRole::Gerente) {
            return true;
        }

        return $user->role === UserRole::Analista && $ticket->analyst_id === null;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->role === UserRole::Gerente;
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return match ($user->role) {
            UserRole::Cliente => $ticket->client_id === $user->id,
            UserRole::Analista => $ticket->analyst_id === $user->id,
            UserRole::Gerente => true,
        };
    }
}
```

- [ ] **Step 4: Run policy tests**

Run:

```powershell
php artisan test tests/Feature/TicketAuthorizationTest.php
```

Expected: PASS. Laravel discovers `TicketPolicy` by the `Ticket` to `TicketPolicy` naming convention.

- [ ] **Step 5: Commit**

Run:

```bash
git add app/Policies tests/Feature/TicketAuthorizationTest.php
git commit -m "feat: add ticket authorization policy"
```

---

## Task 7: Add Ticket Controllers, FormRequests, Routes, and CRUD Feature Tests

**Files:**
- Create: `app/Http/Controllers/TicketController.php`
- Create: `app/Http/Requests/StoreTicketRequest.php`
- Create: `app/Http/Requests/UpdateTicketStatusRequest.php`
- Create: `app/Http/Requests/AssignTicketRequest.php`
- Modify: `routes/web.php`
- Create: `tests/Feature/TicketCrudTest.php`

- [ ] **Step 1: Write failing ticket HTTP tests**

Create `tests/Feature/TicketCrudTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_ticket(): void
    {
        $client = User::factory()->cliente()->create();

        $response = $this->actingAs($client)->post(route('tickets.store'), [
            'title' => 'Notebook superaquecendo',
            'description' => 'O notebook desliga sozinho após alguns minutos.',
            'priority' => TicketPriority::Alta->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'title' => 'Notebook superaquecendo',
            'client_id' => $client->id,
            'status' => TicketStatus::Aberto->value,
        ]);
    }

    public function test_manager_can_assign_ticket_to_analyst(): void
    {
        $manager = User::factory()->gerente()->create();
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst(null)->create();

        $response = $this->actingAs($manager)->patch(route('tickets.assign', $ticket), [
            'analyst_id' => $analyst->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'analyst_id' => $analyst->id,
        ]);
    }

    public function test_client_cannot_delete_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $ticket = Ticket::factory()->forClient($client)->create();

        $this->actingAs($client)
            ->delete(route('tickets.destroy', $ticket))
            ->assertForbidden();
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/TicketCrudTest.php
```

Expected: FAIL because routes and controllers do not exist.

- [ ] **Step 3: Create FormRequests**

Create `app/Http/Requests/StoreTicketRequest.php`:

```php
<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Ticket::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
        ];
    }
}
```

Create `app/Http/Requests/UpdateTicketStatusRequest.php`:

```php
<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('changeStatus', $this->route('ticket'))
            || $this->user()->can('close', $this->route('ticket'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(TicketStatus::class)],
        ];
    }
}
```

Create `app/Http/Requests/AssignTicketRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('assignAnalyst', $this->route('ticket'));
    }

    public function rules(): array
    {
        return [
            'analyst_id' => ['nullable', Rule::exists('users', 'id')],
        ];
    }
}
```

- [ ] **Step 4: Create TicketController**

Create `app/Http/Controllers/TicketController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Http\Requests\AssignTicketRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketService $tickets,
    ) {
    }

    public function index(Request $request): View
    {
        return view('tickets.index', [
            'tickets' => $this->tickets->listForUser($request->user()),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        return view('tickets.create');
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = $this->tickets->openTicket($request->user(), $request->validated());

        return redirect()->route('tickets.show', $ticket)->with('status', 'Chamado criado com sucesso.');
    }

    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load(['client', 'analyst', 'comments.user']);

        return view('tickets.show', [
            'ticket' => $ticket,
        ]);
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->tickets->changeStatus($ticket, TicketStatus::from($request->validated('status')), $request->user());

        return back()->with('status', 'Status atualizado com sucesso.');
    }

    public function assign(AssignTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $analyst = $request->validated('analyst_id')
            ? User::query()->findOrFail($request->validated('analyst_id'))
            : null;

        $this->tickets->assignAnalyst($ticket, $analyst);

        return back()->with('status', 'Analista atualizado com sucesso.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $this->tickets->delete($ticket);

        return redirect()->route('tickets.index')->with('status', 'Chamado excluído com sucesso.');
    }
}
```

Note for implementation review: the `assign()` method uses `User::query()->findOrFail()` in the controller. This is a thin route-payload lookup, but it is still Eloquent access outside the Repository. To satisfy the strictest reading of `agent.md`, prefer adding `UserRepositoryInterface::findAnalyst()` before implementation or move this lookup into `TicketRepository::findAssignableAnalyst()`. The cleaner CSR-compatible choice is to add `UserRepositoryInterface` and inject it into `TicketService`.

- [ ] **Step 5: Add CSR-compatible user repository lookup before implementing assign**

Create `app/Repositories/Contracts/UserRepositoryInterface.php`:

```php
<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function find(string $id): ?User;
}
```

Create `app/Repositories/UserRepository.php`:

```php
<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function find(string $id): ?User
    {
        return User::query()->find($id);
    }
}
```

Update `AppServiceProvider::register()`:

```php
$this->app->bind(\App\Repositories\Contracts\UserRepositoryInterface::class, \App\Repositories\UserRepository::class);
```

Update `TicketService::__construct()`:

```php
public function __construct(
    private readonly TicketRepositoryInterface $tickets,
    private readonly \App\Repositories\Contracts\UserRepositoryInterface $users,
) {
}
```

Add to `TicketService`:

```php
public function assignAnalystById(Ticket $ticket, ?string $analystId): Ticket
{
    $analyst = $analystId === null ? null : $this->users->find($analystId);

    if ($analystId !== null && $analyst === null) {
        throw TicketAssignmentException::analystRoleRequired();
    }

    return $this->assignAnalyst($ticket, $analyst);
}
```

Then implement `TicketController::assign()` without Eloquent:

```php
public function assign(AssignTicketRequest $request, Ticket $ticket): RedirectResponse
{
    $this->tickets->assignAnalystById($ticket, $request->validated('analyst_id'));

    return back()->with('status', 'Analista atualizado com sucesso.');
}
```

- [ ] **Step 6: Add routes**

Modify `routes/web.php` inside the `auth` middleware group:

```php
use App\Http\Controllers\TicketController;

Route::middleware(['auth'])->group(function () {
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.status');
    Route::patch('/tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
});
```

- [ ] **Step 7: Run CRUD tests**

Run:

```powershell
php artisan test tests/Feature/TicketCrudTest.php
```

Expected: PASS.

- [ ] **Step 8: Commit**

Run:

```bash
git add app/Http app/Repositories app/Services app/Providers/AppServiceProvider.php routes/web.php tests/Feature/TicketCrudTest.php
git commit -m "feat: add ticket HTTP workflow"
```

---

## Task 8: Add Ticket Comments Workflow

**Files:**
- Create: `app/Http/Controllers/TicketCommentController.php`
- Create: `app/Http/Requests/StoreTicketCommentRequest.php`
- Modify: `routes/web.php`
- Create: `tests/Feature/TicketCommentTest.php`

- [ ] **Step 1: Write failing comment tests**

Create `tests/Feature/TicketCommentTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_comment_on_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $ticket = Ticket::factory()->forClient($client)->create();

        $response = $this->actingAs($client)->post(route('tickets.comments.store', $ticket), [
            'comment' => 'Esse problema ainda está acontecendo.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $client->id,
            'comment' => 'Esse problema ainda está acontecendo.',
        ]);
    }

    public function test_unrelated_client_cannot_comment(): void
    {
        $client = User::factory()->cliente()->create();
        $otherClient = User::factory()->cliente()->create();
        $ticket = Ticket::factory()->forClient($client)->create();

        $this->actingAs($otherClient)
            ->post(route('tickets.comments.store', $ticket), [
                'comment' => 'Tentativa indevida.',
            ])
            ->assertForbidden();
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/TicketCommentTest.php
```

Expected: FAIL because comment route/controller/request do not exist.

- [ ] **Step 3: Create StoreTicketCommentRequest**

Create `app/Http/Requests/StoreTicketCommentRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('comment', $this->route('ticket'));
    }

    public function rules(): array
    {
        return [
            'comment' => ['required', 'string', 'min:3', 'max:5000'],
        ];
    }
}
```

- [ ] **Step 4: Create TicketCommentController**

Create `app/Http/Controllers/TicketCommentController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketCommentRequest;
use App\Models\Ticket;
use App\Services\TicketCommentService;
use Illuminate\Http\RedirectResponse;

class TicketCommentController extends Controller
{
    public function __construct(
        private readonly TicketCommentService $comments,
    ) {
    }

    public function store(StoreTicketCommentRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->comments->addComment($ticket, $request->user(), $request->validated('comment'));

        return back()->with('status', 'Comentário adicionado com sucesso.');
    }
}
```

- [ ] **Step 5: Add comments route**

Modify `routes/web.php`:

```php
use App\Http\Controllers\TicketCommentController;

Route::post('/tickets/{ticket}/comments', [TicketCommentController::class, 'store'])
    ->middleware('auth')
    ->name('tickets.comments.store');
```

- [ ] **Step 6: Run comment tests**

Run:

```powershell
php artisan test tests/Feature/TicketCommentTest.php
```

Expected: PASS.

- [ ] **Step 7: Commit**

Run:

```bash
git add app/Http/Controllers/TicketCommentController.php app/Http/Requests/StoreTicketCommentRequest.php routes/web.php tests/Feature/TicketCommentTest.php
git commit -m "feat: add ticket comments"
```

---

## Task 9: Claude Frontend Handoff for Design Brief, Components, and Ticket Views

**Files:**
- Claude create: `docs/superpowers/specs/helpdesk-design-brief.md`
- Claude modify: `resources/css/app.css`
- Claude create: `resources/views/components/status-badge.blade.php`
- Claude create: `resources/views/components/priority-badge.blade.php`
- Claude create: `resources/views/components/user-avatar.blade.php`
- Claude create: `resources/views/tickets/index.blade.php`
- Claude create: `resources/views/tickets/create.blade.php`
- Claude create: `resources/views/tickets/show.blade.php`
- Modify: `tests/Feature/TicketCrudTest.php`

- [ ] **Step 1: Add feature assertions for rendered pages**

Append to `tests/Feature/TicketCrudTest.php`:

```php
public function test_ticket_index_renders_role_filtered_ticket_table(): void
{
    $client = User::factory()->cliente()->create();
    $ticket = Ticket::factory()->forClient($client)->create([
        'title' => 'Tela azul ao iniciar',
    ]);

    $this->actingAs($client)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Tela azul ao iniciar')
        ->assertSee($ticket->status->value)
        ->assertSee($ticket->priority->value);
}

public function test_ticket_show_renders_comments_and_actions(): void
{
    $client = User::factory()->cliente()->create();
    $ticket = Ticket::factory()->forClient($client)->create([
        'title' => 'Wi-Fi instável',
    ]);

    $this->actingAs($client)
        ->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Wi-Fi instável')
        ->assertSee('Histórico de Eventos')
        ->assertSee('Adicionar comentário');
}
```

- [ ] **Step 2: Run test to verify it fails before Claude implements views**

Run:

```powershell
php artisan test tests/Feature/TicketCrudTest.php
```

Expected: FAIL because views do not exist.

- [ ] **Step 3: Hand frontend implementation to Claude**

Run this task in Claude, not in Codex. Claude must use the `frontend-design` skill before editing any frontend file:

```text
Use the frontend-design skill, then implement the Laravel Breeze Blade + Tailwind frontend for TicketFlow.

Read:
- agent.md
- docs/superpowers/plans/2026-07-01-helpdesk-laravel.md
- routes/web.php
- app/Enums/TicketStatus.php
- app/Enums/TicketPriority.php
- app/Policies/TicketPolicy.php
- app/Http/Controllers/TicketController.php
- app/Http/Controllers/TicketCommentController.php

Frontend files you own:
- docs/superpowers/specs/helpdesk-design-brief.md
- resources/css/app.css
- resources/views/components/status-badge.blade.php
- resources/views/components/priority-badge.blade.php
- resources/views/components/user-avatar.blade.php
- resources/views/tickets/index.blade.php
- resources/views/tickets/create.blade.php
- resources/views/tickets/show.blade.php

Requirements:
- Start by invoking frontend-design.
- Save the design brief to docs/superpowers/specs/helpdesk-design-brief.md.
- Use a sober operational helpdesk UI, not a marketing page.
- Define exact palette/tokens in the brief and apply them in resources/css/app.css.
- Use consistent status and priority visuals across index/show/manager board.
- Implement reusable status badge, priority badge, and user avatar components.
- Implement ticket index, create, and show views.
- Use @can for conditional actions.
- Include comments form and the "Histórico de Eventos" section on show.
- Do not add business rules to Blade. Blade may render actions, but Controllers/Policies/Services enforce behavior.
- Do not modify Controllers, Services, Repositories, Models, migrations, or routes unless you stop and ask Codex first.

After implementation, run:
- php artisan test tests/Feature/TicketCrudTest.php
- npm run build
```

Expected: Claude creates the design brief and frontend files, then both commands pass.

- [ ] **Step 4: Codex reviews Claude frontend output for integration boundaries**

Check:

```powershell
rg -n "Ticket::|User::|DB::|Schema::|->update\\(|->delete\\(|->create\\(" resources/views resources/css resources/js
rg -n "@can|Histórico de Eventos|Adicionar comentário|tickets.comments.store" resources/views/tickets
```

Expected: no Eloquent/database calls in Blade/CSS/JS; `@can`, comments route, and audit history text appear in the ticket views.

- [ ] **Step 5: Run view tests and frontend build**

Run:

```powershell
php artisan test tests/Feature/TicketCrudTest.php
npm run build
```

Expected: Tests PASS and Vite build succeeds.

- [ ] **Step 6: Commit**

Run:

```bash
git add docs/superpowers/specs/helpdesk-design-brief.md resources tests/Feature/TicketCrudTest.php
git commit -m "feat: add ticket views and design components"
```

---

## Task 10: Add Manager Dashboard with Kanban Drag-and-Drop

**Files:**
- Create: `app/Http/Controllers/ManagerDashboardController.php`
- Modify: `routes/web.php`
- Claude modify: `resources/js/app.js`
- Claude create: `resources/views/dashboard/manager.blade.php`
- Create: `tests/Feature/ManagerDashboardTest.php`

- [ ] **Step 1: Write failing manager dashboard tests**

Create `tests/Feature/ManagerDashboardTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_view_dashboard_board(): void
    {
        $manager = User::factory()->gerente()->create();
        $analyst = User::factory()->analista()->create(['name' => 'Analista N1']);
        Ticket::factory()->forAnalyst($analyst)->create(['title' => 'Trocar monitor']);

        $this->actingAs($manager)
            ->get(route('dashboard.manager'))
            ->assertOk()
            ->assertSee('Analista N1')
            ->assertSee('Trocar monitor')
            ->assertSee('Não atribuído');
    }

    public function test_non_manager_cannot_view_dashboard_board(): void
    {
        $analyst = User::factory()->analista()->create();

        $this->actingAs($analyst)
            ->get(route('dashboard.manager'))
            ->assertForbidden();
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/ManagerDashboardTest.php
```

Expected: FAIL because dashboard route/controller/view do not exist.

- [ ] **Step 3: Create ManagerDashboardController**

Create `app/Http/Controllers/ManagerDashboardController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function __construct(
        private readonly TicketService $tickets,
    ) {
    }

    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->role === UserRole::Gerente, 403);

        $tickets = $this->tickets->managerBoardTickets();
        $analysts = User::query()
            ->where('role', UserRole::Analista->value)
            ->orderBy('name')
            ->get();

        return view('dashboard.manager', [
            'tickets' => $tickets,
            'analysts' => $analysts,
            'statusCounts' => TicketStatus::cases(),
            'priorityCounts' => TicketPriority::cases(),
        ]);
    }
}
```

CSR note for implementation: this controller currently queries `User` directly for analysts. To preserve strict CSR, add `UserRepositoryInterface::analysts()` and `UserService::analysts()` before coding the final version. The final controller should call a service method, not Eloquent.

- [ ] **Step 4: Add CSR-compatible analyst list**

Update `UserRepositoryInterface`:

```php
use Illuminate\Database\Eloquent\Collection;

public function analysts(): Collection;
```

Update `UserRepository`:

```php
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Collection;

public function analysts(): Collection
{
    return User::query()
        ->where('role', UserRole::Analista->value)
        ->orderBy('name')
        ->get();
}
```

Create `app/Services/UserService.php`:

```php
<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {
    }

    public function analysts(): Collection
    {
        return $this->users->analysts();
    }
}
```

Use this final `ManagerDashboardController`:

```php
<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Services\TicketService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function __construct(
        private readonly TicketService $tickets,
        private readonly UserService $users,
    ) {
    }

    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->role === UserRole::Gerente, 403);

        return view('dashboard.manager', [
            'tickets' => $this->tickets->managerBoardTickets(),
            'analysts' => $this->users->analysts(),
            'statusCases' => TicketStatus::cases(),
            'priorityCases' => TicketPriority::cases(),
        ]);
    }
}
```

- [ ] **Step 5: Add manager route**

Modify `routes/web.php`:

```php
use App\Http\Controllers\ManagerDashboardController;

Route::get('/dashboard/manager', ManagerDashboardController::class)
    ->middleware('auth')
    ->name('dashboard.manager');
```

- [ ] **Step 6: Hand manager board frontend to Claude**

Run this task in Claude, not in Codex. Claude must use the existing `docs/superpowers/specs/helpdesk-design-brief.md` from Task 9 and may invoke `frontend-design` again if the board needs additional interaction guidance:

```text
Use frontend-design if needed, then implement the manager Kanban frontend for TicketFlow.

Read:
- agent.md
- docs/superpowers/specs/helpdesk-design-brief.md
- routes/web.php
- app/Http/Controllers/ManagerDashboardController.php
- app/Http/Controllers/TicketController.php
- app/Enums/TicketStatus.php
- app/Enums/TicketPriority.php

Frontend files you own:
- resources/js/app.js
- resources/views/dashboard/manager.blade.php

Requirements:
- Keep the visual language consistent with the design brief from Task 9.
- Use SortableJS with Alpine/Vite for drag-and-drop.
- Render columns for every analyst plus "Não atribuído".
- Render cards for tickets with title, priority badge, status badge, and link to ticket show.
- On drop, send PATCH /tickets/{ticket}/assign with JSON payload `{ analyst_id: string|null }`.
- Include CSRF token and `Accept: application/json`.
- If the request fails, visibly recover by reloading or reverting the card.
- Do not rely on frontend hiding for security. The backend policy and FormRequest remain authoritative.
- Do not modify Controllers, Services, Repositories, Models, migrations, or routes unless you stop and ask Codex first.

After implementation, run:
- php artisan test tests/Feature/ManagerDashboardTest.php tests/Feature/TicketCrudTest.php
- npm run build
```

Expected: Claude creates the dashboard Blade view and SortableJS integration, and both commands pass.

- [ ] **Step 8: Make assignment route return JSON for fetch**

Update `TicketController::assign()`:

```php
public function assign(AssignTicketRequest $request, Ticket $ticket): RedirectResponse|\Illuminate\Http\JsonResponse
{
    $updated = $this->tickets->assignAnalystById($ticket, $request->validated('analyst_id'));

    if ($request->expectsJson()) {
        return response()->json([
            'ticket_id' => $updated->id,
            'analyst_id' => $updated->analyst_id,
        ]);
    }

    return back()->with('status', 'Analista atualizado com sucesso.');
}
```

- [ ] **Step 9: Run dashboard tests and frontend build**

Run:

```powershell
php artisan test tests/Feature/ManagerDashboardTest.php tests/Feature/TicketCrudTest.php
npm run build
```

Expected: Tests PASS and Vite build succeeds with SortableJS bundled.

- [ ] **Step 10: Commit**

Run:

```bash
git add app/Http/Controllers/ManagerDashboardController.php app/Services app/Repositories routes/web.php resources/js/app.js resources/views/dashboard tests/Feature/ManagerDashboardTest.php
git commit -m "feat: add manager ticket board"
```

---

## Task 11: Add Ticket Auditing and Friendly Event Presenter

**Files:**
- Modify: `app/Models/Ticket.php`
- Create: `app/Support/AuditEventPresenter.php`
- Modify: `app/Http/Controllers/TicketController.php`
- Claude-owned dependency: `resources/views/tickets/show.blade.php` must already render `$auditEvents` from Task 9
- Create: `tests/Feature/TicketAuditTest.php`

- [ ] **Step 1: Write failing audit test**

Create `tests/Feature/TicketAuditTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_status_change_creates_audit_entry_visible_on_show_page(): void
    {
        $analyst = User::factory()->analista()->create(['name' => 'Ana Suporte']);
        $ticket = Ticket::factory()
            ->forAnalyst($analyst)
            ->status(TicketStatus::EmAndamento)
            ->create(['title' => 'Mouse sem fio falhando']);

        $this->actingAs($analyst)->patch(route('tickets.status', $ticket), [
            'status' => TicketStatus::Resolvido->value,
        ]);

        $this->actingAs($analyst)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee("alterou o status para 'Resolvido'");
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run:

```powershell
php artisan test tests/Feature/TicketAuditTest.php
```

Expected: FAIL because `Ticket` is not auditable and no presenter exists.

- [ ] **Step 3: Apply Auditable trait to Ticket**

Modify `app/Models/Ticket.php`:

```php
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class Ticket extends Model implements AuditableContract
{
    use Auditable;
    use HasFactory;
    use HasUuids;

    protected $auditInclude = [
        'status',
        'priority',
        'analyst_id',
    ];
}
```

Keep the existing `$fillable`, casts, and relationships.

- [ ] **Step 4: Create friendly presenter**

Create `app/Support/AuditEventPresenter.php`:

```php
<?php

namespace App\Support;

use OwenIt\Auditing\Models\Audit;

class AuditEventPresenter
{
    public function present(Audit $audit): string
    {
        $user = $audit->user?->name ?? 'Sistema';
        $changes = collect($audit->new_values)
            ->map(fn ($value, $field) => $this->fieldPhrase($field, $value))
            ->filter()
            ->implode(', ');

        return "{$user} {$changes} em {$audit->created_at->format('d/m/Y \à\s H:i')}";
    }

    private function fieldPhrase(string $field, mixed $value): ?string
    {
        return match ($field) {
            'status' => "alterou o status para '{$value}'",
            'priority' => "alterou a prioridade para '{$value}'",
            'analyst_id' => $value === null ? 'removeu o analista responsável' : 'alterou o analista responsável',
            default => null,
        };
    }
}
```

- [ ] **Step 5: Inject audit events into the existing show view contract**

Update `TicketController::show()` constructor:

```php
public function __construct(
    private readonly TicketService $tickets,
    private readonly \App\Support\AuditEventPresenter $auditPresenter,
) {
}
```

Update `show()`:

```php
public function show(Ticket $ticket): View
{
    $this->authorize('view', $ticket);

    $ticket->load(['client', 'analyst', 'comments.user', 'audits.user']);

    return view('tickets.show', [
        'ticket' => $ticket,
        'auditEvents' => $ticket->audits
            ->sortByDesc('created_at')
            ->map(fn ($audit) => $this->auditPresenter->present($audit)),
    ]);
}
```

Do not modify `resources/views/tickets/show.blade.php` in Codex. The Claude-owned view from Task 9 must already render the `$auditEvents` variable in the "Histórico de Eventos" section. If the audit test fails only because the view omitted that section, send the missing view requirement back to Claude with the Task 9 frontend handoff.

- [ ] **Step 6: Run audit migration and test**

Run:

```powershell
php artisan migrate:fresh --seed
php artisan test tests/Feature/TicketAuditTest.php
```

Expected: Migration includes `audits` table, test PASS, show page displays friendly audit text.

- [ ] **Step 7: Commit**

Run:

```bash
git add app/Models/Ticket.php app/Support app/Http/Controllers/TicketController.php tests/Feature/TicketAuditTest.php database/migrations config/audit.php
git commit -m "feat: add ticket auditing"
```

---

## Task 12: Add README, Educational Notes, and Final Verification

**Files:**
- Create: `README.md`
- Modify as needed: all changed files from previous tasks

- [ ] **Step 1: Create README with defense notes**

Create `README.md`:

```markdown
# TicketFlow

Sistema acadêmico de Helpdesk em Laravel 13 com autenticação, autorização por perfil, arquitetura CSR, auditoria e dashboard Kanban para gerente.

## Perfis

- Cliente: abre chamados, comenta nos próprios chamados e fecha os próprios chamados.
- Analista: vê chamados não atribuídos e os atribuídos a si, puxa chamados sem dono, comenta nos atribuídos e muda status para Em Andamento ou Resolvido.
- Gerente: vê todos os chamados, reatribui analistas por drag-and-drop, exclui chamados e acompanha métricas.

## Decisão sobre atribuição

Existem dois caminhos de atribuição porque eles representam responsabilidades diferentes. O analista pode puxar um chamado sem dono para iniciar o atendimento. O gerente pode atribuir ou reatribuir qualquer chamado no board Kanban para organizar a equipe.

## Arquitetura CSR

Request -> Controller -> Service -> Repository -> Eloquent/DB.

Controllers recebem HTTP, autorizam e delegam. Services guardam regra de negócio. Repositories concentram consultas Eloquent. Essa separação evita regra de negócio duplicada em controllers e mantém o banco fora dos services.

## UUID

Todas as tabelas principais usam UUID. Nas migrations, isso aparece como `uuid('id')->primary()`. Nos models, o trait `HasUuids` faz o Laravel gerar o identificador antes de salvar. Route Model Binding continua funcionando porque o Laravel busca o model pelo valor da chave primária, mesmo ela sendo string.

## Auditoria

O model `Ticket` usa `owen-it/laravel-auditing`. O pacote escuta eventos Eloquent como `created` e `updated`, salva valores antigos e novos em JSON na tabela `audits`, e a tela de detalhes apresenta esses eventos em português.

## Rodando localmente

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Usuários demo:

- cliente@ticketflow.test / password
- analista@ticketflow.test / password
- backup@ticketflow.test / password
- gerente@ticketflow.test / password
```

- [ ] **Step 2: Run full verification**

Run:

```powershell
php artisan migrate:fresh --seed
php artisan test
npm run build
```

Expected:

```text
INFO  Preparing database.
PASS  Tests\...
✓ built in ...
```

- [ ] **Step 3: Start local server for manual verification**

Run:

```powershell
php artisan serve
```

Expected: Laravel serves the app at `http://127.0.0.1:8000`.

Manual checks:

- Log in as `cliente@ticketflow.test` and create a ticket.
- Log in as `analista@ticketflow.test` and self-assign an unassigned ticket.
- Log in as `gerente@ticketflow.test` and drag a ticket between analyst columns on `/dashboard/manager`.
- Open a ticket show page and confirm comments and audit history render.
- Try to delete a ticket as a client and confirm 403.

- [ ] **Step 4: Commit final docs**

Run:

```bash
git add README.md
git commit -m "docs: add helpdesk setup and defense notes"
```

---

## Self-Review Checklist

- Spec coverage: The plan covers routes, controllers, Blade views, migrations, seeders, models, Breeze auth, policies, CSR boundaries, auditing, UUIDs, comments, and manager drag-and-drop.
- CSR risk: Tasks 7 and 10 explicitly call out and fix the two common violations where a controller might query `User` directly.
- UUID coverage: User, Ticket, and TicketComment models use `HasUuids`; migrations use `uuid()` for primary and foreign keys.
- Authorization coverage: Policy methods map to every role rule from `agent.md`; views must use `@can` and backend requests must call policies/FormRequest authorization.
- Audit coverage: Auditing is limited to `Ticket`; comments remain normal historical records.
- Design coverage: frontend work is Claude-owned; Task 9 requires Claude to invoke `frontend-design` and save `docs/superpowers/specs/helpdesk-design-brief.md`, and Task 10 sends the Kanban UI/SortableJS work back to Claude so status and priority visuals stay consistent across badges, ticket list, show page, and manager board.
- Verification: Each task includes a failing test first, a passing verification command, and a commit command.
