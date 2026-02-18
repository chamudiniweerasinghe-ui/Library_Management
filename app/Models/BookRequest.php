<?php
// app/Models/BookRequest.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BookRequest extends Model {
    protected $fillable = ['user_id','title','author','type','reason','status','admin_note'];
    public function user() { return $this->belongsTo(User::class); }
}
