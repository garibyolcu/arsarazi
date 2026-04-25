<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BlogPost::published()
            ->with('author:id,name')
            ->latest('published_at')
            ->paginate(10);

        return response()->json($posts->through(fn ($post) => [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'featured_image' => $post->featured_image_path ? asset('storage/' . $post->featured_image_path) : null,
            'author' => $post->author?->name,
            'published_at' => $post->published_at?->toIso8601String(),
        ]));
    }

    public function show(string $slug): JsonResponse
    {
        $post = BlogPost::published()->where('slug', $slug)->with('author:id,name')->firstOrFail();

        return response()->json([
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'content' => $post->content,
            'excerpt' => $post->excerpt,
            'featured_image' => $post->featured_image_path ? asset('storage/' . $post->featured_image_path) : null,
            'author' => $post->author?->name,
            'published_at' => $post->published_at?->toIso8601String(),
        ]);
    }
}
