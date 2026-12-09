# UC-ISP-006 — Configure Square Import Preferences and Parser Registry

@BABOK Related: BR-ISP-031, BR-ISP-035, BR-ISP-036, BR-ISP-037
Status: Draft (derived from BR/FR)
Module: ksf_FA_ImportStagingProcessing

## Primary Actor

Import Administrator

## Goal

Maintain Square import preferences, the default customer and the dynamically discovered parser list so Square CSVs stage and process consistently.

## Preconditions

- Module active; user holds Square configuration security.
- FA customer/location/dimension data available.
- Square parser classes/plugins present.

## Main Flow

1. Administrator opens Square Import Configuration GUI.
2. System loads preferences: default customer, invoice-match day tolerance, rounding tolerance, default location, DIM1/DIM2.
3. Administrator selects the default customer (e.g. 0Cash) used when a CSV has no customer.
4. System dynamically generates the available Square parser list (transactions/items/payments/customers).
5. Administrator enables/disables parsers and confirms each schema.
6. Administrator saves; preferences immediately available to Square import models.
7. Optionally previews parser list and default-customer effect with a sample CSV.

## Alternate / Exception Flows

- A1 No default customer: processing blocked/warned until set.
- A2 Selected customer missing/inactive: save blocked with error.
- A3 Parser class missing/fails discovery: omitted, others usable.
- A4 Non-administrator attempts config: denied.
- A5 Config changed after staging: existing rows keep values; new imports use new settings.

## Requirements Covered

- BR-ISP-031
- BR-ISP-035
- BR-ISP-036
- BR-ISP-037

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-005-import-squareup-into-frontaccounting.md`
**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-006-square-config-gui-default-customer.md`
**Related:** _none_
**Tests:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UAT-ISP-006-square-config-gui-default-customer.md`

## Source & traceability

- **Derived from:** BR-ISP-031, BR-ISP-035, BR-ISP-036, BR-ISP-037
- **Doc:** `UC-ISP-006-configure-square-import.md`
