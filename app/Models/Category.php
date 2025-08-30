<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Category extends Model
{
    use HasUuids;
    //
    protected $fillable = ['post_id','name', 'description'];

    public function posts():BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
