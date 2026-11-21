<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\ImportStaging\Models;

/**
 * Data model for a unified staged coupon/discount from any import source.
 *
 * Carries source, source_coupon_id, code, type, amount, usage limit, expiry,
 * and raw_json preserving source-specific fields.
 *
 * @since 2.0.0
 * @BABOK Related: FR-ISU-025-001 staging_coupons/staging_discounts table
 * @BABOK Related: FR-ISU-025-002 normalized coupon/discount fields
 */
class StagingCoupon
{
    private ?int $id;
    private string $source;
    private ?string $sourceCouponId;
    private ?string $code;
    private ?string $type;
    private ?float $amount;
    private ?int $usageLimit;
    private ?string $expiryDate;
    private ?string $rawJson;
    private string $status = 'staged';
    private ?string $errorLog;
    private ?\DateTimeInterface $sourceUpdatedAt;
    private ?\DateTimeInterface $createdAt;
    private ?\DateTimeInterface $updatedAt;

    public function __construct(string $source)
    {
        $this->source = $source;
        $this->id = null;
        $this->sourceCouponId = null;
        $this->code = null;
        $this->type = null;
        $this->amount = null;
        $this->usageLimit = null;
        $this->expiryDate = null;
        $this->rawJson = null;
        $this->errorLog = null;
        $this->sourceUpdatedAt = null;
        $this->createdAt = null;
        $this->updatedAt = null;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getSource(): string { return $this->source; }

    public function getSourceCouponId(): ?string { return $this->sourceCouponId; }
    public function setSourceCouponId(?string $id): void { $this->sourceCouponId = $id; }

    public function getCode(): ?string { return $this->code; }
    public function setCode(?string $code): void { $this->code = $code; }

    public function getType(): ?string { return $this->type; }
    public function setType(?string $type): void { $this->type = $type; }

    public function getAmount(): ?float { return $this->amount; }
    public function setAmount(?float $amount): void { $this->amount = $amount; }

    public function getUsageLimit(): ?int { return $this->usageLimit; }
    public function setUsageLimit(?int $limit): void { $this->usageLimit = $limit; }

    public function getExpiryDate(): ?string { return $this->expiryDate; }
    public function setExpiryDate(?string $date): void { $this->expiryDate = $date; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getRawJson(): ?string { return $this->rawJson; }
    public function setRawJson(?string $json): void { $this->rawJson = $json; }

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
            'source_coupon_id' => $this->sourceCouponId,
            'code' => $this->code,
            'type' => $this->type,
            'amount' => $this->amount,
            'usage_limit' => $this->usageLimit,
            'expiry_date' => $this->expiryDate,
            'status' => $this->status,
            'raw_json' => $this->rawJson,
            'error_log' => $this->errorLog,
            'source_updated_at' => $this->sourceUpdatedAt ? $this->sourceUpdatedAt->format('Y-m-d H:i:s') : null,
        ];
    }

    public static function fromArray(array $data): self
    {
        $coupon = new self($data['source'] ?? 'unknown');
        if (isset($data['id'])) $coupon->setId((int)$data['id']);
        if (isset($data['source_coupon_id'])) $coupon->setSourceCouponId($data['source_coupon_id']);
        if (isset($data['code'])) $coupon->setCode($data['code']);
        if (isset($data['type'])) $coupon->setType($data['type']);
        if (isset($data['amount'])) $coupon->setAmount((float)$data['amount']);
        if (isset($data['usage_limit'])) $coupon->setUsageLimit((int)$data['usage_limit']);
        if (isset($data['expiry_date'])) $coupon->setExpiryDate($data['expiry_date']);
        if (isset($data['status'])) $coupon->setStatus($data['status']);
        if (isset($data['raw_json'])) $coupon->setRawJson($data['raw_json']);
        if (isset($data['error_log'])) $coupon->setErrorLog($data['error_log']);
        if (isset($data['source_updated_at'])) $coupon->setSourceUpdatedAt(new \DateTimeImmutable($data['source_updated_at']));
        return $coupon;
    }
}
