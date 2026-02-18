<?php
// app/Models/User.php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $fillable = ['name','username','email','password','role','preferences','avatar'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'preferences' => 'array'];

    public function readingProgress() { return $this->hasMany(ReadingProgress::class); }
    public function bookRequests()    { return $this->hasMany(BookRequest::class); }
    public function isAdmin()         { return $this->role === 'admin'; }
}
