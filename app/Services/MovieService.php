<?php

declare(strict_types=1);

namespace App\Services;

final class MovieService extends BaseService
{
    public function save(array $input): void
    {
        $this->store->admin();
        $id = (int) ($input['id'] ?? 0);
        if ($id < 1) {
            $this->fail('ID phim không hợp lệ.');
        }
        if (!empty($input['_delete'])) {
            if ($this->store->movies->hasBookings($id)) {
                $this->fail('Phim đã có lịch sử đặt vé, không thể xóa.');
            }
            $this->store->movies->delete($id);
            return;
        }
        $movie = ['id' => $id];
        foreach (
            ['title' => 100, 'genre' => 60, 'director' => 70, 'description' => 2000]
            as $field => $maximum
        ) {
            $value = trim((string) ($input[$field] ?? ''));
            $length = preg_match_all('/./us', $value);
            if (!$value || $length === false || $length > $maximum) {
                $this->fail('Thông tin phim không hợp lệ.');
            }
            $movie[$field] = $value;
        }
        $movie['duration'] = (int) ($input['duration'] ?? 0);
        $movie['rating'] = (float) ($input['rating'] ?? -1);
        $movie['poster'] = (int) ($input['poster'] ?? -1);
        $movie['age'] = $input['age'] ?? '';
        $movie['status'] = $input['status'] ?? '';
        $movie['cinemas'] = [0, 1, 2];
        if (
            $movie['duration'] < 30 ||
            $movie['duration'] > 300 ||
            $movie['rating'] < 0 ||
            $movie['rating'] > 10 ||
            $movie['poster'] < 0 ||
            $movie['poster'] > 7 ||
            !in_array($movie['age'], ['P', 'T13', 'T16', 'T18'], true) ||
            !in_array($movie['status'], ['now', 'soon'], true)
        ) {
            $this->fail('Thông số phim không hợp lệ.');
        }
        $movie['trailer'] =
            'https://www.youtube.com/results?search_query=' .
            rawurlencode('official movie trailer ' . $movie['title']);
        $this->store->movies->save($movie);
    }
}
