# UAT-ISP-005 — Review, filter, suggest matches, process, void and audit staged bank transactions

@BABOK Related: UC-ISP-003, UC-ISP-004, UC-ISP-005, BR-ISP-025, BR-ISP-026, BR-ISP-028, BR-ISP-029, BR-ISP-038, BR-ISP-039, BR-ISP-042, BR-ISP-044, BR-ISP-045, BR-ISP-052
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-003-reconcile-bank-transactions.md`
- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-004-process-bank-transactions.md`
- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-005-maintain-bank-staging-integrity.md`

## Objective

Prove the processing GUI lists/filters transactions, suggests matches, allocates payments, labels transfers, resets on void and enforces duplicate/audit integrity.

## Preconditions

- Staged transactions across accounts and statuses exist.
- Invoices and GL JEs available for matching.
- prevoid_db/postvoid_db hooks enabled.
- Prior manual processing history exists.

## Test Cases

### TC1 — List and filter

- **Given** staged transactions across accounts
- **When** processing screen opened
- **Then** details listed; filterable by date, settled status and bank account

### TC2 — Suggestions and automatch

- **Given** prior mappings/patterns exist
- **When** screen loads / row selected
- **Then** partner/action suggestions shown; eligible transfers/CC payments auto-matched by amount/date

### TC3 — Transfer label by CREDIT/DEBIT

- **Given** staged payment shown as transfer
- **When** displayed
- **Then** DEBIT shows TRANSFER TO; CREDIT shows TRANSFER FROM

### TC4 — Customer payment allocation

- **Given** staged receipt
- **When** customer/branch and zero/one/many invoices selected
- **Then** payment allocated to selected invoices and linked back to staged row

### TC5 — Void resets linked records

- **Given** processed row linked/matched to FA txn
- **When** linked FA txn voided
- **Then** pre/post void hooks reset staging row for reprocessing; no orphan state

### TC6 — Edge: bad/duplicate match and audit

- **Given** amount/date mismatch or reused trans_type+trans_no
- **When** match/process submitted
- **Then** match rejected/flagged; duplicates prevented; status change reloads; db-write hooks fire

## Traceability

- **Use Case(s):** UC-ISP-003, UC-ISP-004, UC-ISP-005
- **Business Requirements:** BR-ISP-025, BR-ISP-026, BR-ISP-028, BR-ISP-029, BR-ISP-038, BR-ISP-039, BR-ISP-042, BR-ISP-044, BR-ISP-045, BR-ISP-052

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-003-reconcile-bank-transactions.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-003-reconcile-bank-transactions.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-004-process-bank-transactions.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-005-maintain-bank-staging-integrity.md`
**Children:** _none_
**Requirements tested:** BR-ISP-025, BR-ISP-026, BR-ISP-028, BR-ISP-029, BR-ISP-038, BR-ISP-039, BR-ISP-042, BR-ISP-044, BR-ISP-045, BR-ISP-052

## Source & traceability

- **Derived from:** UC-ISP-003, UC-ISP-004, UC-ISP-005, BR-ISP-025, BR-ISP-026, BR-ISP-028, BR-ISP-029, BR-ISP-038, BR-ISP-039, BR-ISP-042, BR-ISP-044, BR-ISP-045, BR-ISP-052
- **Doc:** `UAT-ISP-005-process-staged-bank-transactions.md`
