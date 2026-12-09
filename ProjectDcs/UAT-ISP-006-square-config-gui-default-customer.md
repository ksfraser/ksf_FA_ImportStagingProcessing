# UAT-ISP-006 — Configure Square import preferences, use the configuration GUI, apply the default customer

@BABOK Related: UC-ISP-006, BR-ISP-005, BR-ISP-031, BR-ISP-036, BR-ISP-037
Status: Draft — not executed
Module: ksf_FA_ImportStagingProcessing

## Use Cases

- `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-006-configure-square-import.md`

## Objective

Prove Square config is stored in a prefs table, editable via GUI, and the configured default customer is applied during import/processing.

## Preconditions

- Prefs table installed and pre-seeded.
- Admin with Square configuration rights.
- FA customers include a designated default (0Cash).
- A Square CSV without customer info.

## Test Cases

### TC1 — Config persisted

- **Given** admin saves Square options
- **When** saved
- **Then** values written to prefs table and read back on reload

### TC2 — Config GUI view/edit

- **Given** config screen open
- **When** admin edits values
- **Then** all supported values shown/editable and saved with validation feedback

### TC3 — Default customer stored

- **Given** admin selects default (0Cash)
- **When** saved
- **Then** default customer id stored in prefs and shown current

### TC4 — Default applied when CSV blank

- **Given** CSV with blank customer name/id/reference and default set
- **When** imported/processed
- **Then** default customer used unless another is explicitly set

### TC5 — End-to-end import GUI

- **Given** valid Square CSVs and configured options
- **When** full import flow used
- **Then** load/review/edit/select customer/mark processed/generate records with links works

### TC6 — Failure: invalid customer or unauthorised

- **Given** invalid/inactive customer or user without rights
- **When** save attempted
- **Then** rejected with validation/permission error; previous default intact

## Traceability

- **Use Case(s):** UC-ISP-006
- **Business Requirements:** BR-ISP-005, BR-ISP-031, BR-ISP-036, BR-ISP-037

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-006-configure-square-import.md`
**Use Cases:** `ksf_FA_ImportStagingProcessing/ProjectDcs/UC-ISP-006-configure-square-import.md`
**Children:** _none_
**Requirements tested:** BR-ISP-005, BR-ISP-031, BR-ISP-036, BR-ISP-037

## Source & traceability

- **Derived from:** UC-ISP-006, BR-ISP-005, BR-ISP-031, BR-ISP-036, BR-ISP-037
- **Doc:** `UAT-ISP-006-square-config-gui-default-customer.md`
