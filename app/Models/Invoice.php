<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
    'client_id',
    'date',
    'total',
];

public function client()
{
    return $this->belongsTo(Client::class);
}

public function items()
{
    return $this->hasMany(InvoiceItem::class);
}

}
