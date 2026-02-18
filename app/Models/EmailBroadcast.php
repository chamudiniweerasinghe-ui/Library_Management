<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailBroadcast extends Model
{
    protected $fillable = ['admin_id','subject','message','recipients','recipient_ids','sent_at'];
    protected $casts = ['sent_at' => 'datetime', 'recipient_ids' => 'array'];
    public function admin() { return $this->belongsTo(User::class, 'admin_id'); }
}
