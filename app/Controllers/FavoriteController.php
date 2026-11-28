<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\TransactionService;

final class FavoriteController extends Controller
{
    public function toggle(array $input): never
    {
        $user = $this->store->member();
        $movieId = (int) ($input['id'] ?? 0);
        $this->store->movie($movieId);
        $favorites = (array) $this->store->snapshot()['favorites'];
        $ids = $favorites[$user['id']] ?? [];
        $ids = in_array($movieId, $ids, true)
            ? array_values(array_diff($ids, [$movieId]))
            : [...$ids, $movieId];
        (new TransactionService($this->store))->save(['favorites' => $ids]);
        flash('Đã cập nhật phim yêu thích.');
        redirect('favorites');
    }
}
