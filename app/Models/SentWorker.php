<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SentWorker extends Model
{
    protected $table = 'sent_workers';

    protected $fillable = ['worker_name', 'field_name', 'monthly_gift', 'last_letter', 'newsletter', 'sending_church', 'prayer_need'];

    protected $casts = ['monthly_gift' => 'decimal:2', 'last_letter' => 'date', 'newsletter' => 'boolean'];
}
