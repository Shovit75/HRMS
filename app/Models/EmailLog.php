<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $fillable = [
        'message_id',
        'status',
        'subject',
        'recipent_email',
        'sending_domain',
        'sending_stream',
        'event_timestamp',
        'event_id',
    ];

    protected $casts = [
        'event_timestamp' => 'datetime',
    ];
}

