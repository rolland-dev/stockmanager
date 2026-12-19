<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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

    public function sites(): BelongsToMany
    {
        return $this->belongsToMany(
            Site::class,
            'utilisateur_site',
            'user_id',
            'site_id'
        )->withTimestamps();
    }
    /**
     * Rôles attribués à cet utilisateur.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'utilisateur_role',
            'user_id',
            'role_id'
        )
        ->withPivot('site_id')
        ->withTimestamps();
    }

   /**
     * Vérifie si l'utilisateur possède une permission.
     *
     * Les rôles globaux sont toujours pris en compte.
     * Les rôles locaux sont pris en compte uniquement
     * pour le site demandé.
     */
    public function possedePermission(
        string $code,
        ?int $siteId = null
    ): bool {
        return $this->roles()
            ->where('roles.actif', true)
            ->where(function ($query) use ($siteId) {
                $query->whereNull('utilisateur_role.site_id');

                if ($siteId !== null) {
                    $query->orWhere(
                        'utilisateur_role.site_id',
                        $siteId
                    );
                }
            })
            ->whereHas('permissions', function ($query) use ($code) {
                $query->where('permissions.code', $code)
                    ->where('permissions.actif', true);
            })
            ->exists();
    }
}
