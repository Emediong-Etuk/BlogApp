<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'title'=> $this->title,
            'content'=> $this->content,
            'image'=> $this->image,
            'user'=>new UserResource($this->whenLoaded('user')),
            'comments'=>CommentResource::collection($this->comments),
            'categories'=>CategoryResource::collection($this->whenLoaded('categories')),
            'tags'=>TagResource::collection($this->whenLoaded('tags')),
            'is_published'=> $this->is_published,
            'created_at'=> $this->created_at->format('Y-m-d H:i:s'),
            'updated_at'=> $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
