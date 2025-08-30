<?php

namespace App\Support\Repositories;

use App\Models\Comment;

class CommentRepository
{
    public function create(array $data):Comment
    {
        return Comment::query()->create($data);
    }

    public function update(string $id, array $data):bool
    {
        return Comment::query()->where('id', $id)->update($data);
    }

    public function delete(string $id):bool
    {
        return Comment::query()->where('id', $id)->delete();
    }
}
