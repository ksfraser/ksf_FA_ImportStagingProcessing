# BR-ISP-050 — Import SquareUp - Transactions - Process Transactions - Customer - DB

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0003258
Status: Historical (resolved / fixed) — imported from archive
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Import SquareUp - Transactions - Process Transactions - Customer - DB

## Detail (from Mantis)

We need to either match against an existing customer, or create a new customer IF square has data on the customer.



In the Square CSV there is either a blank field for customer name, customer id, customer reference or there is a name and ID, maybe reference.



We need a table to have the match data. To have it be generic:

*ID

*External_SALES_type (i.e. Square, Woocommerce, SuiteCRM, etc)

*foriegn_key table name

*foriegn_key ID

*external customer name

*external customer ID

*FA Account ID

*FA CRM PERSON ID

## Relationships

**Parent:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-048-import-squareup-transactions-process-transactions-customer.md` ([#0003248](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3248))

**Children:** _none_

**Related:** `ksf_FA_ImportStagingProcessing/ProjectDcs/BR-ISP-049-import-squareup-transactions-process-transactions-customer-g.md` ([#0003253](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3253))

## Source & traceability

- **Mantis:** [#0003258](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3258) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-050-import-squareup-transactions-process-transactions-customer-d.md`
- **Original Mantis status:** resolved / fixed

## Acceptance

_To be defined when this archived requirement is promoted._
