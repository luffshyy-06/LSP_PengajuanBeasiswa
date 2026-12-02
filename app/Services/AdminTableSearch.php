<?php

namespace App\Services;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminTableSearch
{
    public readonly string $term;

    public function __construct(Request $request)
    {
        $term = $request->query('search');
        $this->term = is_string($term) ? trim($term) : '';
    }

    public function paginate(Builder $query, Closure $matches): LengthAwarePaginator
    {
        if ($this->term !== '') {
            $query->where($matches);
        }

        $paginator = $query->latest()->orderByDesc('id')->paginate(10);
        if ($paginator->currentPage() > $paginator->lastPage()) {
            $paginator = $query->paginate($paginator->perPage(), page: $paginator->lastPage(), total: $paginator->total());
        }

        return $paginator->appends($this->term === '' ? [] : ['search' => $this->term]);
    }

    public function whereText(Builder $query, string ...$columns): Builder
    {
        $pattern = '%'.strtr($this->term, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';

        return $query->where(function (Builder $matches) use ($columns, $pattern) {
            $grammar = $matches->getQuery()->getGrammar();

            foreach ($columns as $column) {
                $identifier = $grammar->wrap($column);
                $matches->orWhereRaw("{$identifier} LIKE ? ESCAPE '!'", [$pattern]);
            }
        });
    }

    public function orWhereStatus(Builder $query, string $column = 'status'): void
    {
        $status = match (strtolower($this->term)) {
            'menunggu', 'menunggu verifikasi', 'pending' => 'pending',
            'disetujui', 'approved' => 'approved',
            'ditolak', 'rejected' => 'rejected',
            default => null,
        };

        if ($status !== null) {
            $query->orWhere($column, $status);
        }
    }
}
