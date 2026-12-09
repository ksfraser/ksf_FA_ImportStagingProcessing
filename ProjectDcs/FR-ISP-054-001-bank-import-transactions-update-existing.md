# FR-ISP-054-001 — Bank Import - Transactions - Update existing

@BABOK Related: (standalone import — no BR ancestor) — imported from Mantis #0003088
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Requirement

Bank Import - Transactions - Update existing

## Detail (from Mantis)

When a transaction is being loaded a second time, update data.



We could be re-loading the same data file, or we could have a more date-range inclusive upload that presents the transaction a second time.



It looked like a new statement ID was being created. It also looks like things like bankid, acctid, etc are not being updated. I think the ->update is not being run (need to check import_statements.php).



Need to determine how to determine true duplicate upload vs similar looking. Manulife used the same transactionID for Interest Deposit in 2 of our accounts, and of course the acctid, intu_bid are new fields so blank, therefore no match.

## Relationships

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-012-import-bank-transaction-files-insert-transactions.md` ([#0002693](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2693))

## Source & traceability

- **Mantis:** [#0003088](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3088) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `FR-ISP-054-001-bank-import-transactions-update-existing.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
