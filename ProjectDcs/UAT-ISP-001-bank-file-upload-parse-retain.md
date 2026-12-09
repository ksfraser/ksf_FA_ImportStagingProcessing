# UAT-ISP-001 — Upload, parse, and retain bank transaction files

@BABOK Related: UC-ISP-001, BR-ISP-001, BR-ISP-010, BR-ISP-011, BR-ISP-013, BR-ISP-014, BR-ISP-015
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`

## Objective

Prove a user can upload a bank file, have an available parser auto-discovered/selected, parse it into normalized data, and retain/download the original.

## Preconditions

- Logged in with bank-import security.
- Parser plugin dir has at least one bank parser.
- Upload path writable.
- Valid and corrupt CSV samples available.

## Test Cases

### TC1 — Upload stores file+metadata

- **Given** valid CSV and logged-in user
- **When** user uploads via bank import
- **Then** file stored; upload record with name/date/user/statement created and listed as downloadable

### TC2 — Parsers auto-detected

- **Given** parser dir populated, no saved config
- **When** upload/parse screen opened
- **Then** each discovered parser appears and is enabled by default

### TC3 — Disabled parser hidden

- **Given** admin disabled a parser
- **When** import screen opened
- **Then** disabled parser not offered; others remain

### TC4 — Parse normalized rows

- **Given** stored file and selected parser
- **When** parse executed
- **Then** normalized transaction records with source account ready for staging

### TC5 — Failure: corrupt file

- **Given** unsupported/corrupt file
- **When** upload/parse attempted
- **Then** clear error; no orphan staging rows; bad file not silently accepted

### TC6 — Edge: re-download

- **Given** previously uploaded file
- **When** user selects download
- **Then** exact retained file returned, matched to upload record

## Traceability

- **Use Case(s):** UC-ISP-001
- **Business Requirements:** BR-ISP-001, BR-ISP-010, BR-ISP-011, BR-ISP-013, BR-ISP-014, BR-ISP-015

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`
**Children:** _none_
**Requirements tested:** BR-ISP-001, BR-ISP-010, BR-ISP-011, BR-ISP-013, BR-ISP-014, BR-ISP-015

## Source & traceability

- **Derived from:** UC-ISP-001, BR-ISP-001, BR-ISP-010, BR-ISP-011, BR-ISP-013, BR-ISP-014, BR-ISP-015
- **Doc:** `UAT-ISP-001-bank-file-upload-parse-retain.md`
