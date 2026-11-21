<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\Models;

/**
 * Data model for a unified staged order from any import source.
 *
 * Carries source, source_order_id, customer/location references, totals,
 * and FA sales order mapping fields. Status lifecycle: staged → validated →
 * matched → processed → failed.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-022-001 staging_orders table
 * @BABOK Related: FR-ISU-022-002 source column
 * @BABOK Related: FR-ISU-022-004 fa_sales_order_no field
 */
class StagingOrder
{
    private ?int $id;
    private string $source;
    private ?string $sourceOrderId;
    private ?string $customerSourceId;
    private ?string $locationSourceId;
    private ?string $customerName;
    private ?float $amount;
    private ?string $currency;
    private ?string $status;
    private ?string $paymentMethod;
    private ?string $rawJson;
    private ?int $faSalesOrderNo;
    private ?string $errorLog;
    private ?\DateTimeInterface $sourceUpdatedAt;
    private ?\DateTimeInterface $createdAt;
    private ?\DateTimeInterface $updatedAt;

    public function __construct(string $source)
    {
        $this->source = $source;
        $this->id = null;
        $this->status = 'staged';
        $this->sourceOrderId = null;
        $this->customerSourceId = null;
        $this->locationSourceId = null;
        $this->customerName = null;
        $this->amount = null;
        $this->currency = null;
        $this->paymentMethod = null;
        $this->rawJson = null;
        $this->faSalesOrderNo = null;
        $this->errorLog = null;
        $this->sourceUpdatedAt = null;
        $this->createdAt = null;
        $this->updatedAt = null;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getSource(): string { return $this->source; }

    public function getSourceOrderId(): ?string { return $this->sourceOrderId; }
    public function setSourceOrderId(?string $id): void { $this->sourceOrderId = $id; }

    public function getCustomerSourceId(): ?string { return $this->customerSourceId; }
    public function setCustomerSourceId(?string $id): void { $this->customerSourceId = $id; }

    public function getLocationSourceId(): ?string { return $this->locationSourceId; }
    public function setLocationSourceId(?string $id): void { $this->locationSourceId = $id; }

    public function getCustomerName(): ?string { return $this->customerName; }
    public function setCustomerName(?string $name): void { $this->customerName = $name; }

    public function getAmount(): ?float { return $this->amount; }
    public function setAmount(?float $amount): void { $this->amount = $amount; }

    public function getCurrency(): ?string { return $this->currency; }
    public function setCurrency(?string $currency): void { $this->currency = $currency; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getPaymentMethod(): ?string { return $this->paymentMethod; }
    public function setPaymentMethod(?string $method): void { $this->paymentMethod = $method; }

    public function getRawJson(): ?string { return $this->rawJson; }
    public function setRawJson(?string $json): void { $this->rawJson = $json; }

    public function getFaSalesOrderNo(): ?int { return $this->faSalesOrderNo; }
    public function setFaSalesOrderNo(?int $no): void { $this->faSalesOrderNo = $no; }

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
            'source_order_id' => $this->sourceOrderId,
            'customer_source_id' => $this->customerSourceId,
            'location_source_id' => $this->locationSourceId,
            'customer_name' => $this->customerName,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'payment_method' => $this->paymentMethod,
            'raw_json' => $this->rawJson,
            'fa_sales_order_no' => $this->faSalesOrderNo,
            'error_log' => $this->errorLog,
            'source_updated_at' => $this->sourceUpdatedAt ? $this->sourceUpdatedAt->format('Y-m-d H:i:s') : null,
        ];
    }

    public static function fromArray(array $data): self
    {
        $order = new self($data['source'] ?? 'unknown');
        if (isset($data['id'])) $order->setId((int)$data['id']);
        if (isset($data['source_order_id'])) $order->setSourceOrderId($data['source_order_id']);
        if (isset($data['customer_source_id'])) $order->setCustomerSourceId($data['customer_source_id']);
        if (isset($data['location_source_id'])) $order->setLocationSourceId($data['location_source_id']);
        if (isset($data['customer_name'])) $order->setCustomerName($data['customer_name']);
        if (isset($data['amount'])) $order->setAmount((float)$data['amount']);
        if (isset($data['currency'])) $order->setCurrency($data['currency']);
        if (isset($data['status'])) $order->setStatus($data['status']);
        if (isset($data['payment_method'])) $order->setPaymentMethod($data['payment_method']);
        if (isset($data['raw_json'])) $order->setRawJson($data['raw_json']);
        if (isset($data['fa_sales_order_no'])) $order->setFaSalesOrderNo((int)$data['fa_sales_order_no']);
        if (isset($data['error_log'])) $order->setErrorLog($data['error_log']);
        if (isset($data['source_updated_at'])) $order->setSourceUpdatedAt(new \DateTimeImmutable($data['source_updated_at']));
        return $order;
    }
}
