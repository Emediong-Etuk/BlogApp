<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    //
    use HasUuids;

    protected $fillable = ['tag'];

    public function posts():BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_tag');
    }
}
