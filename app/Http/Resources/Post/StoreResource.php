<?php

namespace App\Http\Resources\Post;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $image_url = isset($this->image) ? $this->image->url : null;
        //этот
        $isRepost = !is_null($this->reposted_id);
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'image_url' => $image_url,
            'date' => $this->date,
            'is_liked' => $this->is_liked ?? false,
            'count_likes' => $this->likes()->count(),
            'reposted_post' => new RepostedResource($this->repostedPost),
            'comments_count' => $this->comments_count,
            'reposted_id' => $this->reposted_id,
            'is_repost' => $isRepost,

            'reposts_count' => $isRepost
                ? $this->repostedPost->reposted_by_posts_count ?? 0
                : $this->reposted_by_posts_count ?? 0,

            ];
    }
}
