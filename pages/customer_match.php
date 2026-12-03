<?php
/**
 * ISP Customer Match Page — stage Square customers and match to FA debtors.
 *
 * Provides the customer review/matching UI (FR-ISU-026):
 *   - Staged customers shown with debtor DDL (default --unmatched--)
 *   - Match + Create buttons for new customers
 *   - Matched customers default DDL to matched debtor, Unmatch only when matched
 *   - Mapping stored in 0_square_customer_mappings + ISP fa_debtor_no
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-026-001 through FR-ISU-026-006
 */

// $page_security = 'SA_ksf_FA_ImportStagingProcessing';
$page_security = 'SA_OPEN';
$path_to_root = "../../..";

include_once $path_to_root . "/includes/session.inc";
add_access_extensions();

include_once $path_to_root . "/includes/ui.inc";
include_once $path_to_root . "/includes/data_checks.inc";
include_once $path_to_root . "/sales/includes/db/customers_db.inc";

// Load ISP autoload (for ISP DAOs/Models)
include_once __DIR__ . "/../vendor/autoload.php";

// Load Square module autoload (for Square importer/mapper classes)
include_once $path_to_root . "/modules/ksf_FA_Square/vendor/autoload.php";

use ksfraser\FrontAccounting\Square\Config\Settings;
use ksfraser\FrontAccounting\Square\Infrastructure\SquareClientFactory;
use ksfraser\FrontAccounting\Square\Pull\CustomerImporter;
use ksfraser\FrontAccounting\Square\Staging\SquareToDtoMapper;
use ksfraser\FrontAccounting\Square\Staging\IsuStagingGateway;
use ksfraser\FrontAccounting\ImportStaging\DAO\StagingCustomerDAO;
use ksfraser\FrontAccounting\ImportStaging\Models\StagingCustomer;
use ksfraser\FrontAccounting\NativeResponder\Native\FaCustomerNative;
use ksfraser\FrontAccounting\NativeResponder\Response\ErrorResult;
$tablePrefix = defined('TB_PREF') ? TB_PREF : '0_';

try {
    $settings = Settings::fromFADatabase($tablePrefix);
} catch (\Exception $e) {
    $settings = new Settings(['environment' => 'sandbox', 'destination_customer' => 0]);
}

$client = SquareClientFactory::create($settings);
$mapper = new SquareToDtoMapper();
$gateway = new IsuStagingGateway();
$customerImporter = new CustomerImporter($client, $settings, $mapper, $gateway);

$stagingDao = new StagingCustomerDAO($tablePrefix, new ksf_ModulesDAO());
$stagingDao->ensureTableExists();

$msg = '';
$error = '';
$action = $_POST['action'] ?? '';
$customerId = $_POST['customer_id'] ?? '';
$debno = (int)($_POST['debno'] ?? 0);

