# MANTIS-IMPORT — Imported Mantis items for ksf_FA_ImportStagingProcessing

**Repo:** `ksf_FA_ImportStagingProcessing`  
**Source:** Mantis — https://fhsws002.ksfraser.com/infra/software-devel/mantis/  
**Source project(s):** Frontaccounting  
**Imported:** 2026-12-08 by opencode  
**Items:** 65 total (54 active, 11 resolved historical) — Business Requirement 52, Functional Requirement 9, Defect 4

> **Import log, not a spec.** Each entry preserves the original Mantis id for traceability (source of truth). Items may be stale and/or superseded by newer requirements or code — verify before implementing, then mint a formal `BR-/FR-/UT-` doc (see AGENTS_ARCH.md) and link it back here.

**Legend:** BR=Business Requirement · FR=Functional Requirement · IDEA=idea/proposal · BUG=defect · HOWTO=developer note · UT/FT/AT=tests · MOD=module/architecture.  
**Disposition:** *Active* = needs assessment · *Historical* = resolved in Mantis · *Already documented* = existing ProjectDcs file(s) cover it.

## Business Requirements

### Mantis #0000683 — Import Bank Transaction Files
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000683 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=683
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files


### Mantis #0000688 — Import Bank Transaction Files - CSV
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000688 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=688
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files
> 
> CSV - assume header row.
> 
> Match labels in header row to destination columns.
> 
> Could require a config screen.
> 
> Can we auto detect source, or do we select from a dropdown choosing which header definition?


### Mantis #0000693 — Import Bank Transaction Files - QFX/OFX
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000693 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=693
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files
> 
> Read QFX/OFX files and import them
> 
> The QFX/OFX format(s) are fairly standardized. QFX files tell us which account, so we need a config screen to set the match.
> 
> Will need another config to match sources of transactions against the GL/DIM1/DIM2 similar to my gnu preprocessor


### Mantis #0000698 — Import Bank Transaction Files - GC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000698 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=698
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files
> 
> Import the Gnucash CSV files.
> 
> Use the Preprocess that already exists.
> 
> Move the config file into a database table. - reuse for the QFX processing.


### Mantis #0002353 — [BReq] Import SquareUp into FrontAccounting
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002353 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2353
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Square will generate CSVs for 
> 
> Transactions: Items, and Transactions.
> 
> Customers: Customers, Feedback
> 
> Items: Library,
> 
> Shifts: Shifts, Labor Costs


### Mantis #0002358 — [BReq] Import SquareUp - Transactions
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002358 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2358
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> The items is a one item per line, including a Transaction ID and Payment ID.
> 
> Transactions is the list of payments. Also includes the transaction and payment IDs.
> 
> Load the CSV file.
> 
> Process the file into a staging table (1 for transaction, 1 for payments)
> 
> Have a display screen to approve the transaction (multiple at once?)
> 
> *Associate to known customers if file provides
> 
> *Allow to select a customer i.e. 0cash
> 
> *Batch process?
> 
> **Only 1 customer at a time so we don't have to update the staging to associate against a customer...
> 
> transfer transactions into Sales and Payments.


### Mantis #0002373 — [BReq] Import transactions from SquareUp into FrontAccounting - Transactions - Load Screen
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002373 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2373
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a screen to select and load a CSV.
> 
> There are multiple file formats we can load (transaction, payment, customers, etc). Have a selector for which schema to process.
> 
> We could also try to have an AUTO parsing the header to match.


### Mantis #0002378 — [BReq] Import SquareUp - Transactions - Process Transactions into Customers, Invoices, Payments
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002378 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2378
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Display transactions that are in the staging table.
> 
> Have the ability to select which customer the transaction belongs to.
> 
> *Default to 0Cash Customer.
> 
> Have the ability to select multiple transactions to batch process. Still retain each transaction separately; We want the Invoices and Payments to be easily traceable...


### Mantis #0002543 — Import Bank Transaction Files - QIF
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002543 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2543
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files
> 
> Read QIF files and import them
> 
> The QFIF format is Quicken's. QIF files tell us which account, so we need a config screen to set the match?
> 
> Will need another config to match sources of transactions against the GL/DIM1/DIM2 similar to my gnu preprocessor


### Mantis #0002683 — [BReq] Import Bank Transaction Files - Upload File
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0002683 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2683
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Upload the file to be parsed.


### Mantis #0002688 — [BReq] Import Bank Transaction Files - Parse uploaded Data
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002688 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2688
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Parse the file.


### Mantis #0002693 — [BReq] Import Bank Transaction Files - Insert Transactions
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002693 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2693
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Take the data from the Parser, and insert into staging table


### Mantis #0002698 — [BReq] Import Bank Transaction Files - Config - Parsers
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002698 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2698
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a config option to select which parsers are shown.
> 
> Each user would have a different set they need based upon what banks they use.


