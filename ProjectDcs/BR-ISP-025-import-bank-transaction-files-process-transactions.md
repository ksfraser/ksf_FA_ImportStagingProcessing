# BR-ISP-025 — Import Bank Transaction Files - Process Transactions

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0002928
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import Bank Transaction Files - Process Transactions

## Detail (from Mantis)

Once the transactions are imported into our staging table, we need to process them. We don't automatically create JEs for them as they could match existing transactions

*e.g. A customer payment that has been recorded is now matching the bank transaction imported.

*e.g. we've run a manual Quick Entry because we were filing receipts before the associated bank transactions had been imported.



Have a gui that displays the transaction details

*List details

*Have options (Partners) - Supplier/Customer/QE/Bank Transfer/Manual Settlement/MATCH

*Have actions (options) - Walmart/KSF/Groceries/ATB/../..

*Display potential matches. Include Journal Number so that we can "match"

*Display a "Process" button.

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-001-import-bank-transaction-files.md` ([#0000683](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=683))

**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-026-import-bank-transaction-files-process-transactions-suggest-a.md` ([#0002933](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2933)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-028-breq-import-bank-proc-trans-payment-transfer-from.md` ([#0002963](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2963)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-029-import-bank-transaction-files-process-transactions-customer.md` ([#0003018](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3018)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-045-import-bank-transaction-files-process-transactions-ui-filter.md` ([#0003188](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3188))

**Related:** _none_

## Source & traceability

- **Mantis:** [#0002928](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2928) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-025-import-bank-transaction-files-process-transactions.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
