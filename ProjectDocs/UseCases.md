# Use Cases — ksf_FA_ImportStagingProcessing

## UC-01: Stage Customer

| Element | Value |
|---------|-------|
| **ID** | UC-01 |
| **Name** | Stage Customer |
| **Trigger** | Source module (WooCommerce/Square) provides customer data |
| **Primary Actor** | Source Module |
| **Preconditions** | Source module has extracted customer data from external system |
| **Postconditions** | Customer is inserted into `staging_customers` with status 'staged' |

### Basic Flow
1. Source module calls `hook_invoke('ksf_FA_ImportStagingProcessing', 'stageCustomer', $data)` or uses `StagingCustomerDAO` directly
2. System validates customer data (required fields, format)
3. System creates `StagingCustomer` DTO
4. System inserts record into `staging_customers` table
5. System logs action in `staging_log`
6. System emits 'staged' event
7. System returns the staged record with ID

### Alternative Flows
- **Invalid Data**: System returns validation errors, logs failure
- **Duplicate**: System detects existing source_customer_id, returns existing record

---

## UC-02: Stage Transaction

| Element | Value |
|---------|-------|
| **ID** | UC-02 |
| **Name** | Stage Transaction |
| **Trigger** | Source module provides transaction data |
| **Primary Actor** | Source Module (WooCommerce/Square/PayPal/Bank) |
| **Preconditions** | Source module has extracted transaction from external system |
| **Postconditions** | Transaction is inserted into `staging_transactions` with status 'staged' |

### Basic Flow
1. Source module calls `stageTransaction` via hooks or DAO
2. System validates transaction data (amount, date, source)
3. System creates `StagingTransaction` DTO
4. System inserts record into `staging_transactions` table
5. System logs action in `staging_log`
6. System emits 'staged' event

### Alternative Flows
- **Duplicate Source ID**: System detects duplicate, logs warning, returns existing
- **Missing Required Fields**: System returns validation errors

---

## UC-03: Audit Trail

| Element | Value |
|---------|-------|
| **ID** | UC-03 |
| **Name** | Audit Trail |
| **Trigger** | Any staging or processing operation |
| **Primary Actor** | System (automatic) |

### Basic Flow
1. Any operation (staged, validated, matched, processed, failed) triggers logging
2. System creates log entry with record_type, record_id, action, source, details
3. Log entry is persisted in `staging_log`

---

## UC-04: Match and Process Transactions

| Element | Value |
|---------|-------|
| **ID** | UC-04 |
| **Name** | Match and Process Transactions |
| **Trigger** | User clicks "Process Queue" or scheduled task |
| **Primary Actor** | FA Administrator / System |
| **Preconditions** | Staged transactions exist with status 'staged' or 'validated' |
| **Postconditions** | Matched transactions processed; unmatched flagged for review |

### Basic Flow
1. System retrieves staged transactions with status 'staged' or 'validated'
2. For each transaction, system finds potential FA matches by amount, date, customer
3. Scoring-based matching calculates confidence
4. Confidence >= 95%: auto-approve, process into FA
5. Confidence 80-95%: flag for manual review
6. Confidence < 80%: mark as unmatched
7. Processed results logged in `staging_log`

### Alternative Flows
- **Manual Review**: FA Administrator reviews flagged matches, approves or rejects
- **Processing Error**: System catches errors, marks record as 'failed', logs details

---

## UC-05: Configure Mappings

| Element | Value |
|---------|-------|
| **ID** | UC-05 |
| **Name** | Configure Field Mappings |
| **Trigger** | Administrator opens mapping configuration |
| **Primary Actor** | FA Administrator |
| **Preconditions** | Administrator has appropriate permissions |
| **Postconditions** | Mapping configuration saved |

### Basic Flow
1. Administrator selects source type
2. System displays current field mappings
3. Administrator configures source-to-target field mapping
4. Administrator saves configuration
5. System persists to `staging_mapping` table

---

## UC-06: Upgrade Staging Schema

| Element | Value |
|---------|-------|
| **ID** | UC-06 |
| **Name** | Upgrade Staging Schema |
| **Trigger** | Module installation or update |
| **Primary Actor** | System (automatic) |
| **Preconditions** | Module is being installed or updated |
| **Postconditions** | Staging tables exist with current schema; existing production data preserved |

### Basic Flow
1. System checks if staging tables exist
2. If not, creates them with full schema
3. If yes, runs ALTER TABLE for any missing columns
4. Existing data is preserved (never DROP or TRUNCATE)
5. Migration is logged

---

## UC-07: Stage & Match Customer

| Element | Value |
|---------|-------|
| **ID** | UC-07 |
| **Name** | Stage & Match Customer |
| **Trigger** | Source module (Square/WooCommerce) provides customer data |
| **Primary Actor** | Source Module / FA Administrator |
| **Preconditions** | Customer data extracted from external system |
| **Postconditions** | Customer staged in `staging_customers`; matched to FA debtor or created |

