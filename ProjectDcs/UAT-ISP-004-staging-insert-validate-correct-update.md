# UAT-ISP-004 — Insert parsed bank transactions into staging, validate, correct irregularities, update rather than duplicate

@BABOK Related: UC-ISP-005, BR-ISP-012, BR-ISP-016, BR-ISP-027, BR-ISP-040, BR-ISP-041, FR-ISP-054-001
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-005-maintain-bank-staging-integrity.md`

## Objective

Prove parsed data is inserted into staging, validated against FA, corrected for known bank irregularities, and updated in place on re-import.

## Preconditions

- Parsed transactions from at least one bank file.
- Existing FA GL transactions/JEs for validation.
- Previously imported statement data.
- RBC/Simplii/CC irregularity samples.

## Test Cases

### TC1 — Insert parsed rows

- **Given** parsed bank rows
- **When** staging insertion runs
- **Then** one staging record per bank transaction with source/account/amount/date/import metadata

### TC2 — Validate against GL

- **Given** staged entries referencing trans_type/trans_no
- **When** validation runs
- **Then** matching records confirmed; missing/mismatched flagged

### TC3 — Re-import updates not duplicates

- **Given** file already imported
- **When** identical file imported again
- **Then** existing rows updated; no duplicate; no new statement id

### TC4 — Overlapping range partial update

- **Given** new file overlaps prior import
- **When** imported
- **Then** overlaps updated, new inserted; blank bankid/acctid filled

### TC5 — Data corrections applied

- **Given** RBC interest debit, CC payments as credits, Simplii promo interest debit
- **When** correction rules run
- **Then** entries corrected/flagged for correct sign/type

### TC6 — Edge: same txn id in two accounts

- **Given** two accounts share a transaction id
- **When** second file imported
- **Then** account ids distinguish records; no false merge

## Traceability

- **Use Case(s):** UC-ISP-005
- **Business Requirements:** BR-ISP-012, BR-ISP-016, BR-ISP-027, BR-ISP-040, BR-ISP-041
- **Functional Requirements:** FR-ISP-054-001

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-005-maintain-bank-staging-integrity.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-005-maintain-bank-staging-integrity.md`
**Children:** _none_
**Requirements tested:** BR-ISP-012, BR-ISP-016, BR-ISP-027, BR-ISP-040, BR-ISP-041, FR-ISP-054-001

## Source & traceability

- **Derived from:** UC-ISP-005, BR-ISP-012, BR-ISP-016, BR-ISP-027, BR-ISP-040, BR-ISP-041, FR-ISP-054-001
- **Doc:** `UAT-ISP-004-staging-insert-validate-correct-update.md`
