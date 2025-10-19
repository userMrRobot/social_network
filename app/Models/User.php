<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function posts() : HasMany
    {
        return $this->hasMany(Post::class);
    }

    //связь данного юзера с таблице подписчиков и фоловеров
    //данная связь мн к мн осуществляется в рамках 1 пивот таблицы
    public function followings() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subscriber_followings', 'subscriber_id', 'following_id');
    }

    public function likes()
    {
        return $this->belongsToMany(Post::class, 'liked_posts', 'user_id', 'post_id');
    }
}

//SQLSTATE[42S22]: Column not found: 1054 Unknown column 'subscriber_followings. subscriber_id' in 'where clause' (Connection: mysql, SQL: select `following_id` from `subscriber_followings` where `subscriber_followings`.` subscriber_id` = 2)
