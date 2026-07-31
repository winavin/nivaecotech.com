<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $address_line_1
 * @property string|null $address_line_2
 * @property string|null $city
 * @property string|null $state
 * @property string|null $postal_code
 * @property string|null $country
 * @property string|null $bank_name
 * @property string|null $account_holder_name
 * @property string|null $account_number
 * @property string|null $ifsc_code
 * @property string|null $branch_name
 * @property string|null $pan_number
 * @property string|null $gst_number
 * @property string|null $aadhar_number
 * @property VerificationStatus $verification_status
 * @property string|null $verification_note
 * @property Carbon|null $verified_at
 * @property int|null $verified_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class UserDetail extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'branch_name',
        'pan_number',
        'gst_number',
        'aadhar_number',
        'verification_status',
        'verification_note',
        'verified_at',
        'verified_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'verification_status' => VerificationStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Get the user owning this detail profile.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get user who verified these details.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Register media collections for user details.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('pan_card')
            ->singleFile();

        $this->addMediaCollection('gst_certificate')
            ->singleFile();

        $this->addMediaCollection('aadhar_card')
            ->singleFile();

        $this->addMediaCollection('bank_proof')
            ->singleFile();
    }

    public function getPanCardUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('pan_card') ?: null;
    }

    public function getGstCertificateUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('gst_certificate') ?: null;
    }

    public function getAadharCardUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('aadhar_card') ?: null;
    }

    public function getBankProofUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('bank_proof') ?: null;
    }

    public function isVerified(): bool
    {
        return $this->verification_status === VerificationStatus::Verified;
    }

    public function isToBeVerified(): bool
    {
        return $this->verification_status === VerificationStatus::ToBeVerified;
    }

    public function isRejected(): bool
    {
        return $this->verification_status === VerificationStatus::Rejected;
    }
}
