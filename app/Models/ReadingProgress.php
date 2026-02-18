<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingProgress extends Model
{
    protected $table = 'reading_progress';

    protected $fillable = [
        'user_id','library_item_id','status','progress_percent',
        'current_page','started_at','completed_at','rating','review'
    ];

    protected $casts = ['started_at' => 'datetime', 'completed_at' => 'datetime'];

    public function user()        { return $this->belongsTo(User::class); }
    public function libraryItem() { return $this->belongsTo(LibraryItem::class); }
}
