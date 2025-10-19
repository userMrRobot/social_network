<?php

namespace App\Http\Controllers\Traits;

use App\Models\LikedPost;
use App\Models\SubscriberFollowing;

trait CheckFollowingsAndLikes
{

    public function checkFollowings($users)
    {
        $FollowingsIds = SubscriberFollowing::query()
            ->where('subscriber_id', auth()->id())
            ->get('following_id')
            ->pluck('following_id')->toArray();

        foreach ($users as $user) {
            if (in_array($user->id, $FollowingsIds)) {
                $user->is_followed = true;
            }
        }

        return $users;
    }

    public function checkLikes($posts)
    {
        $postIds = LikedPost::query()->where('user_id', auth()->id())->get('post_id')->pluck('post_id')->toArray();

        foreach ($posts as $post) {
            if(in_array($post->id, $postIds)) {
                $post->is_liked = true;
            }
        }

        return $posts;
    }
}
