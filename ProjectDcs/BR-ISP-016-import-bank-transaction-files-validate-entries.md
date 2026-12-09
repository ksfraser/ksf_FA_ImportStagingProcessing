# BR-ISP-016 — Import Bank Transaction Files - Validate Entries

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0002713
Status: Imported (feedback / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import Bank Transaction Files - Validate Entries

## Detail (from Mantis)

We want to ensure that our bank data matches our GLs.



Have a routine that goes, and checks that the trans_type and Trans_no exist, and that the values match.

*We already have a GL matching routine



If they don't, flag the entry.

*Extending the matching routine, we could suggest possible matches.

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md` ([#0000683](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=683))

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0002713](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2713) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-016-import-bank-transaction-files-validate-entries.md`
- **Original Mantis status:** feedback / open

## Acceptance

_To be defined when this archived requirement is promoted._
