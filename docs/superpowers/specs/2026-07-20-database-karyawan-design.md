# Design: Database Karyawan & HR Workflows (Excel → Filament Talent)

**Date:** 2026-07-20  
**Status:** Ready for user review  
**Sources:** `DATABASE KARYAWAN.xlsx` (45 sheets), `list-employee.json` (Talenta export, ~535 employees), greenfield `filament-talent` scaffold

## 1. Goals

Replace Excel-based HR operating habits—not only static employee lists—with first-class domain models and Filament workflows so HR, supervisors, and BOD work inside Filament Talent as the **system of record**.

Talenta (Mekari) becomes an optional downstream sync/export target, not the master for employee and HR workflow data.

## 2. Non-goals (initial program)

- Full replacement of Talenta payroll/attendance engines in phase 1–3 (attendance **monitoring** and later employee login for absensi/training are in phase 3; deep payroll is out of scope unless later approved).
- MPP monthly meeting boards and full recruitment pipeline (deferred to a later phase after foundation → lifecycle → operations).
- Public self-registration; panel registration stays disabled.

## 3. Decisions (from discovery)

| Topic | Decision |
|--------|----------|
| Scope | All Excel HR behaviors matter; deliver in phases |
| Phase order | 1 Foundation → 2 Lifecycle → 3 Operations → 4 MPP/Recruitment (deferred) |
| Architecture | Native HR domain modules in Laravel/Filament (not “Excel mirror”, not plugin-per-phase) |
| Talenta | Filament Talent is source of truth; Talenta sync/export optional |
| Users | Multi-role end state: HR, supervisor, BOD, employee |
| Employee portal timing | Phases 1–2 = HR / supervisor / BOD only; employee login starts with operations (absensi/training) |
| Org shape | Group → Company → Organization units / jobs / levels |

## 4. Architecture

```
┌─────────────────────────────────────────────────────────┐
│ Filament Admin Panel (/admin, Mekaya theme)             │
│  HR · Supervisor · BOD  (+ Employee portal later)       │
└───────────────────────────┬─────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────┐
│ Domain modules                                           │
│  Organization │ Employee │ Access │ Lifecycle │ Ops     │
└───────────────────────────┬─────────────────────────────┘
                            │
┌───────────────────────────▼─────────────────────────────┐
│ Integration                                              │
│  Import (JSON Talenta / Excel masters)                   │
│  Export/Sync adapter → Talenta (optional, outbound)      │
└─────────────────────────────────────────────────────────┘
```

**Principles**

- Each Excel habit becomes a **record + status + actions**, not a monthly sheet.
- `Employee` is the hub; checklist, contracts, reprimands, training, freelance attach to employee (and company).
- Prefer normalized tables and Filament Resources over wide spreadsheet-like tables.
- Keep modules testable in isolation; share employee/company FKs only.

## 5. Delivery roadmap

### Phase 1 — Foundation (replaces company master sheets + Talenta list)

- Group, Company (badan usaha), Organization, JobPosition, JobLevel
- Employee master (fields aligned with Talenta JSON + Excel PT MSI-style columns)
- Employment status, placement/branch detail, soft history for org/job changes
- Roles/permissions: `hr`, `supervisor`, `bod` (employee role reserved)
- Import command(s): `list-employee.json` + selected Excel master sheets
- Filament CRUD + filters (company, org, job, status) + basic dashboards for BOD/HR headcount

**Excel sheets primarily retired in this phase:** `PT MSI`, other company master tabs (`CV.Top Selular`, `CV Maju Tecnologi.`, `PT MKLI.`, `CV.CS`, `PT.RISM.`, etc.) as data sources for employees.

### Phase 2 — Lifecycle (replaces checklist / kontrak / SP habits)

- Onboarding checklist (IN) with task templates by company/role family
- Offboarding checklist (OUT)
- Contract renewal workflow (period, end date, duration, approval line, status)
- Reprimand / Surat Peringatan (type SP1/SP2/…, dates, content, feedback)
- Supervisor visibility/approval where an approval line exists
- In/Out movement reporting (monthly IN/OUT counts derived from events, not a separate dead spreadsheet)