// ------------------------------------------------------------------
// ACTIONS
// ------------------------------------------------------------------
if ($action === 'refresh') {
    // Stage customers from Square into ISP
    $result = $customerImporter->importCustomers();
    $msg = _("Staged ") . $result['staged'] . _(" customer(s), skipped ") . $result['skipped'] . ", errors: " . count($result['errors']);
    foreach ($result['errors'] as $e) {
        $error .= $e . "<br>\n";
    }
} elseif ($action === 'match') {
    if ($customerId && $debno > 0) {
            // Check if debtor exists via NativeResponder FETCH_CUSTOMER
            $customerWrapper = new FaCustomerNative();
            $customerResult = $customerWrapper->dispatch('FETCH_CUSTOMER', [
                'customer_id' => $debno,
            ]);
            $debtor = null;
            if (!$customerResult instanceof ErrorResult && $customerResult->hasData()) {
                $debtor = $customerResult->row();
            }
        if ($debtor) {
            // Update ISP staging record fa_debtor_no
            $sql = "UPDATE {$tablePrefix}staging_customers
                    SET fa_debtor_no = ?, status = 'matched'
                    WHERE source = 'square' AND source_customer_id = ?";
            db_query($sql, [$debno, $customerId]);

            // Store mapping in Square module table
            $mapSql = "INSERT INTO {$tablePrefix}square_customer_mappings (fa_debtor_no, square_customer_id)
                       VALUES (?, ?)
                       ON DUPLICATE KEY UPDATE fa_debtor_no = VALUES(fa_debtor_no)";
            db_query($mapSql, [$debno, $customerId]);

            $msg = _("Matched customer ") . $customerId . _(" to debtor #") . $debno . _(" (") . $debtor['name'] . ")";
        } else {
            $error = _("Debtor #") . $debno . _(" not found.");
        }
    } else {
        $error = _("Please select a debtor and customer to match.");
    }
} elseif ($action === 'create') {
    if ($customerId) {
        // Create a new debtor from staged customer data
        $staged = $stagingDao->findBySource('square', $customerId);
        if (!$staged) {
            $error = _("Staged customer not found.");
        } else {
            $name = $staged->getName() ?: _("Customer ") . $customerId;
            // Create debtor via NativeResponder CREATE_CUSTOMER → add_customer()
            $customerWrapper = new FaCustomerNative();
            $customerResult = $customerWrapper->dispatch('CREATE_CUSTOMER', [
                'CustName' => $name,
                'cust_ref' => '',
                'address' => '',
                'tax_id' => '',
                'curr_code' => '',
                'dimension_id' => 0,
                'dimension2_id' => 0,
                'credit_status' => '0',
                'payment_terms' => 0,
                'discount' => 0,
                'pymt_discount' => 0,
                'credit_limit' => 0,
                'sales_type' => 0,
                'notes' => '',
            ]);
            if ($customerResult instanceof ErrorResult) {
                $error = _("Failed to create debtor: ") . $customerResult->message();
            } else {
                $newDebtor = (int)$customerResult->row();
                if ($newDebtor > 0) {
                // Update ISP staging record
                $sql = "UPDATE {$tablePrefix}staging_customers
                        SET fa_debtor_no = ?, status = 'matched'
                        WHERE source = 'square' AND source_customer_id = ?";
                db_query($sql, [$newDebtor, $customerId]);

                // Store mapping
                $mapSql = "INSERT INTO {$tablePrefix}square_customer_mappings (fa_debtor_no, square_customer_id)
                           VALUES (?, ?)
                           ON DUPLICATE KEY UPDATE fa_debtor_no = VALUES(fa_debtor_no)";
                db_query($mapSql, [$newDebtor, $customerId]);

                $msg = _("Created debtor #") . $newDebtor . _(" and matched to customer ") . $customerId;
            } else {
                $error = _("Failed to create debtor.");
            }
        }
    }
    } else {
        $error = _("No customer specified.");
    }
} elseif ($action === 'unmatch') {
    if ($customerId) {
        $sql = "UPDATE {$tablePrefix}staging_customers
                SET fa_debtor_no = NULL, status = 'staged'
                WHERE source = 'square' AND source_customer_id = ?";
        db_query($sql, [$customerId]);

        $delSql = "DELETE FROM {$tablePrefix}square_customer_mappings WHERE square_customer_id = ?";
        db_query($delSql, [$customerId]);

        $msg = _("Unmatched customer ") . $customerId;
    } else {
        $error = _("No customer specified.");
    }
}

// ------------------------------------------------------------------
// FETCH STAGED CUSTOMERS FOR DISPLAY
// ------------------------------------------------------------------
$stagedCustomers = $stagingDao->findByStatus('staged', 'square');
$matchedCustomers = $stagingDao->findByStatus('matched', 'square');

// Load all debtors for dropdown
$debtors = [];
$result = db_query("SELECT debtor_no, name FROM {$tablePrefix}debtors_master ORDER BY name");
while ($row = db_fetch($result)) {
    $debtors[] = $row;
}

// Build lookup: square_customer_id -> fa_debtor_no
$mappedDebtors = [];
foreach ($matchedCustomers as $c) {
    if ($c->getFaDebtorNo()) {
        $mappedDebtors[$c->getSourceCustomerId()] = $c->getFaDebtorNo();
    }
}

page(_("Match Square Customers to FA Debtors"), false, false, "", "");

echo "<div style='margin-bottom: 15px;'>";
echo "<form method='post' style='display:inline;'>";
echo "<input type='hidden' name='action' value='refresh'>";
echo "<button type='submit' class='button'>" . _("Refresh from Square (Stage Customers)") . "</button>";
echo "</form>";
echo "</div>";

if ($msg !== '') {
    display_notification($msg);
}
if ($error !== '') {
    display_error($error);
}

