<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
       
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



    public function author()
{
    return $this->hasOne(Author::class);
}
// المستخدم يمكن أن يكون كاتبًا واحدًا فقط

public function customer()
{
    return $this->hasOne(Customer::class);
}
// المستخدم يمكن أن يكون زبونًا واحدًا
// نفس المستخدم لا يكون Author و Customer في نفس الوقت غالبًا

public function books()
{
    return $this->belongsToMany(Book::class);
}
// لمستخدم يمكن أن يكون له عدة كتب
// والكتاب يمكن أن يكون له عدة مستخدمين
}
