<?php

declare(strict_types=1);

namespace App\Services;

final class MovieFilterService
{
    public function filter(array $movies, array $filters): array
    {
        $status = (string) ($filters['status'] ?? 'now');
        $keyword = normalize_text((string) ($filters['keyword'] ?? ''));
        $genre = (string) ($filters['genre'] ?? '');
        $cinema = (string) ($filters['cinema'] ?? '');
        $rows = array_values(
            array_filter(
                $movies,
                fn($movie) => $movie['status'] === $status &&
                    (!$keyword ||
                        str_contains(
                            normalize_text($movie['title'] . ' ' . $movie['director']),
                            $keyword,
                        )) &&
                    (!$genre || $movie['genre'] === $genre) &&
                    ($cinema === '' || in_array((int) $cinema, $movie['cinemas'], true)),
            ),
        );
        $sort = $filters['sort'] ?? 'rating';
        usort(
            $rows,
            fn($a, $b) => match ($sort) {
                'title' => strcmp($a['title'], $b['title']),
                'duration' => $a['duration'] <=> $b['duration'],
                default => $b['rating'] <=> $a['rating'],
            },
        );
        return $rows;
    }
}
