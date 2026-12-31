<?php

/**
 * Tujuan file: Model Eloquent untuk tabel stores yang merepresentasikan toko UMKM,
 * status verifikasi, rekening pencairan, dan saldo wallet.
 */

namespace App\Models;

use App\Enums\StoreStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'primary_category_id',
        'name',
        'slug',
        'description',
        'logo_path',
        'banner_path',
        'identity_doc_path',
        'city_id',
        'city_name',
        'address',
        'operating_hours',
        'status',
        'is_open',
        'rejection_reason',
        'suspension_reason',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'wallet_balance',
        'rating_avg',
        'verified_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'status' => StoreStatus::class,
        'is_open' => 'boolean',
        'wallet_balance' => 'decimal:2',
        'rating_avg' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    /**
     * Relasi ke pengguna pemilik toko.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke kategori utama usaha toko.
     */
    public function primaryCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'primary_category_id');
    }

    /**
     * Relasi ke kota asal pengiriman toko.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Relasi ke seluruh produk milik toko.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Relasi ke pesanan yang diterima toko.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relasi ke voucher diskon milik toko.
     */
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }

    /**
     * Relasi ke catatan pengeluaran operasional toko.
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(StoreExpense::class);
    }

    /**
     * Relasi ke mutasi saldo wallet toko.
     */
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /**
     * Relasi ke pengajuan pencairan dana toko.
     */
    public function payoutRequests(): HasMany
    {
        return $this->hasMany(PayoutRequest::class);
    }

    /**
     * Relasi ke tiket komplain/retur pembeli terhadap toko.
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
