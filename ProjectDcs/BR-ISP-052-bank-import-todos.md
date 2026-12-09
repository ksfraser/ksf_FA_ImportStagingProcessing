# BR-ISP-052 — Bank Import TODOs

@BABOK Related: BABOK 7.2 (Requirements Analysis) — imported from Mantis #0003278
Status: Imported (new / open) — needs review
Module: ksf_FA_ImportStagingProcessing

## Business Requirement

Bank Import TODOs

## Detail (from Mantis)

//TODO:

// Audit routine to ensure that all processed entries match what they are allocated to

// For example if an entry says it matches JE XXX, ensure that the dates are close, and the amount is exact.

//TODO:

// Audit that no 2 transactions point to the same type+number. 

// i.e. recurring payments aren't matched to the same payment.

// During the insert/update we should make sure this dupe doesn't pre-exist before doing the update.

//TODO:

// Make sure that all Processing (i.e. bi_transactions is having status set to 1) triggers a reload/re-search

//TODO:

// Ensure pre_dbwrite and post_dbwrite are called on all updates so that other modules can also be triggered

// Using the built in FA routines probably does this. If we have any non FA db writes we need to add them there.

//TODO:

// (INT01) Craft the ability to write to other sets of books held in a separate FA company

// This would probably be best through an API (REST/SOAP). Does the SLIM API already write where we need to?

// We would need a config to set up a target set of books 

// URL, username, password (or OAUTH tokens)

// We would need granular matching. We don't want to replicate all transactions to a second set

// e.g. deposits into CIBC account from Square Up is most likely FHS related. We have a history in partner data for this BT.

// e.g. using the QE for FHS expense/reimbursement should try to match entries for date/amount in the FHS books and if not there create.

// e.g. Marcia's CM payments or commissions should match/create entries in that specific set of books from our household books.

//TODO:

// (INT02) Is there a way to trap on GL Accounts being created and propogate those between sets of books?

// I use the account codes that appear on the CRA T1 for easy matching for business expenses. If I create a code in one set of books chances are it needs to be in ALL business sets of books

// REST/SOAP?

// reuse the config from INT01 above

// pre-create check that the other sets of books don't already have this code.

//TODO:

// (INT03) creation of bank accounts across multiple sets of books

// We would need to be able to select which sets of books to propogate the creation. 

// reuse the config from INT01 above

// Have a 1 stop creation of a new bank account AND related GL account.

// Integrate with INT02 to propogate. Would need pre-create checking of the other accounts to ensure the Bank Account and GL code aren't already in use.

## Relationships

**Parent:** _none (root requirement)_

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0003278](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3278) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `BR-ISP-052-bank-import-todos.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived requirement is promoted._
