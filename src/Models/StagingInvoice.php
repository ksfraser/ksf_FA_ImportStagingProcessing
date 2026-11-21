<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\Models;

/**
 * Data model for a unified staged invoice from any import source.
 *
 * Carries source, source_invoice_id, customer/location references, totals,
 * due date, and FA sales invoice mapping fields.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-023-001 staging_invoices table
 * @BABOK Related: FR-ISU-023-004 fa_invoice_no field
 */
class StagingInvoice
{
    private ?int $id;
    private string $source;
    private ?string $sourceInvoiceId;
    private ?string $customerSourceId;
    private ?string $locationSourceId;
    private ?string $customerName;
    private ?float $amount;
    private ?string $currency;
    private ?string $status;
    private ?string $paymentMethod;
    private ?string $dueDate;
    private ?string $rawJson;
    private ?int $faInvoiceNo;
    private ?string $errorLog;
    private ?\DateTimeInterface $sourceUpdatedAt;
    private ?\DateTimeInterface $createdAt;
    private ?\DateTimeInterface $updatedAt;

    public function __construct(string $source)
    {
        $this->source = $source;
        $this->id = null;
        $this->status = 'staged';
        $this->sourceInvoiceId = null;
        $this->customerSourceId = null;
        $this->locationSourceId = null;
        $this->customerName = null;
        $this->amount = null;
        $this->currency = null;
        $this->paymentMethod = null;
        $this->dueDate = null;
        $this->rawJson = null;
        $this->faInvoiceNo = null;
        $this->errorLog = null;
        $this->sourceUpdatedAt = null;
        $this->createdAt = null;
        $this->updatedAt = null;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getSource(): string { return $this->source; }

    public function getSourceInvoiceId(): ?string { return $this->sourceInvoiceId; }
    public function setSourceInvoiceId(?string $id): void { $this->sourceInvoiceId = $id; }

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

    public function getDueDate(): ?string { return $this->dueDate; }
    public function setDueDate(?string $date): void { $this->dueDate = $date; }

    public function getRawJson(): ?string { return $this->rawJson; }
    public function setRawJson(?string $json): void { $this->rawJson = $json; }

    public function getFaInvoiceNo(): ?int { return $this->faInvoiceNo; }
    public function setFaInvoiceNo(?int $no): void { $this->faInvoiceNo = $no; }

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
            'source_invoice_id' => $this->sourceInvoiceId,
            'customer_source_id' => $this->customerSourceId,
            'location_source_id' => $this->locationSourceId,
            'customer_name' => $this->customerName,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'payment_method' => $this->paymentMethod,
            'due_date' => $this->dueDate,
            'raw_json' => $this->rawJson,
            'fa_invoice_no' => $this->faInvoiceNo,
            'error_log' => $this->errorLog,
            'source_updated_at' => $this->sourceUpdatedAt ? $this->sourceUpdatedAt->format('Y-m-d H:i:s') : null,
        ];
    }

    public static function fromArray(array $data): self
    {
        $invoice = new self($data['source'] ?? 'unknown');
        if (isset($data['id'])) $invoice->setId((int)$data['id']);
        if (isset($data['source_invoice_id'])) $invoice->setSourceInvoiceId($data['source_invoice_id']);
        if (isset($data['customer_source_id'])) $invoice->setCustomerSourceId($data['customer_source_id']);
        if (isset($data['location_source_id'])) $invoice->setLocationSourceId($data['location_source_id']);
        if (isset($data['customer_name'])) $invoice->setCustomerName($data['customer_name']);
        if (isset($data['amount'])) $invoice->setAmount((float)$data['amount']);
        if (isset($data['currency'])) $invoice->setCurrency($data['currency']);
        if (isset($data['status'])) $invoice->setStatus($data['status']);
        if (isset($data['payment_method'])) $invoice->setPaymentMethod($data['payment_method']);
        if (isset($data['due_date'])) $invoice->setDueDate($data['due_date']);
        if (isset($data['raw_json'])) $invoice->setRawJson($data['raw_json']);
        if (isset($data['fa_invoice_no'])) $invoice->setFaInvoiceNo((int)$data['fa_invoice_no']);
        if (isset($data['error_log'])) $invoice->setErrorLog($data['error_log']);
        if (isset($data['source_updated_at'])) $invoice->setSourceUpdatedAt(new \DateTimeImmutable($data['source_updated_at']));
        return $invoice;
    }
}
