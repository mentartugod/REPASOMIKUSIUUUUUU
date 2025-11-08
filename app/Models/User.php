<?php

namespace App\Models;

use App\Traits\ApiScopes;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use ApiScopes;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'phone',
        'password',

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




    
    protected $allowIncluded = ['settings','events','notifications','messagesSent','messagesReceived'];
    protected $allowFilter   = ['firstname','lastname','email','phone'];
    protected $allowSort     = ['firstname','lastname','email','phone'];


    public function settings() {
        return $this->hasOne(UserSetting::class);
    }

    public function events() {
        return $this->hasMany(Event::class);
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }




    public function messagesSent()
{
    return $this->hasMany(Message::class, 'sender_id');
}

public function messagesReceived()
{
    return $this->hasMany(Message::class, 'receiver_id');
}

    

    


}
