<?php

namespace App\Models;

use App\Events\DonationCompleted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Donation extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const METHOD_MPESA = 'mpesa';

    public const METHOD_PAYSTACK = 'paystack';

    public const METHOD_PAYPAL = 'paypal';

    public const FREQUENCY_ONE_TIME = 'one_time';

    public const FREQUENCY_MONTHLY = 'monthly';

    public const FREQUENCIES = [self::FREQUENCY_ONE_TIME, self::FREQUENCY_MONTHLY];

    /**
     * The attributes that are mass assignable.
     *
     * Reference, payment method, gateway references and status are included
     * on purpose: the controllers set them explicitly after validation, never
     * straight from request input.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reference',
        'name',
        'email',
        'phone',
        'amount',
        'currency',
        'frequency',
        'is_recurring',
        'recurring_plan',
        'purpose',
        'note',
        'payment_method',
        'status',
        'gateway_reference',
        'provider_reference',
        'merchant_request_id',
        'checkout_request_id',
        'result_desc',
        'paid_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'is_recurring' => 'boolean',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $donation): void {
            if (blank($donation->reference)) {
                $donation->reference = self::newReference();
            }
        });
    }

    public static function newReference(): string
    {
        return 'HOCAN-'.now()->format('Ymd').'-'.strtoupper(Str::random(8));
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Mark the donation as paid. Only ever called from a verified gateway
     * response (Paystack webhook/callback or the Safaricom callback).
     */
    public function markCompleted(?string $providerReference = null, ?string $description = null): void
    {
        $wasCompleted = $this->status === self::STATUS_COMPLETED;

        $this->update([
            'status' => self::STATUS_COMPLETED,
            'provider_reference' => $providerReference ?: $this->provider_reference,
            'result_desc' => $description ?: $this->result_desc,
            'paid_at' => $this->paid_at ?? now(),
        ]);

        // Only the transition into "completed" thanks the donor; a duplicate
        // webhook or a retried capture must not send a second receipt.
        if (! $wasCompleted && $this->status === self::STATUS_COMPLETED) {
            DonationCompleted::dispatch($this);
        }
    }

    public function markFailed(?string $description = null): void
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'result_desc' => $description ?: $this->result_desc,
        ]);
    }
}
