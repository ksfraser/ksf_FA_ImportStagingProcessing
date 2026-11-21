<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\DAO;

use ksfraser\FrontAccounting\ImportStaging\Models\StagingCoupon;

/**
 * DAO for the staging_coupons table.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-025-001 staging_coupons table
 */
class StagingCouponDAO
{
    private string $tablePrefix;
    private string $tableName;
    private \ksf_ModulesDAO $db;

    public function __construct(string $tablePrefix, \ksf_ModulesDAO $db)
    {
        $this->tablePrefix = $tablePrefix;
        $this->tableName = $tablePrefix . 'staging_coupons';
        $this->db = $db;
    }

    public function ensureTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->tableName} (
            id INT(11) NOT NULL AUTO_INCREMENT,
            source VARCHAR(32) NOT NULL,
            source_coupon_id VARCHAR(64) DEFAULT NULL,
            code VARCHAR(100) DEFAULT NULL,
            type VARCHAR(32) DEFAULT NULL,
            amount DECIMAL(15,2) DEFAULT NULL,
            usage_limit INT(11) DEFAULT NULL,
            expiry_date DATE DEFAULT NULL,
            status VARCHAR(16) NOT NULL DEFAULT 'staged',
            raw_json LONGTEXT DEFAULT NULL,
            error_log TEXT DEFAULT NULL,
            source_updated_at DATETIME DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_source (source),
            KEY idx_source_coupon (source, source_coupon_id),
            KEY idx_code (code),
            KEY idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql);
    }

    public function insert(StagingCoupon $coupon): int
    {
        $this->ensureTableExists();
        $sql = "INSERT INTO {$this->tableName}
            (source, source_coupon_id, code, type, amount, usage_limit, expiry_date,
             status, raw_json, source_updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $coupon->getSource(),
            $coupon->getSourceCouponId(),
            $coupon->getCode(),
            $coupon->getType(),
            $coupon->getAmount(),
            $coupon->getUsageLimit(),
            $coupon->getExpiryDate(),
            $coupon->getStatus(),
            $coupon->getRawJson(),
            $coupon->getSourceUpdatedAt() ? $coupon->getSourceUpdatedAt()->format('Y-m-d H:i:s') : null,
        ]);
        $id = (int)db_insert_id();
        $coupon->setId($id);
        return $id;
    }

    public function findById(int $id): ?StagingCoupon
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id = ?";
        $row = $this->db->query($sql, [$id])->fetch_assoc();
        return $row ? StagingCoupon::fromArray($row) : null;
    }

    public function findBySource(string $source, string $sourceCouponId): ?StagingCoupon
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE source = ? AND source_coupon_id = ?";
        $row = $this->db->query($sql, [$source, $sourceCouponId])->fetch_assoc();
        return $row ? StagingCoupon::fromArray($row) : null;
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
        return array_map(fn($row) => StagingCoupon::fromArray($row), $rows);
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
}
