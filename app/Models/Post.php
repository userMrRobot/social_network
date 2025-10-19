<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $table = 'posts';
    protected $guarded = false;

    // жадная загрузка, решение n+1 запросов
    protected $with = ['image','likes','repostedPost'];
    protected $withCount = ['comments'];


    //связь с поста с изображением этого поста
    public function image()
    {
        return $this->hasOne(PostImage::class, 'post_id', 'id')->whereNotNull('post_id');
    }

    public function getDateAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'liked_posts', 'post_id', 'user_id');
    }

    public function repostedPost()
    {
        return $this->belongsTo(Post::class, 'reposted_id', 'id');
    }

    public function repostedByPosts()
    {
        return $this->hasMany(Post::class, 'reposted_id', 'id');
    }

    public function comments() : HasMany
    {
        return $this->hasMany(Comment::class, 'post_id', 'id');
    }
}
