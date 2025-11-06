<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'payment_method',
        'snap_token',
        'subtotal',
        'total_price',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Belongs to user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Has many order items.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Has many Midtrans transactions.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function midtransTransactions()
    {
        return $this->hasMany(MidtransTransaction::class);
    }

    /**
     * Get latest Midtrans transaction.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function latestMidtransTransaction()
    {
        return $this->hasOne(MidtransTransaction::class)->latestOfMany();
    }
}
