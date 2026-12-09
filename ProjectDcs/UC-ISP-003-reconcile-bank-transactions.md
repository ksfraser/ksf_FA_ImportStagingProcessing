# UC-ISP-003 — Review, Validate and Match Staged Bank Transactions

@BABOK Related: BR-ISP-016, BR-ISP-025, BR-ISP-026, BR-ISP-039, BR-ISP-041, BR-ISP-042, BR-ISP-044
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Accounts Clerk (Bookkeeper)

## Goal

Review staged bank transactions, validate them against the GL, and identify or suggest the correct FA partner, document or transfer match before processing.

## Preconditions

- Staged bank transactions exist from UC-ISP-001.
- FA journals/invoices/payments/customers/suppliers/banks are available.
- User holds the module security area.

## Main Flow

1. Clerk opens the Process Transactions / Reconciliation screen.
2. System lists staged transactions with account, date, amount, description, identifiers and status.
3. Clerk filters by date range, settled/unsettled status and bank account.
4. System validates entries against the GL (trans_type/trans_no exist and agree); mismatches flagged.
5. System displays potential matches (journals, customer/supplier payments, transfers, settlements) with match score.
6. System suggests an action/partner from history and bank rules (e.g. MBC payments, Transfer From account moves, Manulife CC by amount/date).
7. Clerk accepts/overrides/clears a suggestion, edits allowed fields and marks reviewed.
8. System saves the match/action candidate and status for processing.

## Alternate / Exception Flows

- A1 No plausible match: remains unmatched; create-new during processing.
- A2 Ambiguous multiple matches: no auto-select; clerk chooses, choice recorded.
- A3 GL target missing/voided/value mismatch: flagged, excluded from auto-match.
- A4 Suggestion conflicts with manual choice: manual wins and is learned.
- A5 Re-import changes account/amount/date: match invalidated and re-suggested.

## Requirements Covered

- BR-ISP-016
- BR-ISP-025
- BR-ISP-026
- BR-ISP-039
- BR-ISP-041
- BR-ISP-042
- BR-ISP-044

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-005-process-staged-bank-transactions.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-005-process-staged-bank-transactions.md`

## Source & traceability

- **Derived from:** BR-ISP-016, BR-ISP-025, BR-ISP-026, BR-ISP-039, BR-ISP-041, BR-ISP-042, BR-ISP-044
- **Doc:** `UC-ISP-003-reconcile-bank-transactions.md`
