<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "name", "email", "password", "role", "phone", 
        "specialization", "is_active"
    ];

    protected $hidden = ["password", "remember_token"];

    protected function casts(): array {
        return [
            "email_verified_at" => "datetime",
            "password" => "hashed",
        ];
    }

    public function appointments() {
        return $this->hasMany(Appointment::class, "doctor_id");
    }

    public function isAdmin() { return $this->role === "admin"; }
    public function isDoctor() { return $this->role === "doctor"; }
    public function isReceptionist() { return $this->role === "receptionist"; }
}