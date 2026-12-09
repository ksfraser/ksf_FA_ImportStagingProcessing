# UC-ISP-002 — Configure Bank Import Formats, Parsers and Account Mappings

@BABOK Related: BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-013, BR-ISP-014, BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024, BR-ISP-041, FR-ISP-001-001
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Import Administrator

## Goal

Configure available parsers, map file/bank formats to FA bank and GL/dimension accounts, and set bank-specific correction rules.

## Preconditions

- Module active; user holds the configuration security area.
- An FA bank account and GL account exist.
- Parser plugin directories are readable.

## Main Flow

1. Administrator opens Bank Import Configuration.
2. System auto-detects parser plugins and lists them; new parsers are enabled by default.
3. Administrator enables/disables parsers per bank/file used.
4. Administrator maps each source to an FA bank account (OFX bankid/acctid, QIF account, GC/CSV definition) and default GL/DIM1/DIM2.
5. Administrator configures multi-account OFX behaviour and default-account override.
6. Administrator configures bank-specific correction rules (ATB, CIBC, MANU, RBC, Simplii, PCMC; RBC interest debits, CC payments as credits, Simplii promo interest as debits).
7. Administrator saves to module preferences.
8. Optionally tests a parser against a sample and previews mapping.

## Alternate / Exception Flows

- A1 Parser plugin missing/broken: marked unavailable, others usable.
- A2 No mapping for detected bank: import needs a default account; unmatched rows held/flagged.
- A3 Invalid/conflicting values: save blocked with error.
- A4 Config changed while rows staged: existing rows not rewritten; applies to new imports.
- A5 Unauthorised configuration attempt: denied.

## Requirements Covered

- BR-ISP-003
- BR-ISP-004
- BR-ISP-009
- BR-ISP-013
- BR-ISP-014
- BR-ISP-017
- BR-ISP-018
- BR-ISP-019
- BR-ISP-020
- BR-ISP-021
- BR-ISP-022
- BR-ISP-023
- BR-ISP-024
- BR-ISP-041
- FR-ISP-001-001

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-002-bank-format-parsers.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-003-per-bank-ofx-and-multi-account.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-002-bank-format-parsers.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-003-per-bank-ofx-and-multi-account.md`

## Source & traceability

- **Derived from:** BR-ISP-003, BR-ISP-004, BR-ISP-009, BR-ISP-013, BR-ISP-014, BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024, BR-ISP-041, FR-ISP-001-001
- **Doc:** `UC-ISP-002-configure-bank-import.md`