### Mantis #0002703 — [BReq] Import Bank Transaction Files - Parsers - Auto detect existence
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002703 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2703
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a plugins/modules directory where parsers are automatically recognized.
> 
> Have the parser enabled by default. That way if the Config BReq (2698) isn't developed it still works.


### Mantis #0002708 — [BReq] Import Bank Transaction Files - Upload File - Store File
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0002708 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2708
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Retain the uploaded file so that it can be examined.
> 
> We can attached documents to various transactions in FA. Re-use/clone that facility to retain the uploaded bank file.
> 
> *Create a new table to record the upload details
> 
> **file name
> 
> **upload date
> 
> **upload user
> 
> **Related Statement(s)
> 
> Have a screen listing the uploaded bank files
> 
> *Be able to download the file


### Mantis #0002713 — Import Bank Transaction Files - Validate Entries
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0002713 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2713
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> We want to ensure that our bank data matches our GLs.
> 
> Have a routine that goes, and checks that the trans_type and Trans_no exist, and that the values match.
> 
> *We already have a GL matching routine
> 
> If they don't, flag the entry.
> 
> *Extending the matching routine, we could suggest possible matches.


### Mantis #0002738 — Import Bank Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002738 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2738
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> bank_import has been extended to parse OFX files. Uses asgrim/ofxparser


### Mantis #0002778 — Import ATB Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: reopened
- **Source:** mantis #0002778 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2778
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import ATB MC


### Mantis #0002783 — Import CIBC Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002783 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2783
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Import CIBC DEBIT (Savings) and CREDIT accounts


### Mantis #0002788 — Import MANU Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002788 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2788
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Import Manulife DEBIT (Savings) accounts


### Mantis #0002793 — Import RBC Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002793 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2793
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Import RBC DEBIT (Savings) accounts and CREDIT accounts


### Mantis #0002798 — Import SIMPLII Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0002798 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2798
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import SIMPLII DEBIT (Savings) accounts and CREDIT accounts


### Mantis #0002803 — Import PCMC Transaction Files - QFX/OFX - OFX Library
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002803 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2803
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Import PC Mastercard CREDIT accounts


### Mantis #0002923 — [BReq] Import Bank Transaction Files - QFX/OFX - OFX Library - Handle multiple accounts within 1 OFX
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002923 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2923
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Most banks will send "ALL" accounts within one OFX.
> 
> As written, the importer doesn't handle mutiple. Part of it is we select which band account to associate the transactions to.
> 
> The OFX standard has a "bankid" and "accountid" tags. Need to check to see if ALL banks use these, otherwise still need the selector for which account to associate to as default. 
> 
> Let OFX specified bank data overwrite the default.


### Mantis #0002928 — Import Bank Transaction Files - Process Transactions
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002928 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2928
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Once the transactions are imported into our staging table, we need to process them. We don't automatically create JEs for them as they could match existing transactions
> 
> *e.g. A customer payment that has been recorded is now matching the bank transaction imported.
> 
> *e.g. we've run a manual Quick Entry because we were filing receipts before the associated bank transactions had been imported.
> 
> Have a gui that displays the transaction details
> 
> *List details
> 
> *Have options (Partners) - Supplier/Customer/QE/Bank Transfer/Manual Settlement/MATCH
> 
> *Have actions (options) - Walmart/KSF/Groceries/ATB/../..
> 
> *Display potential matches. Include Journal Number so that we can "match"
> 
> *Display a "Process" button.


### Mantis #0002933 — Import Bank Transaction Files - Process Transactions - Suggest Action
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002933 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2933
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> After we've created a transaction (e.g. Walmart becomes groceries) we could "suggest" the appropriate partner and option.
> 
> This requires that we record what we used when we manually created each transaction.


### Mantis #0002948 — Import Bank Transaction Files - Update instead of Insert
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002948 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2948
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> If we re-import a file, all of the transactions should already exist.
> 
> If we import a file that overlaps the date range of a different already imported file, some of the transactions should exist.
> 
> Update the transactions instead of re-insert.


### Mantis #0002963 — [BReq[ Import Bank - Proc Trans - Payment TRANSFER FROM
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002963 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2963
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> When we are processing transactions, the one label for counter account is showing TRANSFER FROM. When this is a payment from our account to the other, it should show TRANSFER TO.
> 
> Logic needed for the label depending on CREDIT/DEBIT.


### Mantis #0003018 — [BReq] Import Bank Transaction Files - Process Transactions - Customer Payment
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003018 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3018
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> When choosing a customer to associate a payment against, select:
> 
> *Customer
> 
> *Branch
> 
> *Invoice 
> 
> The payment could be a bulk payment, so we should be able to apply against a range. 
> 
> Allocate the payment to 0, 1 or more invoices as selected.
> 
> http://fhsws002.ksfraser.com/infra/accounting/sales/allocations/customer_allocation_main.php
> 
> http://fhsws002.ksfraser.com/infra/accounting/sales/customer_payments.php?


