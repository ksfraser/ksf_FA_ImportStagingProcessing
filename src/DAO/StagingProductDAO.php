<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\DAO;

use ksfraser\FrontAccounting\ImportStaging\Models\StagingProduct;

/**
 * DAO for the staging_products table.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-024-001 staging_products table
 * @BABOK Related: FR-ISU-024-004 fa_stock_id field
 */
class StagingProductDAO
{
    private string $tablePrefix;
    private string $tableName;
    private \ksf_ModulesDAO $db;

    public function __construct(string $tablePrefix, \ksf_ModulesDAO $db)
    {
        $this->tablePrefix = $tablePrefix;
        $this->tableName = $tablePrefix . 'staging_products';
        $this->db = $db;
    }

    public function ensureTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->tableName} (
            id INT(11) NOT NULL AUTO_INCREMENT,
            source VARCHAR(32) NOT NULL,
            source_product_id VARCHAR(64) DEFAULT NULL,
            sku VARCHAR(100) DEFAULT NULL,
            name VARCHAR(255) DEFAULT NULL,
            description TEXT DEFAULT NULL,
            price DECIMAL(15,2) DEFAULT NULL,
            weight DECIMAL(10,2) DEFAULT NULL,
            categories JSON DEFAULT NULL,
            images JSON DEFAULT NULL,
            status VARCHAR(16) NOT NULL DEFAULT 'staged',
            raw_json LONGTEXT DEFAULT NULL,
            fa_stock_id INT(11) DEFAULT NULL,
            error_log TEXT DEFAULT NULL,
            source_updated_at DATETIME DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_source (source),
            KEY idx_source_product (source, source_product_id),
            KEY idx_sku (sku),
            KEY idx_status (status),
            KEY idx_fa_stock (fa_stock_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql);
    }

    public function insert(StagingProduct $product): int
    {
        $this->ensureTableExists();
        $sql = "INSERT INTO {$this->tableName}
            (source, source_product_id, sku, name, description, price, weight,
             categories, images, status, raw_json, source_updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $product->getSource(),
            $product->getSourceProductId(),
            $product->getSku(),
            $product->getName(),
            $product->getDescription(),
            $product->getPrice(),
            $product->getWeight(),
            json_encode($product->getCategories()),
            json_encode($product->getImages()),
            $product->getStatus(),
            $product->getRawJson(),
            $product->getSourceUpdatedAt() ? $product->getSourceUpdatedAt()->format('Y-m-d H:i:s') : null,
        ]);
        $id = (int)db_insert_id();
        $product->setId($id);
        return $id;
    }

    public function findById(int $id): ?StagingProduct
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id = ?";
        $row = $this->db->query($sql, [$id])->fetch_assoc();
        return $row ? StagingProduct::fromArray($row) : null;
    }

    public function findBySource(string $source, string $sourceProductId): ?StagingProduct
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE source = ? AND source_product_id = ?";
        $row = $this->db->query($sql, [$source, $sourceProductId])->fetch_assoc();
        return $row ? StagingProduct::fromArray($row) : null;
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
        return array_map(fn($row) => StagingProduct::fromArray($row), $rows);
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

    public function setFaStockId(int $id, int $faStockId): void
    {
        $sql = "UPDATE {$this->tableName} SET fa_stock_id = ? WHERE id = ?";
        $this->db->query($sql, [$faStockId, $id]);
    }
}
