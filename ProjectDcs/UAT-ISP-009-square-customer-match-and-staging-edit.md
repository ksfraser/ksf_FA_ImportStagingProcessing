# UAT-ISP-009 — Match or create Square customers via the external match table and edit staged item lines

@BABOK Related: UC-ISP-007, UC-ISP-008, BR-ISP-048, BR-ISP-050, FR-ISP-053-001
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`
- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-008-process-square-transactions.md`

## Objective

Prove Square customers are matched via the external match table or created when identity data is present, and staged item lines can be edited before invoicing.

## Preconditions

- Square CSV with customer fields in some rows and blanks.
- External match table has at least one Square customer.
- Staged items exist for a transaction.
- At least one FA customer for manual match.

## Test Cases

### TC1 — Match by stored ID

- **Given** Square customer id in match table
- **When** transaction processed
- **Then** existing FA customer auto-selected via stored mapping

### TC2 — Create and store mapping

- **Given** new Square name+id
- **When** user chooses create
- **Then** new FA customer/CRM person created and external match row written

### TC3 — GUI lists candidates

- **Given** unmatched Square customer
- **When** customer selection GUI opened
- **Then** possible FA customers listed; user selects existing or creates new

### TC4 — Edit staged items

- **Given** staged item line for a book volume
- **When** edit to another size/series with no price difference
- **Then** updated item saved; invoice uses corrected product; no refund/payment

### TC5 — Edge: blank customer fields

- **Given** name/id/reference all blank
- **When** processed
- **Then** default customer used; no invalid match record created

### TC6 — Failure: ambiguous/invalid edit

- **Given** multiple matches or invalid product/price
- **When** confirm/save attempted
- **Then** ambiguity listed for selection or edit rejected; no auto-link/corruption

## Traceability

- **Use Case(s):** UC-ISP-007, UC-ISP-008
- **Business Requirements:** BR-ISP-048, BR-ISP-050
- **Functional Requirements:** FR-ISP-053-001

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-008-process-square-transactions.md`
**Children:** _none_
**Requirements tested:** BR-ISP-048, BR-ISP-050, FR-ISP-053-001

## Source & traceability

- **Derived from:** UC-ISP-007, UC-ISP-008, BR-ISP-048, BR-ISP-050, FR-ISP-053-001
- **Doc:** `UAT-ISP-009-square-customer-match-and-staging-edit.md`