### Mantis #0003023 — [BReq] Import SquareUp - Process Transactions
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003023 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3023
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Process the staging table.
> 
> *Each transaction becomes a new invoice
> 
> *Each payment becomes a new customer payment.
> 
> *Will need to match or create customers if Square provided us customer info


### Mantis #0003033 — [BReq] Import SquareUp into FrontAccounting - CONFIG
- **Type:** Business Requirement (BR)
- **Mantis status:** analyzed / resolution: open
- **Source:** mantis #0003033 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3033
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a _prefs table to store config values.
> 
> Will need a GUI to alter those values.
> 
> *My framework provides the table and gui, just need to call it.


### Mantis #0003043 — [BReq] Import SquareUp - Generic CSV Parser
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003043 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3043
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Have a generic CSV parser that is called to open, and process the CSV into an associated array.
> 
> Each file type and associated staging table needs a parser to config the generic.


### Mantis #0003048 — [BReq] Import SquareUp - CSV Parser - Transactions
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003048 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3048
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Have a Parser Class that overrides the generic to process the TRANSACTIONS CSV.
> 
> The processed CSV will be made into an assoc array that the model class can then insert.


### Mantis #0003053 — [BReq] Import SquareUp - CSV Parser - ITEMS
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003053 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3053
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Have a Parser Class that overrides the generic to process the ITEMS CSV.
> 
> The processed CSV will be made into an assoc array that the model class can then insert.


### Mantis #0003058 — [BReq] Import SquareUp - CSV Parser - List of Parser`
- **Type:** Business Requirement (BR)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0003058 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3058
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Dynamically generate the list of parsers available.
> 
> See the modules from my eventloop framework for detecting and listing.


### Mantis #0003063 — [BReq] Import SquareUp into FrontAccounting - CONFIG - default customer
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003063 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3063
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a GUI to set configuration values - Default Customer.
> 
> In our case, we sell to 0Cash if we don't know who the customer is. 
> 
> Have a way to select which customer is our default customer. Store in the PREFS for this module.
> 
> Alter the import MODELS to use the default customer (on insert) unless the value is otherwise set.


### Mantis #0003083 — [BReq] Import SquareUp into FrontAccounting - GUI
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003083 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3083
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Need a GUI for the entire IMPORT process
> 
> *Config of variables and options
> 
> *Import CSV files
> 
> *Review and Edit details before importing.
> 
> *Selecting customers for specific transactions
> 
> *Marking/Unmarking transactions as processed.
> 
> *Launch the generation of the Customer/Invoice/Payment details
> 
> **Links so we can review the resulting records


### Mantis #0003093 — [BReq] Import Bank Transaction Files - Void Transaction
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003093 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3093
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> When a linked (i.e. generated/created) transaction is voided, the related records need to be reset.
> 
> Similarly, when a MATCHED transaction is voided, the records need to be reset.
> 
> FrontAccounting calls prevoid_db and postvoid_db routines. HOOKS should be able to trap this. Also, our classes should really be able to trap this. Or maybe HOOKS needs to then call our classes?


### Mantis #0003148 — Import Bank Transaction Files - Process Transactions - Suggest Action - Payment MBC / Payment MBC
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003148 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3148
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Payment MBC will almost always be from Marcia's account.


### Mantis #0003153 — Import Bank Transaction Files - Insert Into Staging
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003153 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3153
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files


### Mantis #0003158 — Import Bank Transaction Files - Insert Into Staging - Data Correction
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003158 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3158
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Import various bank transaction files.
> 
> Various Banks send the data with irregularities. For example, RBC sends Interest Earned as a Debit.
> 
> CC Payments are coming through as Credits, but should be matched to Bank Transfers.
> 
> SIMPLII Promotional Interest came through as a DEBIT.


### Mantis #0003163 — Import Bank Transaction Files - Process Transactions - Suggest Action - Transfer From XXXXXXXX
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003163 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3163
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Transfer From are MBC account to account. These should match.


### Mantis #0003178 — Import Bank Transaction Files - Insert Into Staging - Data Correction - SIMPLII
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0003178 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3178
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Various Banks send the data with irregularities. For example, RBC sends Interest Earned as a Debit.
> 
> SIMPLII Promotional Interest came through as a DEBIT.


### Mantis #0003183 — Import Bank Transaction Files - Process Transactions - Suggest Action - Automatch Transfers
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003183 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3183
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Auto match transactions when it is a bank transfer.
> 
> CIBC Savings <> HISA has the same INTERNET TRANSFER message (see Additional Information).
> 
> Manulife payments should be able to match to Credit Cards by dollar and dates.
> 
> This should probably be a "plugin" so that various matching sets can be each turned on and off.


