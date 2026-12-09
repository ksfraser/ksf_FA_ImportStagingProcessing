# UAT-ISP-007 — Load Square CSV schemas and parse transactions/items via generic and specialized parsers

@BABOK Related: UC-ISP-007, BR-ISP-006, BR-ISP-007, BR-ISP-032, BR-ISP-033, BR-ISP-034, BR-ISP-035
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`

## Objective

Prove the load screen selects the correct schema, the generic parser yields associative arrays, specialized parsers override correctly, and the parser list is dynamic.

## Preconditions

- Square transactions/items/customers CSV samples.
- Parser classes present in the plugin dir.
- Generic parser base class installed.

## Test Cases

### TC1 — Schema selection/auto-detect

- **Given** Square CSV load screen
- **When** schema selected or header auto-detect
- **Then** chosen schema used and correct file type processed

### TC2 — Generic parser arrays

- **Given** Square CSV
- **When** generic parser invoked
- **Then** rows returned as associative arrays keyed by header mapping

### TC3 — Transactions parser override

- **Given** Square Transactions CSV
- **When** transactions parser runs
- **Then** overrides generic mapping; emits transaction records for the staging model

### TC4 — Items parser override

- **Given** Square Items CSV
- **When** items parser runs
- **Then** overrides generic mapping; emits item records for the staging model

### TC5 — Dynamic parser list

- **Given** multiple parser classes present
- **When** parser list requested
- **Then** available parsers discovered/listed without hard-coded enumeration

### TC6 — Failure: wrong schema/missing column

- **Given** wrong schema or mandatory column missing
- **When** parsing attempted
- **Then** clear error; no partial staging; unregistered parsers not selectable

## Traceability

- **Use Case(s):** UC-ISP-007
- **Business Requirements:** BR-ISP-006, BR-ISP-007, BR-ISP-032, BR-ISP-033, BR-ISP-034, BR-ISP-035

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-007-import-square-staging.md`
**Children:** _none_
**Requirements tested:** BR-ISP-006, BR-ISP-007, BR-ISP-032, BR-ISP-033, BR-ISP-034, BR-ISP-035

## Source & traceability

- **Derived from:** UC-ISP-007, BR-ISP-006, BR-ISP-007, BR-ISP-032, BR-ISP-033, BR-ISP-034, BR-ISP-035
- **Doc:** `UAT-ISP-007-square-csv-parser-and-registry.md`
