<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\PageDataService;

final class TicketController extends Controller
{
    public function download(string $id): never
    {
        $this->store->member();
        $data = (new PageDataService($this->store))->prepare('ticket', $this->store->snapshot(), [
            'id' => $id,
        ]);
        $ticket = $data['ticket'];
        $movie = $data['movie'];
        $cinemas = $this->store->catalog->cinemas();
        $combos = $this->store->catalog->combos();
        $posterData =
            'data:image/png;base64,' .
            base64_encode(file_get_contents(BASE_PATH . '/' . poster($movie)));

        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="cineverse-' . $ticket['id'] . '.html"');
        require BASE_PATH . '/app/Views/booking/download.php';
        exit();
    }
}
