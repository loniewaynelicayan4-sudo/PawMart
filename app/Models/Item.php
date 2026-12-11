<?php

namespace App\Models;

use App\Support\Money;

/**
 * A product posted for sale. Carries its category and seller names so views need no extra queries.
 */
class Item
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_SOLD      = 'sold';

    public function __construct(
        private int $id,
        private int $userId,
        private int $categoryId,
        private string $name,
        private string $description,
        private float $price,
        private int $stock,
        private ?string $image,
        private string $status,
        private string $createdAt = '',
        private string $categoryName = '',
        private string $categorySlug = '',
        private string $sellerName = '',
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (int) $row['user_id'],
            (int) $row['category_id'],
            (string) $row['name'],
            (string) $row['description'],
            (float) $row['price'],
            (int) $row['stock'],
            $row['image'] !== null ? (string) $row['image'] : null,
            (string) $row['status'],
            (string) ($row['created_at'] ?? ''),
            (string) ($row['category_name'] ?? ''),
            (string) ($row['category_slug'] ?? ''),
            (string) ($row['seller_name'] ?? ''),
        );
    }

    public function getId(): int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getCategoryId(): int { return $this->categoryId; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }
    public function getImage(): ?string { return $this->image; }
    public function getStatus(): string { return $this->status; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getCategoryName(): string { return $this->categoryName; }
    public function getCategorySlug(): string { return $this->categorySlug; }
    public function getSellerName(): string { return $this->sellerName; }

    public function getPriceFormatted(): string
    {
        return Money::format($this->price);
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE && $this->stock > 0;
    }

    public function getStatusLabel(): string
    {
        return $this->isAvailable() ? 'Available' : 'Sold out';
    }

    public function isOwnedBy(int $userId): bool
    {
        return $this->userId === $userId;
    }

    /** Uploaded photo if there is one, otherwise the illustration for the item's category. */
    public function getImageUrl(): string
    {
        if ($this->image) {
            return asset('uploads/items/'.$this->image);
        }

        return asset('images/categories/'.($this->categorySlug ?: 'dogs').'.svg');
    }
}