**Excel sheets primarily retired:** `Checklist Karyawan IN`, `Checklist Karyawan OUT`, `Update Perpanjangan Kontrak`, `SURAT PERINGATAN`, `In-Out Employee 202*` (as report views).

### Phase 3 — Operations

- Training sessions & attendance/scores (onboarding budaya, etc.)
- Attendance monitoring summaries (late/izin/sakit) — import or integrate later with existing presensi systems
- Freelance / part-time monitoring + e-materai expense notes
- Employee login enabled for absensi/training self-service surfaces

**Excel sheets primarily retired:** `TRAINING*`, `MONITORING ABSENSI`, `FREELANCE MONITORING`.

### Phase 4 — Deferred: MPP & Recruitment

- Manpower plan requests per company/month
- Recruitment progress board (request → screening → interview → offering → join/fail)
- Job posting cost rekap (`REKAP LOKER`)
- Offering letter registry (`No Offering *`)

**Excel sheets deferred:** MPP meeting monthly tabs, `DATA RECRUITMENT`, `CESA`, `MONITORING RECRUITMENT`, `MPP REKRUTMEN*`, `REKAP LOKER`, `No Offering*`, etc.

## 6. Data model (Phase 1 core + hooks for later)

### 6.1 Organization

- `groups` — holding/group name
- `companies` — badan usaha (`group_id`, name, code, active)
- `organizations` — dept/unit (`company_id`, name, parent_id nullable)
- `job_positions` — company-scoped (`company_id`, name); same title may exist in multiple companies
- `job_levels` — structural level only (e.g. BOD, MANAGER, COORDINATOR, STAFF). PKWT/Probation belong on contracts/`employment_type`, not levels

### 6.2 Employee

- `employees`
  - Identity: `employee_code` (Talenta `id_employee`, unique), optional `external_talenta_id`
  - Name: `first_name`, `last_name`; `full_name` as accessor (concat) unless import requires a stored override column
  - Personal: gender, birth_date, marital_status, religion, blood_type, tax_status, phones, emails, addresses, avatar_path
  - Org placement: `company_id`, `organization_id`, `job_position_id`, `job_level_id`, `branch_name`, `placement_detail`, `sub_organization`, `ref_note`
  - Employment: `join_date`, `status` (active/inactive/resign/etc.), `employment_type` (nullable until lifecycle)
  - Timestamps + soft deletes
- `employee_job_histories` — optional light audit when org/job/company changes
- `users` — existing auth user; `employee_id` nullable FK; one login per employee when portal enabled

### 6.3 Access

- Spatie Laravel Permission (or equivalent Filament-friendly RBAC) with roles:
  - `hr` — full HR CRUD for assigned companies (default: all companies for core HC)
  - `supervisor` — view team + approve lifecycle items on approval line
  - `bod` — dashboards/reports, read-heavy
  - `employee` — reserved; activated phase 3
- Policies on Employee and later lifecycle models
- Company scoping helper for queries (supervisor sees reports; HR sees all unless restricted later)

### 6.4 Lifecycle (Phase 2 tables — designed now, built in phase 2)

- `checklist_templates` / `checklist_template_items` — IN or OUT, ordered tasks (maps Excel columns: CV, psikotes, SPK, NDA, assets, etc.)
- `employee_checklists` / `employee_checklist_items` — instance per employee event, done flags + completed_at + completed_by
- `employment_contracts` — start/end, type (PKWT/PKWTT/Probation), duration, approval_user_id, status (pending/done/hold), period label
- `reprimands` — type, start/expired, content, feedback, company_id, employee_id

### 6.5 Operations (Phase 3)

- `trainings` / `training_participants` (score, date)
- `attendance_summaries` (period, late_count, leave, sick) — summary grain matching Excel monitoring
- `freelancers` / `freelance_contracts` + optional stamp-duty expense lines

### 6.6 Integration

- `imports` / `import_rows` (optional) — batch metadata, errors, dry-run support
- `talenta_sync_logs` — outbound attempts when sync is implemented