### Mantis #0003188 — Import Bank Transaction Files - Process Transactions - UI Filters
- **Type:** Business Requirement (BR)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0003188 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3188
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have ways to filter the results shown on screen.
> 
> Already Existing:
> 
> *Start / End Date
> 
> *Settled / Unsettled.
> 
> Add
> 
> *By Bank account


### Mantis #0003238 — [BReq] Import SquareUp - Transactions - CONFIG Default Customer
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003238 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3238
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Have a config value that designates the default customer for when the CSV doesn't have a customer.
> 
> *Square only has a customer on web based purchases.


### Mantis #0003243 — [BReq] Import SquareUp into FrontAccounting - CONFIG GUI
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003243 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3243
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a GUI to set configuration values.


### Mantis #0003248 — [BReq] Import SquareUp - Transactions - Process Transactions - Customer
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003248 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3248
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> We need to either match against an existing customer, or create a new customer IF square has data on the customer.
> 
> *If Square gives us a name and ID, match against the ID/Name if we've created before
> 
> **Need to be able to store a relationship between Square Customer ID and FA crm person.
> 
> ***When we get around to Woo, we probablye need the same. Can this be a generic _external_cust_match table?
> 
> *If we can't match for having matched/created before, provide a way to either
> 
> **Match against an existing
> 
> ***Must list possible matches
> 
> **Create a new customer


### Mantis #0003253 — [BReq] Import SquareUp - Transactions - Process Transactions - Customer - GUI
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003253 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3253
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> We need to either match against an existing customer, or create a new customer IF square has data on the customer.
> 
> *If Square gives us a name and ID, match against the ID/Name if we've created before
> 
> **Need to be able to store a relationship between Square Customer ID and FA crm person.
> 
> ***When we get around to Woo, we probablye need the same. Can this be a generic _external_cust_match table?
> 
> *If we can't match for having matched/created before, provide a way to either
> 
> **Match against an existing
> 
> ***Must list possible matches
> 
> **Create a new customer


### Mantis #0003258 — [BReq] Import SquareUp - Transactions - Process Transactions - Customer - DB
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003258 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3258
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> We need to either match against an existing customer, or create a new customer IF square has data on the customer.
> 
> In the Square CSV there is either a blank field for customer name, customer id, customer reference or there is a name and ID, maybe reference.
> 
> We need a table to have the match data. To have it be generic:
> 
> *ID
> 
> *External_SALES_type (i.e. Square, Woocommerce, SuiteCRM, etc)
> 
> *foriegn_key table name
> 
> *foriegn_key ID
> 
> *external customer name
> 
> *external customer ID
> 
> *FA Account ID
> 
> *FA CRM PERSON ID


### Mantis #0003263 — [BReq] Import SquareUp - Process Transactions - RETURNS
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003263 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3263
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Process the staging table.
> 
> *returns show a negative number for quantity and dollars, etc.


