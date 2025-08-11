<?php

namespace App\Http\Resources\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use illuminate\Support\Facades\Route;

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
            'id' => $this->id,
            'title' => $this->title,
            'content'=>$this->when(Route::currentRouteName() == 'posts.show', $this->content),
            'category_id'=> $this->category_id,
            'categoryName' => $this->category->title,
            'created' => Carbon::parse($this->created_at)->format('d-m-Y'),
            'updated' => Carbon::parse($this->update_at)->format('d-m-Y'),
        ];
    }
}
