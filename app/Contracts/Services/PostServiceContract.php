<?php

namespace App\Contracts\Services;

use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PostServiceContract
{
    public function create(array $data): void;

    public function update(int $postId, array $data): void;

    public function publish(int $postId): void;

    public function cancelPublish(int $postId): void;

    public function delete(int $postId): void;

    public function get(bool $is_published = true): LengthAwarePaginator;

    public function getByAuthor(): LengthAwarePaginator;

    public function find(int $postId): Post;

    public function findWithCategory(int $postId): Post;

    public function getByCategory(int $categoryId): LengthAwarePaginator;

    public function search(?string $title): LengthAwarePaginator;
}
