# BR-ISP-048 — Import SquareUp - Transactions - Process Transactions - Customer

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0003248
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import SquareUp - Transactions - Process Transactions - Customer

## Detail (from Mantis)

We need to either match against an existing customer, or create a new customer IF square has data on the customer.

*If Square gives us a name and ID, match against the ID/Name if we've created before

**Need to be able to store a relationship between Square Customer ID and FA crm person.

***When we get around to Woo, we probablye need the same. Can this be a generic _external_cust_match table?

*If we can't match for having matched/created before, provide a way to either

**Match against an existing

***Must list possible matches

**Create a new customer

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-008-import-squareup-transactions-process-transactions-into-custo.md` ([#0002378](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2378))

**Children:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-049-import-squareup-transactions-process-transactions-customer-g.md` ([#0003253](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3253)), `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-050-import-squareup-transactions-process-transactions-customer-d.md` ([#0003258](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3258))

**Related:** _none_

## Source & traceability

- **Mantis:** [#0003248](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3248) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-048-import-squareup-transactions-process-transactions-customer.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
