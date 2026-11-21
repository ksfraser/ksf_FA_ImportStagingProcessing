<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\Models;

/**
 * Data model for a unified staged product from any import source.
 *
 * Carries source, source_product_id, SKU, name, description, price,
 * categories, and FA stock_master mapping fields.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-024-001 staging_products table
 * @BABOK Related: FR-ISU-024-004 fa_stock_id field
 */
class StagingProduct
{
    private ?int $id;
    private string $source;
    private ?string $sourceProductId;
    private ?string $sku;
    private ?string $name;
    private ?string $description;
    private ?float $price;
    private ?float $weight;
    private array $categories = [];
    private array $images = [];
    private string $status = 'staged';
    private ?string $rawJson;
    private ?int $faStockId;
    private ?string $errorLog;
    private ?\DateTimeInterface $sourceUpdatedAt;
    private ?\DateTimeInterface $createdAt;
    private ?\DateTimeInterface $updatedAt;

    public function __construct(string $source)
    {
        $this->source = $source;
        $this->id = null;
        $this->sourceProductId = null;
        $this->sku = null;
        $this->name = null;
        $this->description = null;
        $this->price = null;
        $this->weight = null;
        $this->rawJson = null;
        $this->faStockId = null;
        $this->errorLog = null;
        $this->sourceUpdatedAt = null;
        $this->createdAt = null;
        $this->updatedAt = null;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getSource(): string { return $this->source; }

    public function getSourceProductId(): ?string { return $this->sourceProductId; }
    public function setSourceProductId(?string $id): void { $this->sourceProductId = $id; }

    public function getSku(): ?string { return $this->sku; }
    public function setSku(?string $sku): void { $this->sku = $sku; }

    public function getName(): ?string { return $this->name; }
    public function setName(?string $name): void { $this->name = $name; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $desc): void { $this->description = $desc; }

    public function getPrice(): ?float { return $this->price; }
    public function setPrice(?float $price): void { $this->price = $price; }

    public function getWeight(): ?float { return $this->weight; }
    public function setWeight(?float $weight): void { $this->weight = $weight; }

    public function getCategories(): array { return $this->categories; }
    public function setCategories(array $cats): void { $this->categories = $cats; }

    public function getImages(): array { return $this->images; }
    public function setImages(array $imgs): void { $this->images = $imgs; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getRawJson(): ?string { return $this->rawJson; }
    public function setRawJson(?string $json): void { $this->rawJson = $json; }

    public function getFaStockId(): ?int { return $this->faStockId; }
    public function setFaStockId(?int $id): void { $this->faStockId = $id; }

    public function getErrorLog(): ?string { return $this->errorLog; }
    public function setErrorLog(?string $log): void { $this->errorLog = $log; }

    public function getSourceUpdatedAt(): ?\DateTimeInterface { return $this->sourceUpdatedAt; }
    public function setSourceUpdatedAt(?\DateTimeInterface $dt): void { $this->sourceUpdatedAt = $dt; }

    public function getCreatedAt(): ?\DateTimeInterface { return $this->createdAt; }
    public function setCreatedAt(?\DateTimeInterface $dt): void { $this->createdAt = $dt; }

    public function getUpdatedAt(): ?\DateTimeInterface { return $this->updatedAt; }
    public function setUpdatedAt(?\DateTimeInterface $dt): void { $this->updatedAt = $dt; }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'source' => $this->source,
            'source_product_id' => $this->sourceProductId,
            'sku' => $this->sku,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'weight' => $this->weight,
            'categories' => $this->categories,
            'images' => $this->images,
            'raw_json' => $this->rawJson,
            'fa_stock_id' => $this->faStockId,
            'error_log' => $this->errorLog,
            'source_updated_at' => $this->sourceUpdatedAt ? $this->sourceUpdatedAt->format('Y-m-d H:i:s') : null,
        ];
    }

    public static function fromArray(array $data): self
    {
        $product = new self($data['source'] ?? 'unknown');
        if (isset($data['id'])) $product->setId((int)$data['id']);
        if (isset($data['source_product_id'])) $product->setSourceProductId($data['source_product_id']);
        if (isset($data['sku'])) $product->setSku($data['sku']);
        if (isset($data['name'])) $product->setName($data['name']);
        if (isset($data['description'])) $product->setDescription($data['description']);
        if (isset($data['price'])) $product->setPrice((float)$data['price']);
        if (isset($data['weight'])) $product->setWeight((float)$data['weight']);
        if (isset($data['categories'])) $product->setCategories($data['categories']);
        if (isset($data['images'])) $product->setImages($data['images']);
        if (isset($data['raw_json'])) $product->setRawJson($data['raw_json']);
        if (isset($data['fa_stock_id'])) $product->setFaStockId((int)$data['fa_stock_id']);
        if (isset($data['error_log'])) $product->setErrorLog($data['error_log']);
        if (isset($data['source_updated_at'])) $product->setSourceUpdatedAt(new \DateTimeImmutable($data['source_updated_at']));
        return $product;
    }
}
