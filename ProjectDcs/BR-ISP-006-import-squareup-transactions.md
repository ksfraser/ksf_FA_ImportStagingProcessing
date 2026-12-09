# BR-ISP-006 — Import SquareUp - Transactions

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0002358
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import SquareUp - Transactions

## Detail (from Mantis)

The items is a one item per line, including a Transaction ID and Payment ID.

Transactions is the list of payments. Also includes the transaction and payment IDs.



Load the CSV file.

Process the file into a staging table (1 for transaction, 1 for payments)

Have a display screen to approve the transaction (multiple at once?)

*Associate to known customers if file provides

*Allow to select a customer i.e. 0cash

*Batch process?

**Only 1 customer at a time so we don't have to update the staging to associate against a customer...

transfer transactions into Sales and Payments.

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-005-import-squareup-into-frontaccounting.md` ([#0002353](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2353))

**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/FR-ISP-005-001-import-squareup-into-frontaccounting-transactions-transactio.md` ([#0002363](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2363)), `ksf_FA_ImportStagingProcessing/ProjectDcs/FR-ISP-005-002-import-squareup-into-frontaccounting-transactions-items-stag.md` ([#0002368](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2368)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-007-import-transactions-from-squareup-into-frontaccounting-trans.md` ([#0002373](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2373)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-008-import-squareup-transactions-process-transactions-into-custo.md` ([#0002378](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2378)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-030-import-squareup-process-transactions.md` ([#0003023](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3023)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-032-import-squareup-generic-csv-parser.md` ([#0003043](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3043))

**Related:** _none_

## Source & traceability

- **Mantis:** [#0002358](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2358) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-006-import-squareup-transactions.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
