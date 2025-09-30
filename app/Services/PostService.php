<?php

namespace App\Services;

use App\Contracts\Services\PostServiceContract;
use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class PostService implements PostServiceContract
{
    public function create(array $data): void
    {
        $post = new Post;
        $post->title = $data['title'];
        $post->updated_content = $data['content'];
        $post->is_published = $data['publish'];
        $post->category_id = $data['category_id'];
        $post->user_id = Auth::id();

        if ($data['publish']) {
            $post->content = $data['content'];
        }

        $post->save();
    }

    public function update(int $postId, array $data): void
    {
        $post = Post::query()->findOrFail($postId);
        $post->title = $data['title'];
        $post->updated_content = $data['content'];
        $post->is_published = $data['publish'];
        $post->category_id = $data['category_id'];
        $post->user_id = Auth::id();

        if ($data['publish']) {
            $post->content = $data['content'];
        }

        $post->save();
    }

    public function publish(int $postId): void
    {
        $post = Post::query()->findOrFail($postId);
        $post->is_published = true;
        $post->save();
    }

    public function cancelPublish(int $postId): void
    {
        $post = Post::query()->findOrFail($postId);
        $post->is_published = false;
        $post->save();
    }

    public function delete(int $postId): void
    {
        Post::destroy($postId);
    }

    public function get(bool $is_published = true): LengthAwarePaginator
    {
        return Post::query()
            ->where('is_published', $is_published)
            ->with(['category'])
            ->paginate(10);
    }

    public function getByAuthor(): LengthAwarePaginator
    {
        return Post::query()
            ->with(['category'])
            ->paginate(10);
    }

    public function find(int $postId): Post
    {
        return Post::query()->findOrFail($postId);
    }

    public function findWithCategory(int $postId): Post
    {
        return Post::query()->with(['category'])->findOrFail($postId);
    }

    public function getByCategory(int $categoryId): LengthAwarePaginator
    {
        return Post::query()
            ->where('category_id', $categoryId)
            ->with(['category'])
            ->paginate(10);
    }

    public function search(?string $title): LengthAwarePaginator
    {
        return Post::query()
            ->when($title, function ($query, $title) {
                return $query->where('title', 'like', "%{$title}%");
            })
            ->orderBy('title', 'asc')
            ->with(['category'])
            ->paginate(10);
    }
}
