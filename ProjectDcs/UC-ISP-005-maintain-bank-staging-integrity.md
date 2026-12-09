# UC-ISP-005 — Maintain Bank Staging Integrity, Duplicate Handling and Void Lifecycle

@BABOK Related: BR-ISP-027, BR-ISP-038, BR-ISP-052, FR-ISP-054-001
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Accounts Clerk (Bookkeeper) / System

## Goal

Keep bank staging consistent with FA: prevent duplicate imports, update existing rows, reset rows when linked FA transactions are voided, and audit match integrity.

## Preconditions

- Bank staging data and FA links exist.
- Module hooks can listen to FA void/write lifecycle events.
- User/system may update staging records.

## Main Flow

1. On import, compute an identity key from statement/bank/transaction id/date/amount and check for an existing staged row.
2. On re-import/overlap, update the existing row instead of inserting a duplicate, preserving valid links/status.
3. Fill previously blank fields (bankid/acctid/intu_bid) and re-evaluate identity.
4. When FA voids a linked/matched transaction, the void hook clears status/matched/fa_trans_type/fa_trans_no and requeues the row.
5. Run integrity audits: processed rows have close dates and exact amounts; no two rows share trans_type+trans_no; violations flagged.
6. Processed status changes trigger reload/re-search; all staging updates fire pre/post DB-write hooks.
7. Clerk reviews audit exceptions and corrects/reprocesses or records a manual resolution.

## Alternate / Exception Flows

- A1 Same transaction id in two accounts: account-scoped identity, rows distinct.
- A2 Update would change a matched account/amount/date: blocked until unmatch/void.
- A3 Void hook unavailable for the type: manual reset, audited.
- A4 Duplicate rows point to the same FA document: flag both, require resolution.
- A5 Cross-company replication requested: INT01-INT03 deferred roadmap, not implemented.

## Requirements Covered

- BR-ISP-027
- BR-ISP-038
- BR-ISP-052
- FR-ISP-054-001

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-004-staging-insert-validate-correct-update.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-005-process-staged-bank-transactions.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-004-staging-insert-validate-correct-update.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-005-process-staged-bank-transactions.md`

## Source & traceability

- **Derived from:** BR-ISP-027, BR-ISP-038, BR-ISP-052, FR-ISP-054-001
- **Doc:** `UC-ISP-005-maintain-bank-staging-integrity.md`
