# UC-ISP-007 — Import Square Files into Staging Tables

@BABOK Related: BR-ISP-005, BR-ISP-006, BR-ISP-007, BR-ISP-032, BR-ISP-033, BR-ISP-034, BR-ISP-036, BR-ISP-037, FR-ISP-005-001, FR-ISP-005-002, FR-ISP-005-003, FR-ISP-005-004, FR-ISP-005-005, FR-ISP-053-001
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Accounts Clerk (Bookkeeper)

## Goal

Select a Square CSV type/schema, parse it with the correct parser, and load transactions, items, payments and customer data into their staging tables for review and editing.

## Preconditions

- Square preferences incl. default customer configured via UC-ISP-006.
- A Square-exported CSV is available.
- User holds the module manage security.

## Main Flow

1. Clerk opens the Square Import Load screen.
2. Clerk selects the CSV and schema/type (transactions, items, payments, customers) or allows header auto-detection.
3. System invokes the generic CSV parser to read rows into associative arrays.
4. The type-specific parser overrides mapping header labels to staging columns.
5. System validates required fields and inserts into Transactions and Items staging tables via their model classes, applying the default customer when absent.
6. System records transaction and payment identifiers for separate traceability.
7. System reports staged/rejected counts; clerk reviews the staging data.
8. Clerk edits item fields in the staging edit GUI and marks rows ready for processing.

## Alternate / Exception Flows

- A1 Unknown/mismatched header: reject or prompt for a schema.
- A2 Malformed row: flagged, remaining rows continue.
- A3 Duplicate file or transaction/payment ids: update by key, no duplicates.
- A4 No customer and no default configured: warn/block insert until set.
- A5 Edited item conflicts with transaction total: warn and require confirmation.

## Requirements Covered

- BR-ISP-005
- BR-ISP-006
- BR-ISP-007
- BR-ISP-032
- BR-ISP-033
- BR-ISP-034
- BR-ISP-036
- BR-ISP-037
- FR-ISP-005-001
- FR-ISP-005-002
- FR-ISP-005-003
- FR-ISP-005-004
- FR-ISP-005-005
- FR-ISP-053-001

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-005-import-squareup-into-frontaccounting.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-007-square-csv-parser-and-registry.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-008-square-staging-models-process-returns.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-009-square-customer-match-and-staging-edit.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-007-square-csv-parser-and-registry.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-008-square-staging-models-process-returns.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-009-square-customer-match-and-staging-edit.md`

## Source & traceability

- **Derived from:** BR-ISP-005, BR-ISP-006, BR-ISP-007, BR-ISP-032, BR-ISP-033, BR-ISP-034, BR-ISP-036, BR-ISP-037, FR-ISP-005-001, FR-ISP-005-002, FR-ISP-005-003, FR-ISP-005-004, FR-ISP-005-005, FR-ISP-053-001
- **Doc:** `UC-ISP-007-import-square-staging.md`