### Mantis #0003278 — Bank Import TODOs
- **Type:** Business Requirement (BR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003278 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3278
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> //TODO:
> 
> // Audit routine to ensure that all processed entries match what they are allocated to
> 
> // For example if an entry says it matches JE XXX, ensure that the dates are close, and the amount is exact.
> 
> //TODO:
> 
> // Audit that no 2 transactions point to the same type+number. 
> 
> // i.e. recurring payments aren't matched to the same payment.
> 
> // During the insert/update we should make sure this dupe doesn't pre-exist before doing the update.
> 
> //TODO:
> 
> // Make sure that all Processing (i.e. bi_transactions is having status set to 1) triggers a reload/re-search
> 
> //TODO:
> 
> // Ensure pre_dbwrite and post_dbwrite are called on all updates so that other modules can also be triggered
> 
> // Using the built in FA routines probably does this. If we have any non FA db writes we need to add them there.
> 
> //TODO:
> 
> // (INT01) Craft the ability to write to other sets of books held in a separate FA company
> 
> // This would probably be best through an API (REST/SOAP). Does the SLIM API already write where we need to?
> 
> // We would need a config to set up a target set of books 
> 
> // URL, username, password (or OAUTH tokens)
> 
> // We would need granular matching. We don't want to replicate all transactions to a second set
> 
> // e.g. deposits into CIBC account from Square Up is most likely FHS related. We have a history in partner data for this BT.
> 
> // e.g. using the QE for FHS expense/reimbursement should try to match entries for date/amount in the FHS books and if not there create.
> 
> // e.g. Marcia's CM payments or commissions should match/create entries in that specific set of books from our household books.
> 
> //TODO:
> 
> // (INT02) Is there a way to trap on GL Accounts being created and propogate those between sets of books?
> 
> // I use the account codes that appear on the CRA T1 for easy matching for business expenses. If I create a code in one set of books chances are it needs to be in ALL business sets of books
> 
> // REST/SOAP?
> 
> // reuse the config from INT01 above
> 
> // pre-create check that the other sets of books don't already have this code.
> 
> //TODO:
> 
> // (INT03) creation of bank accounts across multiple sets of books
> 
> // We would need to be able to select which sets of books to propogate the creation. 
> 
> // reuse the config from INT01 above
> 
> // Have a 1 stop creation of a new bank account AND related GL account.
> 
> // Integrate with INT02 to propogate. Would need pre-create checking of the other accounts to ensure the Bank Account and GL code aren't already in use.



## Functional Requirements

### Mantis #0002363 — [FReq] Import SquareUp into FrontAccounting - Transactions - Transactions Staging Table
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002363 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2363
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a staging table for TRANSACTIONS 
> 
> Fields:
> 
> Date 
> 
> Time 
> 
> Time Zone 
> 
> Gross Sales 
> 
> Discounts 
> 
> Service Charges 
> 
> Net Sales 
> 
> Gift Card Sales 
> 
> Tax 
> 
> Tip 
> 
> Partial Refunds 
> 
> Total Collected 
> 
> Source 
> 
> Card 
> 
> Card Entry Methods 
> 
> Cash 
> 
> Square Gift Card 
> 
> Other Tender 
> 
> Other Tender Type 
> 
> Other Tender Note 
> 
> Fees 
> 
> Net Total 
> 
> Transaction ID 
> 
> Payment ID 
> 
> Card Brand 
> 
> PAN Suffix 
> 
> Device Name 
> 
> Staff Name 
> 
> Staff ID 
> 
> Details 
> 
> Description 
> 
> Event Type 
> 
> Location Dining Option 
> 
> Customer ID 
> 
> Customer Name 
> 
> Customer Reference ID 
> 
> Initial Fees 
> 
> Adjustment Fees 
> 
> Device Nickname 
> 
> Fee Plan 
> 
> Number of Adjustments 
> 
> Adjustment Date(s) 
> 
> Third Party Fees 
> 
> Deposit ID 
> 
> Deposit Date 
> 
> Deposit Details 
> 
> Fee Percentage Rate 
> 
> Fee Fixed Rate 
> 
> Refund Reason 
> 
> Discount Name 
> 
> Transaction Status 
> 
> Order Reference ID 
> 
> Fulfillment Note


### Mantis #0002368 — [FReq] Import SquareUp into FrontAccounting - Transactions - ITEMS Staging Table
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002368 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2368
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a staging table for ITEMS. These are the items on a transaction that would need to be part of an invoice (Sales Order)


### Mantis #0002553 — Import Bank Transaction Files - GC - FILE FORMAT
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002553 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2553
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> The export format has changed with the GC 4. (I think I was using 2.X before).


### Mantis #0003028 — [FReq] Import SquareUp - Transactions - Transactions Staging Table - EDIT GUI
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003028 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3028
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Be able to edit fields within the staging table.
> 
> When we are at a games, we allow exchanges of sizes/series (i.e. books vol 3 instead of 1) as there is no price difference. We don't process a refund/payment within Square, we just make a note of it.
> 
> We need to be able to update the transactions in the staging table so that we can have the right product when the transactions are processed and invoices created.
> 
> This GUI will edit ITEMS staging table.


### Mantis #0003038 — [FReq] Import SquareUp into FrontAccounting - Transactions - Transactions Staging Table - MODEL
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003038 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3038
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a MODEL class for staging table for TRANSACTIONS 
> 
> class.ksf_import_square_transactions.php has 
> 
> class ksf_import_square_transactions_model
> 
> Model needs to be able to build/rebuild the table.


### Mantis #0003068 — [FReq] Import SquareUp into FrontAccounting - Transactions - Transactions Staging Table - MODEL - default Customer
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003068 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3068
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a MODEL class for staging table for TRANSACTIONS 
> 
> class.ksf_import_square_transactions.php has 
> 
> class ksf_import_square_transactions_model
> 
> Use the DEFAULT CUSTOMER during import.


### Mantis #0003073 — [FReq] Import SquareUp into FrontAccounting - Transactions - ITEMS Staging Table - Model
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003073 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3073
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a staging table for ITEMS. 
> 
> Model class for inserting and dealing with items.
> 
> class.ksf_import_square_items.php


### Mantis #0003078 — [FReq] Import SquareUp into FrontAccounting - Transactions - ITEMS Staging Table - Model - default customer
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003078 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3078
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Have a staging table for ITEMS. 
> 
> Model class for inserting and dealing with items.
> 
> class.ksf_import_square_items.php


### Mantis #0003088 — Bank Import - Transactions - Update existing
- **Type:** Functional Requirement (FR)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0003088 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3088
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> When a transaction is being loaded a second time, update data.
> 
> We could be re-loading the same data file, or we could have a more date-range inclusive upload that presents the transaction a second time.
> 
> It looked like a new statement ID was being created. It also looks like things like bankid, acctid, etc are not being updated. I think the ->update is not being run (need to check import_statements.php).
> 
> Need to determine how to determine true duplicate upload vs similar looking. Manulife used the same transactionID for Interest Deposit in 2 of our accounts, and of course the acctid, intu_bid are new fields so blank, therefore no match.



## Defects

### Mantis #0002743 — OFX Library asgrim/ofxparser bugs
- **Type:** Defect (BUG)
- **Mantis status:** acknowledged / resolution: open
- **Source:** mantis #0002743 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2743
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> The parser doesn't parse ALL ofx's correctly due to how the data is in the file
> 
> *some banks have proper XML with open/close tags.
> 
> *Some banks use SGML with only opening tags for some fields.


### Mantis #0002768 — Bank Import - Void Bank Payment doesn't reset Staging
- **Type:** Defect (BUG)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0002768 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2768
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> When we use the "Void Transaction" function in FA, depending on the transaction type, it will reset the Bank Import settled status.
> 
> Bank Payment doesn't.


### Mantis #0003198 — Bank Import - Forex Fund Transfer adds erronous extra trans
- **Type:** Defect (BUG)
- **Mantis status:** feedback / resolution: open
- **Source:** mantis #0003198 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3198
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Forex is adding a fund transfer (appears correct - From/To and Ex Variance)
> 
> but an extra Journal Entry is being created.


### Mantis #0003273 — Bank Import (Quick Entry) Payment for Coke - 6 pack wrong amounts
- **Type:** Defect (BUG)
- **Mantis status:** open / resolution: open
- **Source:** mantis #0003273 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3273
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)
- **Action:** open defect — see GitHub issue cross-ref in master MANTIS_XREF.md

