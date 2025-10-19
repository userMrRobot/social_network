<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CheckFollowingsAndLikes;
use App\Http\Resources\Post\StoreResource;
use App\Http\Resources\Users\IndexResource;
use App\Models\LikedPost;
use App\Models\Post;
use App\Models\SubscriberFollowing;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use CheckFollowingsAndLikes;

    public function index()
    {
        $users = User::query()->whereNot('id', auth()->id())->get();
        // трейт в нем метод проверки подписан на юзера или нет
        $users = $this->checkFollowings($users);
        return IndexResource::collection($users);
    }

    // ф-я осуществляет подписку на пользователей
    public function toggleFollowing(User $user)
    {
        $followingRes = auth()->user()->followings()->toggle($user->id);
        $data['is_followed'] = count($followingRes['attached']) > 0;
        return $data;

    }

    //ф-я отдает посты польз на кот мы подписаны на странице Show подписчика
    public function post(User $user)
    {
//    без связи    $posts = Post::query()->whereNot('user_id', auth()->id())->latest()->get();
        $posts = $user->posts()
            ->with(['repostedPost' => function($query) {
            $query->withCount('repostedByPosts');
            }])
            ->latest()
            ->get();
        // трейт в нем метод проверки поставил лайк на пост юзера или нет
        $posts = $this->checkLikes($posts);
        return StoreResource::collection($posts);
    }

    //ф-я отдает посты польз на кот мы подписаны на странице News
    public function followings()
    {
        $followingsIds = auth()->user()->followings->pluck('id')->toArray();
        $postIds = LikedPost::query()->where('user_id', auth()->id())->get('post_id')->pluck('post_id')->toArray();

        // трейт в нем метод проверки поставил лайк на пост юзера или нет
        $posts = Post::query()
            ->whereIn('user_id', $followingsIds)
            ->whereNotIn('id', $postIds)
            ->with(['repostedPost' => function($query) {
                $query->withCount('repostedByPosts');
            }])

            ->latest()->get();
        $posts = $this->checkLikes($posts);
        return StoreResource::collection($posts);
    }


}
