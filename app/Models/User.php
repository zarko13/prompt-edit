<?php

namespace App\Models;

use App\Enum\User\Type;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

    use SoftDeletes;

    protected $fillable = [
        "name",
        "email",
        "password",
        "type"
    ];

    protected $hidden = [
        "password"
    ];


    protected function casts(): array
    {
        return [
            "password" => "hashed",
            "type" => Type::class
        ];
    }

    protected $appends = [
        "is_admin"
    ];


    protected function isAdmin(): Attribute
    {
        return new Attribute(
            get: fn () => $this->type == Type::ADMIN
        );
    }


    public function balances(): HasMany {
        return $this->hasMany(Balance::class);
    }

    public function transactions(): HasMany {
        return $this->hasMany(Transaction::class);
    }

    public function credits(): HasMany {
        return $this->hasMany(Credit::class);
    }

    public function generations(): HasMany {
        return $this->hasMany(Generation::class);
    }
}
