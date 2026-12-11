<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Laravel\Scout\Searchable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\VerifEmail;
use Override;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, Searchable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'foto',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role,
        ];
    }

    public function toSearchableArray()
    {
        $namaEmail = explode('@', $this->email)[0] ?? '';
        $emailBersih = preg_replace('/[0-9._-]+/', '', $namaEmail);
        $emailBersih = trim(preg_replace('/\s+/','', $emailBersih));

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_username' => $namaEmail,
            'email_clean' => $emailBersih,
        ];
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifEmail);
    }
}
