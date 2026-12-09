# UC-ISP-004 — Process Staged Bank Transactions into FrontAccounting

@BABOK Related: BR-ISP-025, BR-ISP-028, BR-ISP-029, BR-ISP-045
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Accounts Clerk (Bookkeeper)

## Goal

Convert reviewed staged bank transactions into the correct FA records (customer/supplier payments, transfers, quick entries, settlements or matches) and mark them processed.

## Preconditions

- Transactions reviewed/matched in UC-ISP-003.
- Required customers/suppliers/branches/invoices/GL accounts exist.
- User holds manage security; high-value may need approval.

## Main Flow

1. Clerk opens processing filtered to ready transactions, optionally by date/settled/account.
2. Clerk selects rows and a partner/action: Customer, Supplier, Quick Entry, Bank Transfer, Manual Settlement or Match.
3. Customer payment: choose customer, branch and zero/one/many invoices; system allocates (incl. bulk/range).
4. Bank transfer: derive label from debit/credit (TRANSFER FROM / TRANSFER TO) and create/match the transfer.
5. Supplier/quick entry/manual settlement: choose partner/GL/dimensions and prepare the entry.
6. Match: link the staged row to an existing FA journal by trans_type/trans_no; no duplicate FA record.
7. Clerk presses Process; system creates FA records via APIs, records links/status and an audit entry.
8. System reports per-row success/failure with links to resulting documents.

## Alternate / Exception Flows

- A1 Missing/invalid customer/account/allocation: row blocked, others continue.
- A2 Target already processed/duplicate: skipped/flagged via UC-ISP-005 rules.
- A3 FA write fails mid-batch: failing row rolled back, completed rows remain, audited.
- A4 Missing security/approval: refused, nothing created.
- A5 Linked FA transaction voided: staged row reset/unmatched by UC-ISP-005.

## Requirements Covered

- BR-ISP-025
- BR-ISP-028
- BR-ISP-029
- BR-ISP-045

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-005-process-staged-bank-transactions.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-005-process-staged-bank-transactions.md`

## Source & traceability

- **Derived from:** BR-ISP-025, BR-ISP-028, BR-ISP-029, BR-ISP-045
- **Doc:** `UC-ISP-004-process-bank-transactions.md`
