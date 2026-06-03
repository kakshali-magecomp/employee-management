<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes
     */
    //fields you are allowed to insert/update in bulk using an array
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Hidden attributes (for arrays / JSON)
     */
    protected $hidden = [
        'password',//ex:password is hidden for security purpose
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    //It converts data automatically when retrieved
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',//Converts string → Carbon date object(real string object)
            'password' => 'hashed',
        ];
    }

    /**
     * A User can have one Employee profile
     */
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }
}