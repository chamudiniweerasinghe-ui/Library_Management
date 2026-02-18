<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LibraryItem extends Model
{
    use HasFactory;

    protected $table = 'library_items';

    protected $fillable = [
        'title','author','isbn','type','genre','description','cover_image',
        'publisher','published_year','total_copies','available_copies',
        'language','pages','tags','status'
    ];

    protected $casts = ['tags' => 'array'];

    public function readingProgress() {
        return $this->hasMany(ReadingProgress::class);
    }
}