### Basic Flow
1. Source module stages customer via ISU `stageCustomer` hook (or DAO directly)
2. System validates customer data (required fields, format)
3. System creates `StagingCustomer` DTO and inserts into `staging_customers`
4. System attempts match to FA debtor by email/phone/name
5. **Match found**: staging record `fa_debtor_no` set; UI debtor DDL defaults to match
6. **No match**: UI presents debtor DDL default `--unmatched--` with "Match" and "Create" buttons
7. **Already matched**: UI shows only "Unmatch" button
8. Admin clicks "Match": debtor mapping stored (no re-match for repeat customers)
9. Admin clicks "Create": new FA debtor created via `CREATE_CUSTOMER` hook; mapping stored
10. System logs action in `staging_log`

### Alternative Flows
- **Invalid Data**: Validation errors returned, failure logged
- **Duplicate**: Existing `source_customer_id` detected, existing record returned

---

## UC-08: Stage & Match Order

| Element | Value |
|---------|-------|
| **ID** | UC-08 |
| **Name** | Stage & Match Order |
| **Trigger** | Source module provides order data |
| **Primary Actor** | Source Module / FA Administrator |
| **Preconditions** | Order data extracted from external system |
| **Postconditions** | Order staged in `staging_orders` + line items; matched to FA Sales Order or created |

### Basic Flow
1. Source module stages order via ISU `stageEntity` hook
2. Order line items staged into `staging_line_items`
3. System matches staged order to existing FA Sales Order (customer/branch/line items/date/amount)
4. **Match found (100% for FA-originated)**: UI debtor/branch DDL defaults to match
5. **No match**: UI presents debtor/branch DDL default `--unmatched--` with Match + Create
6. **Already matched**: UI shows only Unmatch button
7. Admin clicks "Match": order linked to FA Sales Order
8. Admin clicks "Create": new FA Sales Order created from staged order
9. System logs action in `staging_log`

---

## UC-09: Stage & Match Invoice

| Element | Value |
|---------|-------|
| **ID** | UC-09 |
| **Name** | Stage & Match Invoice |
| **Trigger** | Source module provides invoice data |
| **Primary Actor** | Source Module / FA Administrator |
| **Preconditions** | Invoice data extracted from external system |
| **Postconditions** | Invoice staged in `staging_invoices`; matched to FA Sales Invoice or created |

### Basic Flow
1. Source module stages invoice via ISU `stageEntity` hook
2. System matches staged invoice to existing FA Sales Invoice (customer/branch/line items/date/amount)
3. **Match found (100% for FA-originated)**: UI debtor/branch DDL defaults to match
4. **No match**: UI presents debtor/branch DDL default `--unmatched--` with Match + Create
5. **Already matched**: UI shows only Unmatch button
6. Admin clicks "Match": invoice linked to FA Sales Invoice
7. Admin clicks "Create": new FA Sales Invoice created from staged invoice
8. System logs action in `staging_log`

---

## UC-10: Stage & Match Product

| Element | Value |
|---------|-------|
| **ID** | UC-10 |
| **Name** | Stage & Match Product |
| **Trigger** | Source module provides product/catalog data |
| **Primary Actor** | Source Module / FA Administrator |
| **Preconditions** | Product data extracted from external system |
| **Postconditions** | Product staged in `staging_products`; created in `stock_master` with category |

### Basic Flow
1. Source module stages product via ISU `stageEntity` hook
2. System detects if SKU/catalog_object_id exists in FA `stock_master`
3. New products staged into `staging_products`
4. UI displays each product one at a time with category assignment DDL
5. Admin clicks "Create": new `stock_master` item created; Square↔FA mapping stored
6. System logs action in `staging_log`

---

## UC-11: Stage & Match Coupon/Discount

| Element | Value |
|---------|-------|
| **ID** | UC-11 |
| **Name** | Stage & Match Coupon/Discount |
| **Trigger** | Source module provides discount data |
| **Primary Actor** | Source Module / FA Administrator |
| **Preconditions** | Discount data extracted from external system |
| **Postconditions** | Discount staged in `staging_coupons` / `staging_discounts` |

### Basic Flow
1. Source module stages discount via ISU `stageEntity` hook
2. Discount percentage/fixed amount/name preserved in typed columns + raw_json
3. UI displays staged discounts
4. Create button available when FA discount module is ready
5. System logs action in `staging_log`

---

## UC-12: Configure Pricebook

| Element | Value |
|---------|-------|
| **ID** | UC-12 |
| **Name** | Configure Pricebook |
| **Trigger** | Administrator configures pricebook settings |
| **Primary Actor** | FA Administrator |
| **Preconditions** | Pricebooks available |
| **Postconditions** | Pricebooks selected for push to Square; default pricebook set |

### Basic Flow
1. Admin opens pricebook configuration UI
2. System displays checkbox set of available pricebooks
3. Admin selects pricebooks to push to Square and sets default pricebook
4. System saves selection
5. On next product export: products sent at selected pricebook price
6. System flags Square prices not matching selected pricebooks
7. Admin opts to delete non-matching Square prices
8. System logs action in `staging_log`
