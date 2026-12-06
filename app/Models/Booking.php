<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_pesanan',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'accommodation_id',
        'corporate_package_id',
        'pemesan_nama',
        'pemesan_telp',
        'pemesan_email',
        'nama_tamu',
        'check_in_date',
        'check_out_date',
        'reschedule_check_in',
        'reschedule_check_out',
        'malam',
        'jumlah_pax',
        'tambahan_anak',
        'tambahan_dewasa',
        'total',
        'metode_pembayaran',
        'payment_payload',
        'payment_expired_at',
        'status',
    ];

    protected $casts = [
        'check_in_date' => 'date:Y-m-d',
        'check_out_date' => 'date:Y-m-d',
        'reschedule_check_in' => 'date:Y-m-d',
        'reschedule_check_out' => 'date:Y-m-d',
        'payment_payload' => 'array',
        'payment_expired_at' => 'datetime',
    ];

    public function accommodation()
    {
        return $this->belongsTo(Accommodation::class);
    }

    public function corporatePackage()
    {
        return $this->belongsTo(CorporatePackage::class);
    }
}
