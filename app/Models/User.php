<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements JWTSubject, MustVerifyEmail
{
    use HasApiTokens, Notifiable, SoftDeletes, HasRoles;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'phone',
        'password',
        'status',
        'avatar',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the identifier that will be stored in the JWT subject claim.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return custom claims to be added to the JWT token.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'user_id' => $this->id,
            'name'    => $this->name,
            'email'   => $this->email,
            'role'    => $this->getRoleNames()->first(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function exerciseSessions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ExerciseSession::class);
    }

    public function listeningLessons(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ListeningLesson::class);
    }

    public function vocabularies(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Role Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Assign a role to the user on both 'web' and 'api' guards.
     * Ensures the user can access both web (session) and API (JWT) routes.
     */
    public function assignRoleForAllGuards(string $roleName): self
    {
        foreach (['web', 'api'] as $guard) {
            $role = \Spatie\Permission\Models\Role::where('name', $roleName)
                ->where('guard_name', $guard)
                ->first();
            if ($role && !$this->hasRole($roleName, $guard)) {
                $this->assignRole($role);
            }
        }
        return $this;
    }

    /**
     * Sync roles for the user on both 'web' and 'api' guards.
     */
    public function syncRolesForAllGuards(string $roleName): self
    {
        foreach (['web', 'api'] as $guard) {
            $role = \Spatie\Permission\Models\Role::where('name', $roleName)
                ->where('guard_name', $guard)
                ->first();
            if ($role) {
                $this->roles()->where('guard_name', $guard)->detach();
                $this->assignRole($role);
            }
        }
        $this->unsetRelation('roles');
        return $this;
    }
}