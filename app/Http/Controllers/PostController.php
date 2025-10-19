<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\RepostedRequest;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Posts\CommentRequest;
use App\Http\Resources\Comment\CommentResource;
use App\Http\Resources\Post\StoreResource;
use App\Models\Comment;
use App\Models\LikedPost;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::query()
            ->where('user_id', auth()->id())
            ->with(['repostedPost' => function($query) {
                $query->withCount('repostedByPosts');
            }])
            ->latest()
            ->get();

//        dd($posts);



        $postIds = LikedPost::query()
            ->where('user_id', auth()->id())
            ->get('post_id')
            ->pluck('post_id')
            ->toArray();



        foreach ($posts as $post) {
            if(in_array($post->id, $postIds)) {
               $post->is_liked = true;
               $post->count_repost = $post->repostedByPosts()->count();
            }
        }
        return StoreResource::collection($posts);

    }


    public function store(StoreRequest $request) :mixed
    {
        $data = $request->validated();
//        return response()->json($data);
//        exit();
        $image_id = $data['image_id'];
        unset($data['image_id']);

        $data['user_id'] = auth()->id();
        try {

            DB::beginTransaction();
            $post = Post::query()->create($data);
            if(isset($image_id)){
                $this->imageUpdate($post, $image_id);
            }
            DB::commit();
            PostImage::clearImage();


            return StoreResource::make($post);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function reposted(RepostedRequest $request,Post $post)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['reposted_id'] = $post->id;


        Post::query()->create($data);

//        return StoreResource::make($post);
    }



    // фун-я обновления у уже загружен изображ post_id , status
    //чтобы после можно было удалять, лишние изображ
    public function imageUpdate($post, $image_id) :void
    {
        $image = PostImage::query()->find($image_id);
        $image->update([
            'status' => 1,
            "post_id" => $post->id
        ]);
    }

    public function toggle_liked(Post $post)
    {
      $data = auth()->user()->likes()->toggle($post->id);
      $data['is_liked'] = count($data['attached']) > 0 ;
      $data['count_likes'] = $post->likes()->count();
      return $data;
    }

    public function comment(CommentRequest $request,Post $post)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['post_id'] = $post->id;

        $comment = Comment::query()->create($data);

        return CommentResource::make($comment);
    }

    public function commentShow(Post $post)
    {

        $commentsCollection = $post->comments()->latest()->get();
        return CommentResource::collection($commentsCollection);

    }
}
