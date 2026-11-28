<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Store;

abstract class Controller
{
    protected Store $store;

    public function __construct()
    {
        $this->store = new Store();
    }

    protected function render(string $template, array $data = []): void
    {
        $state = $this->store->snapshot();
        $currentUser = $this->store->current();
        $movies = $state['movies'];
        $bookings = $state['bookings'];
        $cinemas = $this->store->catalog->cinemas();
        $combos = $this->store->catalog->combos();
        $page = (string) ($_GET['page'] ?? 'home');
        $store = $this->store;
        $prepared = (new \App\Services\PageDataService($this->store))->prepare(
            $page,
            $state,
            $_GET,
        );
        extract($prepared, EXTR_SKIP);
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require BASE_PATH . '/app/Views/' . $template . '.php';
            $content = ob_get_clean();
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
        require BASE_PATH .
            '/app/Views/layouts/' .
            (str_starts_with($page, 'admin/') ? 'admin' : 'main') .
            '.php';
        unset($_SESSION['old'], $_SESSION['flash']);
    }

    protected function requireMember(): array
    {
        if (!$this->store->current()) {
            $_SESSION['next'] = url(
                (string) ($_GET['page'] ?? 'home'),
                array_diff_key($_GET, ['page' => true]),
            );
            flash('Vui lòng đăng nhập để tiếp tục.', 'error');
            redirect('login');
        }
        return $this->store->member();
    }
}
