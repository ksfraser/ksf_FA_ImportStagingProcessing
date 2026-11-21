<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\DAO;

use ksfraser\FrontAccounting\ImportStaging\Models\StagingOrder;

/**
 * DAO for the staging_orders table.
 *
 * Provides CRUD and query operations for unified order staging records
 * from all import sources.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-022-001 staging_orders table
 * @BABOK Related: FR-ISU-022-002 source column
 * @BABOK Related: FR-ISU-022-004 fa_sales_order_no field
 */
class StagingOrderDAO
{
    private string $tablePrefix;
    private string $tableName;
    private \ksf_ModulesDAO $db;

    public function __construct(string $tablePrefix, \ksf_ModulesDAO $db)
    {
        $this->tablePrefix = $tablePrefix;
        $this->tableName = $tablePrefix . 'staging_orders';
        $this->db = $db;
    }

    public function ensureTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->tableName} (
            id INT(11) NOT NULL AUTO_INCREMENT,
            source VARCHAR(32) NOT NULL,
            source_order_id VARCHAR(64) DEFAULT NULL,
            customer_source_id VARCHAR(64) DEFAULT NULL,
            location_source_id VARCHAR(64) DEFAULT NULL,
            customer_name VARCHAR(255) DEFAULT NULL,
            amount DECIMAL(15,2) DEFAULT NULL,
            currency VARCHAR(8) DEFAULT NULL,
            status VARCHAR(16) NOT NULL DEFAULT 'staged',
            payment_method VARCHAR(32) DEFAULT NULL,
            raw_json LONGTEXT DEFAULT NULL,
            fa_sales_order_no INT(11) DEFAULT NULL,
            error_log TEXT DEFAULT NULL,
            source_updated_at DATETIME DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_source (source),
            KEY idx_source_order (source, source_order_id),
            KEY idx_status (status),
            KEY idx_fa_sales_order (fa_sales_order_no)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql);
    }

    public function insert(StagingOrder $order): int
    {
        $this->ensureTableExists();
        $sql = "INSERT INTO {$this->tableName}
            (source, source_order_id, customer_source_id, location_source_id, customer_name,
             amount, currency, status, payment_method, raw_json, source_updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $order->getSource(),
            $order->getSourceOrderId(),
            $order->getCustomerSourceId(),
            $order->getLocationSourceId(),
            $order->getCustomerName(),
            $order->getAmount(),
            $order->getCurrency(),
            $order->getStatus(),
            $order->getPaymentMethod(),
            $order->getRawJson(),
            $order->getSourceUpdatedAt() ? $order->getSourceUpdatedAt()->format('Y-m-d H:i:s') : null,
        ]);
        $id = (int)db_insert_id();
        $order->setId($id);
        return $id;
    }

    public function findById(int $id): ?StagingOrder
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id = ?";
        $row = $this->db->query($sql, [$id])->fetch_assoc();
        return $row ? StagingOrder::fromArray($row) : null;
    }

    public function findBySource(string $source, string $sourceOrderId): ?StagingOrder
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE source = ? AND source_order_id = ?";
        $row = $this->db->query($sql, [$source, $sourceOrderId])->fetch_assoc();
        return $row ? StagingOrder::fromArray($row) : null;
    }

    public function findByStatus(string $status, ?string $source = null): array
    {
        if ($source) {
            $sql = "SELECT * FROM {$this->tableName} WHERE status = ? AND source = ? ORDER BY created_at ASC";
            $rows = $this->db->query($sql, [$status, $source])->fetch_all();
        } else {
            $sql = "SELECT * FROM {$this->tableName} WHERE status = ? ORDER BY created_at ASC";
            $rows = $this->db->query($sql, [$status])->fetch_all();
        }
        return array_map(fn($row) => StagingOrder::fromArray($row), $rows);
    }

    public function updateStatus(int $id, string $status, ?string $error = null): void
    {
        if ($error) {
            $sql = "UPDATE {$this->tableName} SET status = ?, error_log = ? WHERE id = ?";
            $this->db->query($sql, [$status, $error, $id]);
        } else {
            $sql = "UPDATE {$this->tableName} SET status = ? WHERE id = ?";
            $this->db->query($sql, [$status, $id]);
        }
    }

    public function setFaSalesOrderNo(int $id, int $faSalesOrderNo): void
    {
        $sql = "UPDATE {$this->tableName} SET fa_sales_order_no = ? WHERE id = ?";
        $this->db->query($sql, [$faSalesOrderNo, $id]);
    }
}
