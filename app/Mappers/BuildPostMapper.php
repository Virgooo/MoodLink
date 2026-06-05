<?php

namespace App\Mappers;

use App\DTOs\PostWithStudentDTO;
use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class BuildPostMapper
{
    /**
     * Converts a Post model and its related Student data into a structured PostWithStudentDTO
     * 
     * @param Post $post The Post model to convert
     * @return PostWithStudentDTO The resulting structured DTO object
     */
    public function toDTO(Post $post): PostWithStudentDTO
    {
        $carbon = Carbon::parse($post->datetime)->setTimezone('Asia/Manila');

        return new PostWithStudentDTO(
            id: $post->id,
            content: $post->content,
            mood: $post->getRawOriginal('mood'), // TODO, FIX THE BUG
            status: $post->status?->value,
            date: $carbon->format('Y-m-d'),
            time: $carbon->format('h:i A'),
            section: $post->student->section,
            anonymous_name: $post->student->anonymous_name,
        );
    }

    public function toDTOPaginated(LengthAwarePaginator $paginator): array
    {
        return [
            'data' => $paginator->getCollection()
                ->map(fn(Post $post) => $this->toDTO($post))
                ->values()
                ->all(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ];
    }
}
