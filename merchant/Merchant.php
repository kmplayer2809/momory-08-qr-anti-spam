<?php
declare(strict_types=1);

namespace WalletDemo\Merchant;

/** Merchant nhận thanh toán bằng QR. */
final class Merchant
{
    public const ACTIVE = 'active';
    public const SUSPENDED = 'suspended';

    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $status = self::ACTIVE,
        public readonly int $dailyLimitVnd = 200_000_000,
    ) {
    }

    public function canAcceptPayments(): bool
    {
        return $this->status === self::ACTIVE;
    }

    public function canAccept(int $amountVnd, int $receivedTodayVnd): bool
    {
        return $this->canAcceptPayments() && $receivedTodayVnd + $amountVnd <= $this->dailyLimitVnd;
    }

    public function suspend(): self
    {
        return new self($this->id, $this->name, self::SUSPENDED, $this->dailyLimitVnd);
    }
}


// == ghi chú thay đổi ==
// - Thêm hạn mức nhận tiền theo ngày
// - Chuẩn hoá tên doanh nghiệp
// - Sửa mã merchant sinh từ mã số thuế
// - Chuẩn hoá tên doanh nghiệp
// - Chuẩn hoá tên doanh nghiệp
// - Chuẩn hoá tên doanh nghiệp
// - Kiểm tra email liên hệ khi đăng ký
// - Sửa mã merchant sinh từ mã số thuế
