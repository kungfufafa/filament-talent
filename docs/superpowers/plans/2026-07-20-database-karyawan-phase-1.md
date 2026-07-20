# Database Karyawan Phase 1 (Foundation) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship organization hierarchy + employee master + HR/supervisor/BOD roles + Talenta JSON import so HR can manage employees in Filament without Excel master sheets.

**Architecture:** Native Laravel models under `App\Models` with Filament v5 resources. RBAC via `App\Enums\UserRole` on `users` (Spatie deferred—no new Composer deps). Employee is the hub; org entities are lookup masters. Import via Artisan command upserting by `employee_code`.

**Tech Stack:** PHP 8.4, Laravel 13, Filament 5, Livewire 4, PHPUnit 12, SQLite/MySQL.

**Spec:** `docs/superpowers/specs/2026-07-20-database-karyawan-design.md`

## Global Constraints

- No new Composer dependencies without explicit user approval (use Role enum, not Spatie).
- Pass `--no-interaction` to all Artisan generators.
- Run `vendor/bin/pint --dirty --format agent` after PHP changes.
- PHPUnit feature tests with factories; `RefreshDatabase`.
- Filament namespaces: Forms `Filament\Forms\Components\`, Schemas `Filament\Schemas\Components\`, Actions `Filament\Actions\`, Tables `Filament\Tables\...`.
- File uploads that must be public use `->visibility('public')`.
- Phase 2–4 tables are out of scope for this plan.

## File map

| Path | Responsibility |
|------|----------------|
| `app/Enums/UserRole.php` | hr, supervisor, bod, employee |
| `app/Enums/EmployeeStatus.php` | active, inactive, resigned |
| `app/Enums/Gender.php` | male, female |
| `app/Models/{Group,Company,Organization,JobPosition,JobLevel,Employee}.php` | Domain models |
| `app/Models/User.php` | Add role, employee_id |
| `app/Policies/EmployeePolicy.php` | Role-based access |
| `app/Filament/Resources/...` | CRUD UI |
| `app/Console/Commands/ImportTalentaEmployeesCommand.php` | JSON import |
| `database/migrations/*` | Schema |
| `database/factories/*` | Test factories |
| `database/seeders/RoleDemoSeeder.php` | Demo users |
| `tests/Feature/*` | Coverage |

---

### Task 1: Enums + organization schema

**Files:**
- Create: `app/Enums/UserRole.php`
- Create: `app/Enums/EmployeeStatus.php`
- Create: `app/Enums/Gender.php`
- Create: `database/migrations/xxxx_create_groups_table.php`
- Create: `database/migrations/xxxx_create_companies_table.php`
- Create: `database/migrations/xxxx_create_organizations_table.php`
- Create: `database/migrations/xxxx_create_job_levels_table.php`
- Create: `database/migrations/xxxx_create_job_positions_table.php`
- Test: `tests/Feature/OrganizationModelsTest.php`

**Interfaces:**
- Produces: `UserRole::Hr|Supervisor|Bod|Employee`, `EmployeeStatus::Active|Inactive|Resigned`, `Gender::Male|Female`
- Produces: tables `groups`, `companies`, `organizations`, `job_levels`, `job_positions`

- [ ] **Step 1: Create enums**

```php
<?php
namespace App\Enums;
enum UserRole: string
{
    case Hr = 'hr';
    case Supervisor = 'supervisor';
    case Bod = 'bod';
    case Employee = 'employee';
    public function label(): string
    {
        return match ($this) {
            self::Hr => 'HR',
            self::Supervisor => 'Supervisor',
            self::Bod => 'BOD',
            self::Employee => 'Employee',
        };
    }
}
```

(Same pattern for `EmployeeStatus` and `Gender` with labels Active/Inactive/Resigned and Male/Female.)

- [ ] **Step 2: Migrations**

`groups`: id, name, code nullable unique, timestamps  
`companies`: id, group_id FK nullOnDelete, name, code nullable unique, is_active bool default true, timestamps  
`organizations`: id, company_id FK cascade, parent_id nullable self FK nullOnDelete, name, timestamps + unique(company_id, name)  
`job_levels`: id, name, code nullable unique, sort_order unsignedInt default 0, timestamps  
`job_positions`: id, company_id FK cascade, name, timestamps + unique(company_id, name)

- [ ] **Step 3: Models + factories + test create company under group**

- [ ] **Step 4: Commit** `feat: add organization hierarchy schema and enums`

---

### Task 2: Employees + users role wiring

**Files:**
- Create: `database/migrations/xxxx_create_employees_table.php`
- Create: `database/migrations/xxxx_add_role_and_employee_id_to_users_table.php`
- Create: `app/Models/Employee.php` + factory
- Modify: `app/Models/User.php`
- Create: `app/Policies/EmployeePolicy.php`
- Register policy via Laravel auto-discovery or `AppServiceProvider`
- Test: `tests/Feature/EmployeeModelTest.php`, `tests/Feature/EmployeePolicyTest.php`

**Interfaces:**
- `Employee` fillable/casts as below; `fullName(): string` accessor from first+last
- `User::employee(): BelongsTo`, casts `role` → `UserRole`
- Policy: hr full; bod viewAny/view; supervisor viewAny/view; employee none in phase 1

Employee columns:
- employee_code string unique
- external_talenta_id string nullable index
- first_name, last_name
- email, mobile_phone, phone nullable
- gender Gender nullable, birth_date date nullable
- marital_status, religion, blood_type, tax_status string nullable
- address, current_address text nullable
- avatar_path nullable
- company_id FK, organization_id nullable FK, job_position_id nullable FK, job_level_id nullable FK
- branch_name, placement_detail, sub_organization, ref_note nullable
- join_date date nullable
- status EmployeeStatus default active
- softDeletes, timestamps

Users add: `role` string default `hr`, `employee_id` nullable FK nullOnDelete unique

- [ ] **Step 1: Failing policy/model tests**
- [ ] **Step 2: Implement migration/models/policy**
- [ ] **Step 3: Tests pass + pint**
- [ ] **Step 4: Commit** `feat: add employees and user roles`

---

### Task 3: Filament resources (Organization masters)

**Files:**
- Create via `php artisan make:filament-resource Group --generate --view --model --factory --migration=0 -n` (adjust: models exist—use `--model` false)
- Prefer: `make:filament-resource Group --view -n` etc. for Group, Company, Organization, JobLevel, JobPosition
- Navigation group: `Organisasi`
- Test: `tests/Feature/Filament/ListCompaniesTest.php` (actingAs hr, assertCanSeeTableRecords)

- [ ] **Step 1: Generate resources, set navigationGroup/sort/icons**
- [ ] **Step 2: Forms: Company select group; Organization select company; JobPosition select company**
- [ ] **Step 3: Feature Livewire test list page**
- [ ] **Step 4: Commit** `feat: add organization Filament resources`

---

### Task 4: Employee Filament resource

**Files:**
- `app/Filament/Resources/Employees/EmployeeResource.php` (+ Pages List/Create/Edit/View)
- Navigation group: `Karyawan`
- Test create/edit/list with Livewire

Form sections: Identity, Personal, Placement, Employment  
Table: code, name, company, job, status, filters company/status  
View page for profile

- [ ] **Step 1: Resource + pages**
- [ ] **Step 2: Tests**
- [ ] **Step 3: Commit** `feat: add Employee Filament resource`

---

### Task 5: Headcount widget + seeders

**Files:**
- `app/Filament/Widgets/HeadcountByCompanyWidget.php` (table or chart: company → count active)
- Register on Dashboard / Employee resource
- `database/seeders/DatabaseSeeder.php` — hr user `hr@example.com` / password; optional demo org
- Test widget renders for hr

- [ ] **Step 1–3: Widget, seeder, test, commit** `feat: add headcount widget and HR seeder`

---

### Task 6: Import Talenta JSON command

**Files:**
- `app/Console/Commands/ImportTalentaEmployeesCommand.php` signature: `employees:import-talenta {path} {--dry-run}`
- `tests/Feature/ImportTalentaEmployeesCommandTest.php` with fixture `tests/Fixtures/talenta-employees-sample.json` (3 records)
- `storage/app/imports/` gitignored usage note in command help

Logic:
1. Read JSON `data.data` array
2. Upsert Company by `branch` name (attach default Group "Complete Selular" if missing)
3. Upsert Organization by `organization` + company
4. Upsert JobPosition by `job` + company
5. Upsert JobLevel by `title`
6. Upsert Employee by `id_employee` → `employee_code`, map fields, `external_talenta_id` = `id`
7. Dry-run prints counts without write

- [ ] **Step 1: Fixture + failing test**
- [ ] **Step 2: Implement command**
- [ ] **Step 3: Pass test; manual dry-run on real JSON path optional**
- [ ] **Step 4: Commit** `feat: import employees from Talenta JSON`

---

### Task 7: Phase 1 verification

- [ ] Run `php artisan test --compact`
- [ ] Run pint
- [ ] Smoke: migrate:fresh --seed, import sample, open `/admin` employees
- [ ] Commit any fixes
- [ ] Update README with Phase 1 usage (import command + roles) — only if already touching README; else skip per docs rule

---

## Phase 2/3 follow-up plans (separate files after Phase 1 ships)

- Phase 2: checklists IN/OUT, contracts, reprimands
- Phase 3: training, attendance summaries, freelance, employee login
- Phase 4: MPP/recruitment (deferred)

## Spec coverage check

| Spec Phase 1 item | Task |
|-------------------|------|
| Group→Company→Org/Job/Level | 1–3 |
| Employee master | 2, 4 |
| Roles hr/supervisor/bod | 2 |
| Import JSON | 6 |
| Filters + headcount | 4–5 |
| No recruitment | excluded |
| No Spatie package | Role enum |

## Execution

User requested continuous execution: use **inline / subagent-driven** immediately after this plan is saved—do not wait for a second confirmation.