> The native Bank Payment for Coke - 6 pack correctly takes the 2.4 for deposit off of the entered amount and the BANK amount is correct.
> 
> In Bank Import module, the "reduce Base" amount is taken off of the total twice. Chances are the wrong AMOUNT is being used to set the BANK amount.

## Promoted requirement docs (individual files)

Minted per AGENTS.md (one requirement per file). Each doc carries the
Mantis source link and points back to this import log.

| Mantis | Type | Doc |
|---|---|---|
| [#0000683](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=683) | BR | [`BR-ISP-001-import-bank-transaction-files.md`](BR-ISP-001-import-bank-transaction-files.md) |
| [#0000688](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=688) | BR | [`BR-ISP-002-import-bank-transaction-files-csv.md`](BR-ISP-002-import-bank-transaction-files-csv.md) |
| [#0000693](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=693) | BR | [`BR-ISP-003-import-bank-transaction-files-qfx-ofx.md`](BR-ISP-003-import-bank-transaction-files-qfx-ofx.md) |
| [#0000698](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=698) | BR | [`BR-ISP-004-import-bank-transaction-files-gc.md`](BR-ISP-004-import-bank-transaction-files-gc.md) |
| [#0002353](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2353) | BR | [`BR-ISP-005-import-squareup-into-frontaccounting.md`](BR-ISP-005-import-squareup-into-frontaccounting.md) |
| [#0002358](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2358) | BR | [`BR-ISP-006-import-squareup-transactions.md`](BR-ISP-006-import-squareup-transactions.md) |
| [#0002363](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2363) | FR | [`FR-ISP-005-001-import-squareup-into-frontaccounting-transactions-transactio.md`](FR-ISP-005-001-import-squareup-into-frontaccounting-transactions-transactio.md) |
| [#0002368](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2368) | FR | [`FR-ISP-005-002-import-squareup-into-frontaccounting-transactions-items-stag.md`](FR-ISP-005-002-import-squareup-into-frontaccounting-transactions-items-stag.md) |
| [#0002373](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2373) | BR | [`BR-ISP-007-import-transactions-from-squareup-into-frontaccounting-trans.md`](BR-ISP-007-import-transactions-from-squareup-into-frontaccounting-trans.md) |
| [#0002378](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2378) | BR | [`BR-ISP-008-import-squareup-transactions-process-transactions-into-custo.md`](BR-ISP-008-import-squareup-transactions-process-transactions-into-custo.md) |
| [#0002543](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2543) | BR | [`BR-ISP-009-import-bank-transaction-files-qif.md`](BR-ISP-009-import-bank-transaction-files-qif.md) |
| [#0002553](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2553) | FR | [`FR-ISP-001-001-import-bank-transaction-files-gc-file-format.md`](FR-ISP-001-001-import-bank-transaction-files-gc-file-format.md) |
| [#0002683](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2683) | BR | [`BR-ISP-010-import-bank-transaction-files-upload-file.md`](BR-ISP-010-import-bank-transaction-files-upload-file.md) |
| [#0002688](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2688) | BR | [`BR-ISP-011-import-bank-transaction-files-parse-uploaded-data.md`](BR-ISP-011-import-bank-transaction-files-parse-uploaded-data.md) |
| [#0002693](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2693) | BR | [`BR-ISP-012-import-bank-transaction-files-insert-transactions.md`](BR-ISP-012-import-bank-transaction-files-insert-transactions.md) |
| [#0002698](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2698) | BR | [`BR-ISP-013-import-bank-transaction-files-config-parsers.md`](BR-ISP-013-import-bank-transaction-files-config-parsers.md) |
| [#0002703](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2703) | BR | [`BR-ISP-014-import-bank-transaction-files-parsers-auto-detect-existence.md`](BR-ISP-014-import-bank-transaction-files-parsers-auto-detect-existence.md) |
| [#0002708](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2708) | BR | [`BR-ISP-015-import-bank-transaction-files-upload-file-store-file.md`](BR-ISP-015-import-bank-transaction-files-upload-file-store-file.md) |
| [#0002713](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2713) | BR | [`BR-ISP-016-import-bank-transaction-files-validate-entries.md`](BR-ISP-016-import-bank-transaction-files-validate-entries.md) |
| [#0002738](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2738) | BR | [`BR-ISP-017-import-bank-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-017-import-bank-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002778](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2778) | BR | [`BR-ISP-018-import-atb-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-018-import-atb-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002783](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2783) | BR | [`BR-ISP-019-import-cibc-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-019-import-cibc-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002788](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2788) | BR | [`BR-ISP-020-import-manu-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-020-import-manu-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002793](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2793) | BR | [`BR-ISP-021-import-rbc-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-021-import-rbc-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002798](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2798) | BR | [`BR-ISP-022-import-simplii-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-022-import-simplii-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002803](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2803) | BR | [`BR-ISP-023-import-pcmc-transaction-files-qfx-ofx-ofx-library.md`](BR-ISP-023-import-pcmc-transaction-files-qfx-ofx-ofx-library.md) |
| [#0002923](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2923) | BR | [`BR-ISP-024-import-bank-transaction-files-qfx-ofx-ofx-library-handle-mul.md`](BR-ISP-024-import-bank-transaction-files-qfx-ofx-ofx-library-handle-mul.md) |
| [#0002928](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2928) | BR | [`BR-ISP-025-import-bank-transaction-files-process-transactions.md`](BR-ISP-025-import-bank-transaction-files-process-transactions.md) |
| [#0002933](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2933) | BR | [`BR-ISP-026-import-bank-transaction-files-process-transactions-suggest-a.md`](BR-ISP-026-import-bank-transaction-files-process-transactions-suggest-a.md) |
| [#0002948](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2948) | BR | [`BR-ISP-027-import-bank-transaction-files-update-instead-of-insert.md`](BR-ISP-027-import-bank-transaction-files-update-instead-of-insert.md) |
| [#0002963](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2963) | BR | [`BR-ISP-028-breq-import-bank-proc-trans-payment-transfer-from.md`](BR-ISP-028-breq-import-bank-proc-trans-payment-transfer-from.md) |
| [#0003018](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3018) | BR | [`BR-ISP-029-import-bank-transaction-files-process-transactions-customer.md`](BR-ISP-029-import-bank-transaction-files-process-transactions-customer.md) |
| [#0003023](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3023) | BR | [`BR-ISP-030-import-squareup-process-transactions.md`](BR-ISP-030-import-squareup-process-transactions.md) |
| [#0003028](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3028) | FR | [`FR-ISP-053-001-import-squareup-transactions-transactions-staging-table-edit.md`](FR-ISP-053-001-import-squareup-transactions-transactions-staging-table-edit.md) |
| [#0003033](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3033) | BR | [`BR-ISP-031-import-squareup-into-frontaccounting-config.md`](BR-ISP-031-import-squareup-into-frontaccounting-config.md) |
| [#0003038](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3038) | FR | [`FR-ISP-005-003-import-squareup-into-frontaccounting-transactions-transactio.md`](FR-ISP-005-003-import-squareup-into-frontaccounting-transactions-transactio.md) |
| [#0003043](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3043) | BR | [`BR-ISP-032-import-squareup-generic-csv-parser.md`](BR-ISP-032-import-squareup-generic-csv-parser.md) |
| [#0003048](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3048) | BR | [`BR-ISP-033-import-squareup-csv-parser-transactions.md`](BR-ISP-033-import-squareup-csv-parser-transactions.md) |
| [#0003053](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3053) | BR | [`BR-ISP-034-import-squareup-csv-parser-items.md`](BR-ISP-034-import-squareup-csv-parser-items.md) |
| [#0003058](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3058) | BR | [`BR-ISP-035-import-squareup-csv-parser-list-of-parser.md`](BR-ISP-035-import-squareup-csv-parser-list-of-parser.md) |
| [#0003063](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3063) | BR | [`BR-ISP-036-import-squareup-into-frontaccounting-config-default-customer.md`](BR-ISP-036-import-squareup-into-frontaccounting-config-default-customer.md) |
| [#0003068](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3068) | FR | [`FR-ISP-005-004-import-squareup-into-frontaccounting-transactions-transactio.md`](FR-ISP-005-004-import-squareup-into-frontaccounting-transactions-transactio.md) |
| [#0003073](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3073) | FR | [`FR-ISP-005-005-import-squareup-into-frontaccounting-transactions-items-stag.md`](FR-ISP-005-005-import-squareup-into-frontaccounting-transactions-items-stag.md) |
| [#0003078](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3078) | FR | [`FR-ISP-005-006-import-squareup-into-frontaccounting-transactions-items-stag.md`](FR-ISP-005-006-import-squareup-into-frontaccounting-transactions-items-stag.md) |
| [#0003083](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3083) | BR | [`BR-ISP-037-import-squareup-into-frontaccounting-gui.md`](BR-ISP-037-import-squareup-into-frontaccounting-gui.md) |
| [#0003088](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3088) | FR | [`FR-ISP-054-001-bank-import-transactions-update-existing.md`](FR-ISP-054-001-bank-import-transactions-update-existing.md) |
| [#0003093](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3093) | BR | [`BR-ISP-038-import-bank-transaction-files-void-transaction.md`](BR-ISP-038-import-bank-transaction-files-void-transaction.md) |
| [#0003148](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3148) | BR | [`BR-ISP-039-import-bank-transaction-files-process-transactions-suggest-a.md`](BR-ISP-039-import-bank-transaction-files-process-transactions-suggest-a.md) |
| [#0003153](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3153) | BR | [`BR-ISP-040-import-bank-transaction-files-insert-into-staging.md`](BR-ISP-040-import-bank-transaction-files-insert-into-staging.md) |
| [#0003158](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3158) | BR | [`BR-ISP-041-import-bank-transaction-files-insert-into-staging-data-corre.md`](BR-ISP-041-import-bank-transaction-files-insert-into-staging-data-corre.md) |
| [#0003163](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3163) | BR | [`BR-ISP-042-import-bank-transaction-files-process-transactions-suggest-a.md`](BR-ISP-042-import-bank-transaction-files-process-transactions-suggest-a.md) |
| [#0003178](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3178) | BR | [`BR-ISP-043-import-bank-transaction-files-insert-into-staging-data-corre.md`](BR-ISP-043-import-bank-transaction-files-insert-into-staging-data-corre.md) |
| [#0003183](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3183) | BR | [`BR-ISP-044-import-bank-transaction-files-process-transactions-suggest-a.md`](BR-ISP-044-import-bank-transaction-files-process-transactions-suggest-a.md) |
| [#0003188](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3188) | BR | [`BR-ISP-045-import-bank-transaction-files-process-transactions-ui-filter.md`](BR-ISP-045-import-bank-transaction-files-process-transactions-ui-filter.md) |
| [#0003238](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3238) | BR | [`BR-ISP-046-import-squareup-transactions-config-default-customer.md`](BR-ISP-046-import-squareup-transactions-config-default-customer.md) |
| [#0003243](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3243) | BR | [`BR-ISP-047-import-squareup-into-frontaccounting-config-gui.md`](BR-ISP-047-import-squareup-into-frontaccounting-config-gui.md) |
| [#0003248](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3248) | BR | [`BR-ISP-048-import-squareup-transactions-process-transactions-customer.md`](BR-ISP-048-import-squareup-transactions-process-transactions-customer.md) |
| [#0003253](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3253) | BR | [`BR-ISP-049-import-squareup-transactions-process-transactions-customer-g.md`](BR-ISP-049-import-squareup-transactions-process-transactions-customer-g.md) |
| [#0003258](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3258) | BR | [`BR-ISP-050-import-squareup-transactions-process-transactions-customer-d.md`](BR-ISP-050-import-squareup-transactions-process-transactions-customer-d.md) |
| [#0003263](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3263) | BR | [`BR-ISP-051-import-squareup-process-transactions-returns.md`](BR-ISP-051-import-squareup-process-transactions-returns.md) |
| [#0003278](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3278) | BR | [`BR-ISP-052-bank-import-todos.md`](BR-ISP-052-bank-import-todos.md) |

## Archive / merges

- `BR-ISP-049` archived and merged into `BR-ISP-048` (duplicate/subset).
- `BR-ISP-043` archived and merged into `BR-ISP-041` (duplicate/subset).
- `BR-ISP-047` archived and merged into `BR-ISP-031` (duplicate/subset).
- `BR-ISP-046` archived and merged into `BR-ISP-036` (duplicate/subset).
- `BR-ISP-030` archived and merged into `BR-ISP-008` (duplicate/subset).
- `FR-ISP-005-006` archived and merged into `FR-ISP-005-005` (duplicate/subset).
