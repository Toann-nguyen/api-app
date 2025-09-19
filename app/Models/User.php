<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use  HasApiTokens, HasFactory, Notifiable , SoftDeletes, HasRoles;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
   protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'date_of_birth',
        'gender',
        'address',
        'avatar',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
   protected function casts(): array
    {
        return [
            'date_of_birth'    => 'date',
            'email_verified_at' => 'datetime',
            'last_login_at'    => 'datetime',
            'created_at'       => 'datetime',
            'updated_at'       => 'datetime',
            'deleted_at'       => 'datetime',

        ];
    }

    /**
     *
     * su dung khi goi query User::active()->get();
     * @param mixed $query
     */
    public function scopeActive($query)
    {
        return $query()->where('status' , 'active');
    }

    public function scopeByRole($query, $role)
    {
        return $query()->where('role' , $role);
    }

    public function scopeVerified($query)
    {
        return $query()->Arr::whereNotNull('email_verified_at');
    }

    // relationships
    /**
     * ghi lai moi hanh dong user
     */
    public function activityLog()
    {
        return $this->hasMany(UserActivityLog::class);
    }
    /**
     * input permission
     *
     * kiem tra permission() trong bang "name" co permission khong
     * neu khong thi exists()
     * @param mixed $permission
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

}