// ------------------------------------------------------------------
// UNMATCHED CUSTOMERS
// ------------------------------------------------------------------
echo "<h3>" . _("New Customers (Not Yet Matched)") . "</h3>";
if (empty($stagedCustomers)) {
    echo "<p>" . _("No unmatched customers. Click 'Refresh from Square' to stage customers.") . "</p>";
} else {
    start_table(TABLESTYLE, "width=100%");
    $th = [_("Square Customer ID"), _("Name"), _("Email"), _("Phone"), _("Company"), _("Created"), _("Match To Debtor"), _("Actions")];
    table_header($th);

    foreach ($stagedCustomers as $c) {
        $custId = $c->getSourceCustomerId();
        $name = $c->getName() ?: '';
        $email = $c->getEmail() ?: '';
        $phone = $c->getPhone() ?: '';
        $company = $c->getCompany() ?: '';
        $created = $c->getCreatedAt() ? date('Y-m-d H:i', strtotime($c->getCreatedAt())) : '';

        echo "<tr>";
        echo "<td>" . htmlspecialchars($custId) . "</td>";
        echo "<td>" . htmlspecialchars($name) . "</td>";
        echo "<td>" . htmlspecialchars($email) . "</td>";
        echo "<td>" . htmlspecialchars($phone) . "</td>";
        echo "<td>" . htmlspecialchars($company) . "</td>";
        echo "<td>" . htmlspecialchars($created) . "</td>";
        echo "<td>";
        // Debtor dropdown
        echo "<select name='debno_{$custId}'>";
        echo "<option value='0'>" . _("--unmatched--") . "</option>";
        foreach ($debtors as $d) {
            $sel = ($debno && $_POST['customer_id'] === $custId) ? " selected" : "";
            echo "<option value='{$d['debtor_no']}'{$sel}>" . htmlspecialchars($d['name']) . " (#{$d['debtor_no']})</option>";
        }
        echo "</select>";
        echo "</td>";
        echo "<td>";
        echo "<form method='post' style='display:inline; margin:0;'>";
        echo "<input type='hidden' name='action' value='match'>";
        echo "<input type='hidden' name='customer_id' value='" . htmlspecialchars($custId) . "'>";
        echo "<input type='hidden' name='debno' value=''>"; // set by JS
        echo "<button type='submit' class='button' onclick=\"this.form.elements['debno'].value=this.form.elements['debno_{$custId}'].value\">" . _("Match") . "</button>";
        echo "</form> ";
        echo "<form method='post' style='display:inline; margin:0;'>";
        echo "<input type='hidden' name='action' value='create'>";
        echo "<input type='hidden' name='customer_id' value='" . htmlspecialchars($custId) . "'>";
        echo "<button type='submit' class='button'>" . _("Create") . "</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    end_table();
}

// ------------------------------------------------------------------
// MATCHED CUSTOMERS
// ------------------------------------------------------------------
echo "<h3>" . _("Already Matched Customers") . "</h3>";
if (empty($matchedCustomers)) {
    echo "<p>" . _("No matched customers yet.") . "</p>";
} else {
    start_table(TABLESTYLE, "width=100%");
    $th = [_("Square Customer ID"), _("Name"), _("Email"), _("Matched Debtor"), _("Actions")];
    table_header($th);

    foreach ($matchedCustomers as $c) {
        $custId = $c->getSourceCustomerId();
        $name = $c->getName() ?: '';
        $email = $c->getEmail() ?: '';
        $debNo = $c->getFaDebtorNo();
        $debName = '';
        foreach ($debtors as $d) {
            if ($d['debtor_no'] == $debNo) {
                $debName = $d['name'];
                break;
            }
        }

        echo "<tr>";
        echo "<td>" . htmlspecialchars($custId) . "</td>";
        echo "<td>" . htmlspecialchars($name) . "</td>";
        echo "<td>" . htmlspecialchars($email) . "</td>";
        echo "<td>" . htmlspecialchars($debName ?: _("Debtor #") . $debNo) . " (#{$debNo})</td>";
        echo "<td>";
        echo "<form method='post' style='display:inline; margin:0;'>";
        echo "<input type='hidden' name='action' value='unmatch'>";
        echo "<input type='hidden' name='customer_id' value='" . htmlspecialchars($custId) . "'>";
        echo "<button type='submit' class='button'>" . _("Unmatch") . "</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
    end_table();
}

end_page();
