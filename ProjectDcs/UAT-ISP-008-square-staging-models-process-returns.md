# UAT-ISP-008 — Stage Square transactions/items, apply default customer in models, process into invoices/payments, handle returns

@BABOK Related: UC-ISP-007, UC-ISP-008, BR-ISP-008, BR-ISP-051, FR-ISP-005-001, FR-ISP-005-002, FR-ISP-005-003, FR-ISP-005-004, FR-ISP-005-005
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`
- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-008-process-square-transactions.md`

## Objective

Prove the Square transactions/items staging models work end-to-end, use the default customer, generate invoices/payments per transaction, and process negative returns.

## Preconditions

- Square transactions/items CSV data.
- Default customer configured.
- Staging model classes installed.
- FA sales/payment tables available.

## Test Cases

### TC1 — Transactions staging/model rebuild

- **Given** transactions staging model
- **When** model builds/rebuilds and inserts a parsed transaction
- **Then** all required fields (date, gross/net/tax/tip/totals, txn/payment id, customer, status) stored

### TC2 — Items staging/model

- **Given** items staging model
- **When** items inserted for a transaction
- **Then** each line stored with transaction/payment linkage for invoice lines

### TC3 — Default customer in both models

- **Given** row with no customer and default set
- **When** models insert the row
- **Then** both models use the default customer unless another is explicit

### TC4 — Batch per-transaction processing

- **Given** multiple staged transactions selected
- **When** processing runs
- **Then** each transaction becomes its own invoice, each payment a customer payment, traceably linked

### TC5 — Returns negative

- **Given** Square return with negative qty/amounts
- **When** processed
- **Then** invoice/credit reflects negative values and stays traceable

### TC6 — Failure: missing key data/unbalanced

- **Given** missing txn/payment id or unreconciled totals
- **When** processing attempted
- **Then** row flagged/rejected; no partial invoice/payment; failure reported

## Traceability

- **Use Case(s):** UC-ISP-007, UC-ISP-008
- **Business Requirements:** BR-ISP-008, BR-ISP-051
- **Functional Requirements:** FR-ISP-005-001, FR-ISP-005-002, FR-ISP-005-003, FR-ISP-005-004, FR-ISP-005-005

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-008-process-square-transactions.md`
**Children:** _none_
**Requirements tested:** BR-ISP-008, BR-ISP-051, FR-ISP-005-001, FR-ISP-005-002, FR-ISP-005-003, FR-ISP-005-004, FR-ISP-005-005

## Source & traceability

- **Derived from:** UC-ISP-007, UC-ISP-008, BR-ISP-008, BR-ISP-051, FR-ISP-005-001, FR-ISP-005-002, FR-ISP-005-003, FR-ISP-005-004, FR-ISP-005-005
- **Doc:** `UAT-ISP-008-square-staging-models-process-returns.md`
