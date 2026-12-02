<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaySpend extends Model
{
    protected $table = 'day_spends';

    protected $fillable = ['for_date', 'item', 'amount', 'need', 'note'];

    protected $casts = ['for_date' => 'date', 'amount' => 'decimal:2', 'need' => 'boolean'];
}
