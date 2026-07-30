<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function wallet(): HasOne { return $this->hasOne(Wallet::class); }
    public function devices(): HasMany { return $this->hasMany(Device::class); }
    public function contacts(): HasMany { return $this->hasMany(Contact::class); }
    public function contactGroups(): HasMany { return $this->hasMany(ContactGroup::class); }
    public function campaigns(): HasMany { return $this->hasMany(Campaign::class); }
    public function withdrawRequests(): HasMany { return $this->hasMany(WithdrawRequest::class); }
    public function notifications(): HasMany { return $this->hasMany(Notification::class); }
}