## 7. Excel → Filament mapping (behavior)

| Excel habit | Filament behavior |
|-------------|-------------------|
| Edit row on company sheet | EmployeeResource create/edit |
| Filter by BU / cabang | Table filters + company scope |
| Checklist columns 0/1 | Checklist UI with toggles per task; progress % |
| Kontrak period status DONE | Contract resource + status actions + due widgets |
| SP register | ReprimandResource; filter by type/date |
| Monthly IN/OUT grid | Report page/widget from join/resign events |
| Training list + nilai | TrainingResource + participant relation manager |
| Absensi late/izin/sakit | Attendance summary resource/import |
| Freelance + e-materai | Freelance resources |
| MPP / recruitment notes | Deferred phase 4 kanban/status board |

## 8. Import strategy

1. **Seed organization graph** from distinct values in JSON/Excel (branch → company, organization, job, title→level).
2. **Upsert employees** by `employee_code` / Talenta id from `list-employee.json`.
3. **Enrich** from Excel master sheets (REFNOTE, DETAIL CABANG, SUB ORGANIZATION) when codes match.
4. **Lifecycle/ops historical import** in their phases (checklist ticks, SP rows, contracts) as separate importers—do not block phase 1.
5. Idempotent Artisan commands with `--dry-run` and logged failures; no silent partial corruption.

## 9. Filament UX (phases 1–2)

- Navigation groups: Organisasi, Karyawan, Lifecycle (phase 2), Operasional (phase 3), Laporan
- Employee view page: profile + relation managers (contracts, checklists, reprimands, training)
- HR widgets: headcount by company, contracts ending soon, open offboarding checklists
- BOD: read-only dashboards
- Supervisor: limited employee list (approval line / org subtree—exact rule: employees where supervisor is `approval_user` or org manager; refine in implementation plan)
- No employee self-service until phase 3

## 10. Error handling & audit

- Validation on all Filament forms; unique `employee_code`
- Soft deletes for employees; resign sets status + offboarding checklist creation action
- Activity log (package or simple `audits` table) for status transitions on contracts, checklists, reprimands
- Import errors surfaced per-row; batch marked failed/partial

## 11. Testing strategy

- Feature tests for models/factories and Filament resources (create/edit/list/filter) per phase
- Import command tests with fixture JSON subset
- Policy tests: hr vs supervisor vs bod
- Lifecycle: checklist completion, contract status transitions, reprimand CRUD
- Prefer PHPUnit feature tests; factories for all new models

## 12. API

- Sanctum already present; expose read APIs after phase 1 stabilizes (employees show/index for internal apps)
- Not required to block phase 1 admin panel delivery

## 13. Risks & mitigations

| Risk | Mitigation |
|------|------------|
| Excel inconsistency (typos, merged cells, monthly copies) | Normalize on import; canonical masters in DB |
| Scope creep into recruitment too early | Hard defer phase 4 |
| Talenta drift | Outbound sync optional; document field mapping |
| Multi-company permission mistakes | Default HR=all; add company restrictions only when needed |
| Absensi source ambiguity | Phase 3 starts with summary import; integrate mobile/web-presensi later |

## 14. Success criteria

- HR can maintain employees for all companies without opening Excel masters.
- Checklist IN/OUT, contract renewals, and SP are tracked with status inside Filament (phase 2).
- Training, attendance summaries, and freelance monitoring run without those Excel tabs (phase 3).
- BOD/supervisor can access appropriate views without shared spreadsheet ownership.
- Initial Talenta JSON load reproduces active headcount with reconciliable codes.

## 15. Open points for implementation plan (not blockers for this design)

- Exact supervisor↔employee assignment rule (default proposal: optional `manager_id` on employees + contract `approval_user_id`; refine with HR).
- First outbound Talenta fields and cadence (manual export vs API).
- Attendance: import-only vs live integration with existing presensi apps.

## 16. Next step

After user approval of this spec: write a phased implementation plan (Phase 1 first) via the writing-plans skill, then implement Phase 1.
