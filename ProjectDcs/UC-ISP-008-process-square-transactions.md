# UC-ISP-008 — Process Staged Square Transactions into Customers, Invoices and Payments

@BABOK Related: BR-ISP-005, BR-ISP-006, BR-ISP-008, BR-ISP-037, BR-ISP-048, BR-ISP-050, BR-ISP-051
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Accounts Clerk (Bookkeeper)

## Goal

Convert approved Square staging rows into FA customers, sales invoices and customer payments, including returns and customer matching, preserving per-transaction traceability.

## Preconditions

- Square transactions/items staged and reviewed via UC-ISP-007.
- A default customer is configured and the external-customer match table exists.
- User holds the module manage security.

## Main Flow

1. Clerk opens Square Process Transactions; system shows staged transactions and items.
2. Clerk selects one/many for batch processing; each transaction stays a separate invoice and each payment a separate customer payment.
3. For each row, system attempts to match the Square customer (id, name, reference) via the external match table.
4. If matched, use the FA customer; else list possible matches or offer to create a new customer from Square data.
5. System stores the external sales type/customer id/name/reference to FA account/CRM person mapping for future imports.
6. Create one invoice per transaction from staged items and one customer payment per payment row; use the default customer when blank; returns use negative quantities/amounts.
7. Mark rows processed, record links to created FA records and display them.
8. Clerk verifies the invoices/payments and resolves per-row exceptions.

## Alternate / Exception Flows

- A1 No customer data: default customer used.
- A2 Multiple possible matches: clerk selects; mapping saved.
- A3 Customer creation fails/duplicates: require match or block the row.
- A4 Return/negative line: create appropriate negative invoice/credit or refund.
- A5 Batch partial failure: failing row rolled back, successes remain, audited.

## Requirements Covered

- BR-ISP-005
- BR-ISP-006
- BR-ISP-008
- BR-ISP-037
- BR-ISP-048
- BR-ISP-050
- BR-ISP-051

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-005-import-squareup-into-frontaccounting.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-008-square-staging-models-process-returns.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-009-square-customer-match-and-staging-edit.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-008-square-staging-models-process-returns.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-009-square-customer-match-and-staging-edit.md`

## Source & traceability

- **Derived from:** BR-ISP-005, BR-ISP-006, BR-ISP-008, BR-ISP-037, BR-ISP-048, BR-ISP-050, BR-ISP-051
- **Doc:** `UC-ISP-008-process-square-transactions.md`
