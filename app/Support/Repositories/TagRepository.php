<?php

namespace App\Support\Repositories;

use App\Models\Tag;

class TagRepository
{
    public function create(array $data): Tag
    {
        return Tag::query()->create($data);
    }
}
