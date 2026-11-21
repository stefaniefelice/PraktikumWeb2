<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title'        => $this->title,
            'slug'         => $this->slug,
            'summary'      => Str::limit($this->description, 150),
            'thumbnail'    => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'category'     => $this->category?->name,
            'technologies' => collect(explode(',', (string) $this->tech_stack))
                                ->map(fn ($t) => trim($t))
                                ->filter()
                                ->values(),
        ];
    }
}