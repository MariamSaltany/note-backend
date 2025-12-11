<?php

namespace App\Http\Resources;

use App\Http\Resources\Admin\CommentResource;
use App\Http\Resources\Admin\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'desc' => $this->desc,
            'is_completed' => $this->is_completed,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'user' => new UserResource($this->whenLoaded('user')),
            'sub_notes' => SubNoteResource::collection($this->whenLoaded('subNotes')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
