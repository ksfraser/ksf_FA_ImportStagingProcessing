# UAT-ISP-002 — Parse CSV, QIF, QFX/OFX, and GnuCash bank file formats

@BABOK Related: UC-ISP-001, UC-ISP-002, BR-ISP-002, BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-017, FR-ISP-001-001
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`
- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-002-configure-bank-import.md`

## Objective

Demonstrate each supported bank format parses correctly, including the GnuCash 4 export change, using the OFX library where required.

## Preconditions

- CSV/QIF/QFX-OFX/GnuCash4 samples available.
- asgrim/ofxparser installed and autoloadable.
- GC preprocessing migrated to a DB table.
- Source-to-GL/DIM mapping configured.

## Test Cases

### TC1 — CSV header mapping

- **Given** CSV with header row
- **When** CSV parser runs
- **Then** headers mapped to columns; each row becomes a normalized record

### TC2 — QIF import

- **Given** valid QIF file
- **When** QIF parser runs
- **Then** account and transactions extracted and normalized

### TC3 — QFX/OFX via library

- **Given** valid QFX/OFX and library installed
- **When** OFX parser runs
- **Then** transactions parsed via asgrim/ofxparser incl. account ids

### TC4 — GnuCash 4 format

- **Given** GnuCash 4 export in changed layout
- **When** GC parser runs with DB config
- **Then** expected transactions parsed; old assumptions do not break import

### TC5 — Failure: malformed OFX

- **Given** truncated/malformed QFX/OFX
- **When** parser invoked
- **Then** fails with diagnostic; no partial staging rows/statement committed

### TC6 — Edge: unknown CSV headers

- **Given** CSV with unknown layout
- **When** import attempted
- **Then** explicit header mapping offered or clear rejection; no silent mis-map

## Traceability

- **Use Case(s):** UC-ISP-001, UC-ISP-002
- **Business Requirements:** BR-ISP-002, BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-017
- **Functional Requirements:** FR-ISP-001-001

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-002-configure-bank-import.md`
**Children:** _none_
**Requirements tested:** BR-ISP-002, BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-017, FR-ISP-001-001

## Source & traceability

- **Derived from:** UC-ISP-001, UC-ISP-002, BR-ISP-002, BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-017, FR-ISP-001-001
- **Doc:** `UAT-ISP-002-bank-format-parsers.md`
