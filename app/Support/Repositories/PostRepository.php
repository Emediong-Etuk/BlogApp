<?php

namespace App\Support\Repositories;

use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PostRepository
{
    public function create(array $data): Post
    {
        return Post::query()->create($data);
    }

    public function findById(string $id): ?Post
    {
        return Post::query()->find($id);
    }

    public function getAllPosts(int $pagination=5): LengthAwarePaginator
    {
        return Post::query()->where('is_published', true)->paginate($pagination);
    }

    public function getSinglePost(string $id): ?Post
    {
        return Post::query()->where('id', $id)->where('is_published', true)->first();
    }

    public function updatePost(string $id, array $data): bool
    {
        return Post::query()->where('id', $id)->update($data);
    }

    public function deletePost(string $id): bool
    {
        return Post::query()->where('id', $id)->delete();
    }

    public function findPost(string $data): Collection
    {
        $words = explode(' ', $data);
        
        return Post::query()
            ->where('is_published', true)
            ->where(function ($query) use ($words) {
                foreach($words as $word){
                    $query->orWhere('title', 'like', "%{$word}%")
                        ->orWhere('content', 'like', "%{$word}%")
                        ->orWhereHas('tags', function ($q) use ($word){
                            $q->where('name', 'like', "%{$word}%");
                        });
                }
            })->get();
            
    }
}
