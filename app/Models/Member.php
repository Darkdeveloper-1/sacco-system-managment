<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'member_id';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
        ];
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Saving::class, 'member_id', 'member_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'member_id', 'member_id');
    }

    public function totalSavings(): float
    {
        return (float) $this->savings()->sum('amount');
    }

    public function totalLoans(): float
    {
        return (float) $this->loans()->sum('amount');
    }
}
