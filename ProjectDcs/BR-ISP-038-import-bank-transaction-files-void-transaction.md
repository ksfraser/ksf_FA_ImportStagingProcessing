# BR-ISP-038 — Import Bank Transaction Files - Void Transaction

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0003093
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import Bank Transaction Files - Void Transaction

## Detail (from Mantis)

When a linked (i.e. generated/created) transaction is voided, the related records need to be reset.



Similarly, when a MATCHED transaction is voided, the records need to be reset.



FrontAccounting calls prevoid_db and postvoid_db routines. HOOKS should be able to trap this. Also, our classes should really be able to trap this. Or maybe HOOKS needs to then call our classes?

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md` ([#0000683](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=683))

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0003093](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3093) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-038-import-bank-transaction-files-void-transaction.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
