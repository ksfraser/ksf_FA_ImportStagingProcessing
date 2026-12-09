# UAT-ISP-003 — Import ATB, CIBC, MANU, RBC, Simplii and PCMC OFX files, including multi-account files

@BABOK Related: UC-ISP-001, UC-ISP-002, BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`
- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-002-configure-bank-import.md`

## Objective

Prove each named bank OFX/QFX profile imports correctly and a multi-account OFX is split and associated using OFX bankid/accountid.

## Preconditions

- Sample OFX/QFX for ATB, CIBC, MANU, RBC, Simplii, PCMC.
- Default account associations configured.
- A multi-account OFX available.

## Test Cases

### TC1 — ATB MC import

- **Given** ATB MasterCard OFX
- **When** imported with ATB profile
- **Then** ATB transactions staged under configured ATB account

### TC2 — CIBC debit/savings and credit

- **Given** CIBC savings/debit and credit OFX
- **When** imported
- **Then** both account types recognized and staged with correct source

### TC3 — MANU import

- **Given** Manulife savings/debit OFX
- **When** imported
- **Then** staged correctly incl. ids reused across accounts

### TC4 — RBC debit and credit

- **Given** RBC savings/debit and credit OFX
- **When** imported
- **Then** both staged; RBC irregularities preserved for correction

### TC5 — Simplii and PCMC profiles

- **Given** Simplii OFX and PCMC credit OFX
- **When** imported
- **Then** each staged under the correct account

### TC6 — Edge: multi-account and unknown bankids

- **Given** one OFX with multiple accounts
- **When** imported
- **Then** split per OFX account data; OFX data overrides default; unknown ids flagged, not mis-assigned

## Traceability

- **Use Case(s):** UC-ISP-001, UC-ISP-002
- **Business Requirements:** BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-001-import-stage-bank-transactions.md`, `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-002-configure-bank-import.md`
**Children:** _none_
**Requirements tested:** BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024

## Source & traceability

- **Derived from:** UC-ISP-001, UC-ISP-002, BR-ISP-017, BR-ISP-018, BR-ISP-019, BR-ISP-020, BR-ISP-021, BR-ISP-022, BR-ISP-023, BR-ISP-024
- **Doc:** `UAT-ISP-003-per-bank-ofx-and-multi-account.md`
