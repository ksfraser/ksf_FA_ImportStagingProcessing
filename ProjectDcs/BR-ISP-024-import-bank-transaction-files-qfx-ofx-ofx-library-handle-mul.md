# BR-ISP-024 — Import Bank Transaction Files - QFX/OFX - OFX Library - Handle multiple accounts within 1 OFX

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0002923
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import Bank Transaction Files - QFX/OFX - OFX Library - Handle multiple accounts within 1 OFX

## Detail (from Mantis)

Most banks will send "ALL" accounts within one OFX.



As written, the importer doesn't handle mutiple. Part of it is we select which band account to associate the transactions to.



The OFX standard has a "bankid" and "accountid" tags. Need to check to see if ALL banks use these, otherwise still need the selector for which account to associate to as default. 



Let OFX specified bank data overwrite the default.

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-017-import-bank-transaction-files-qfx-ofx-ofx-library.md` ([#0002738](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2738))

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0002923](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2923) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-024-import-bank-transaction-files-qfx-ofx-ofx-library-handle-mul.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
