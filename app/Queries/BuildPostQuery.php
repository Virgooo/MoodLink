<?php

namespace App\Queries;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class BuildPostQuery
{
    private function baseQuery(): Builder
    {
        return Post::query()
            ->with('student')
            ->fromVerifiedStudents();
    }

    private const PER_PAGE = 12;

    public function listLatest(string $sort = 'desc'): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->orderBy('datetime', $sort)
            ->paginate(self::PER_PAGE);
    }

    public function listBySection(string $section, string $sort = 'desc'): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->whereHas('student', fn (Builder $q) =>
                $q->verified()->where('section', $section)
            )
            ->orderBy('datetime', $sort)
            ->paginate(self::PER_PAGE);
    }

    public function listByMood(string $mood, string $sort = 'desc'): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->where('mood', $mood)
            ->orderBy('datetime', $sort)
            ->paginate(self::PER_PAGE);
    }

    public function listByStatus(string $status, string $sort = 'desc'): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->where('status', $status)
            ->orderBy('datetime', $sort)
            ->paginate(self::PER_PAGE);
    }
}