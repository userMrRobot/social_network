<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostImage\PostImageRequest;
use App\Http\Resources\PostImage\PostImageResource;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostImageController extends Controller
{
    public function store(PostImageRequest $request)
    {
        $path = Storage::disk('public')->put('/images', $request['image']);
        $result = PostImage::query()->create([
            'path' => $path,
            'user_id' => auth()->id(),
        ]);
        return PostImageResource::make($result);
    }
}
