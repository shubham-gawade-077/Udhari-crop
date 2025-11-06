<?php
namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'userable_id',
        'userable_type',
        'name',
        'email',
        'email_verified_at',
        'password',
        'role_id',
        'phone',
        'remember_token',
        'created_at',
        'updated_at',
        'username',
        'profile_image',
        'roleType',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
    /**
     * Get the parent userable model (staff profile, etc.) using userable_id and userable_type.
     */
    public function userable()
    {
        return $this->morphTo();
    }

    /**
     * Get the staff profile for this user (direct foreign key, if exists).
     */
    public function staffProfile()
    {
        return $this->belongsTo(StaffProfile::class, 'userable_id');
    }
}
