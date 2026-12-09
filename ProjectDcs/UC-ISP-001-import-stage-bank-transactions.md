# UC-ISP-001 — Import and Stage Bank Transaction Files

@BABOK Related: BR-ISP-001, BR-ISP-002, BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-010, BR-ISP-011, BR-ISP-012, BR-ISP-015, BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024, BR-ISP-040
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Accounts Clerk (Bookkeeper)

## Goal

Upload a bank export in any supported format, parse it with the correct parser, and load validated transactions into the bank staging tables for reconciliation and processing.

## Preconditions

- Module active; user holds the import-staging security area.
- An FA bank account with default GL/DIM mappings exists.
- A CSV/QIF/QFX/OFX/GC bank export is available.

## Main Flow

1. Clerk opens the Bank Import screen and chooses Upload.
2. System lists enabled parsers (CSV/QIF/QFX-OFX/GC) with auto-detection.
3. Clerk selects parser/format, target bank account and file, then uploads.
4. System stores the file and records filename, upload date, user and related statement, listed with a download action.
5. System parses to normalized records; QIF/OFX account identifiers (and OFX bankid/acctid) associate rows to the mapped account; multi-account OFX is split.
6. System validates required fields/dates/amounts/type; bad rows are flagged with a reason.
7. Valid rows are inserted into staging, applying duplicate/update rules so re-import does not duplicate.
8. System reports inserted/updated/rejected counts; rows are ready for reconciliation.

## Alternate / Exception Flows

- A1 Unsupported/unreadable file: parser errors, file retained, no staging rows, retry allowed.
- A2 Ambiguous/missing account mapping: prompt for default account; explicit OFX data wins.
- A3 Row validation failure: invalid rows flagged, valid rows still staged.
- A4 Duplicate re-upload/overlap: existing rows updated, not duplicated.
- A5 Upload policy violation (type/size): refused and logged, nothing persisted.

## Requirements Covered

- BR-ISP-001
- BR-ISP-002
- BR-ISP-003
- BR-ISP-004
- BR-ISP-009
- BR-ISP-010
- BR-ISP-011
- BR-ISP-012
- BR-ISP-015
- BR-ISP-017
- BR-ISP-018
- BR-ISP-019
- BR-ISP-020
- BR-ISP-021
- BR-ISP-022
- BR-ISP-023
- BR-ISP-024
- BR-ISP-040

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-001-bank-file-upload-parse-retain.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-002-bank-format-parsers.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-003-per-bank-ofx-and-multi-account.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-001-bank-file-upload-parse-retain.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-002-bank-format-parsers.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-003-per-bank-ofx-and-multi-account.md`

## Source & traceability

- **Derived from:** BR-ISP-001, BR-ISP-002, BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-010, BR-ISP-011, BR-ISP-012, BR-ISP-015, BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024, BR-ISP-040
- **Doc:** `UC-ISP-001-import-stage-bank-transactions.md`
