<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $page = 'home', array $parameters = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $parameters);
}
function redirect(string $page = 'home', array $parameters = []): never
{
    header('Location: ' . url($page, $parameters), true, 303);
    exit();
}
function csrf(): string
{
    return '<input type="hidden" name="_csrf" value="' . e($_SESSION['csrf']) . '">';
}
function action(string $name): string
{
    return csrf() . '<input type="hidden" name="_action" value="' . e($name) . '">';
}
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function old(string $name, mixed $default = ''): string
{
    return e($_SESSION['old'][$name] ?? $default);
}
function money(int|float $amount): string
{
    return number_format($amount, 0, ',', '.') . 'đ';
}
function dates(int $count = 7): array
{
    return array_map(fn($day) => date('Y-m-d', strtotime("+$day days")), range(0, $count - 1));
}
function date_label(string $date): string
{
    return date('d/m/Y', strtotime($date));
}
function poster(array $movie): string
{
    return [
        'assets/hero-desert.png',
        'assets/poster-ocean.png',
        'assets/poster-train.png',
        'assets/poster-summer.png',
        'assets/poster-city.png',
        'assets/poster-forest.png',
        'assets/poster-race.png',
        'assets/poster-youth.png',
    ][(int) ($movie['poster'] ?? 0)] ?? 'assets/hero-desert.png';
}
function view_partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require BASE_PATH . '/app/Views/partials/' . $name . '.php';
}
function page_title(string $eyebrow, string $title, string $description = ''): void
{
    view_partial('page-title', compact('eyebrow', 'title', 'description'));
}
function room_label(int $movieId): string
{
    return 'Phòng ' .
        str_pad((string) ($movieId < 100 ? $movieId : ($movieId % 90) + 10), 2, '0', STR_PAD_LEFT);
}
function slot_key(array $booking): string
{
    return implode('|', [
        $booking['movieId'],
        $booking['cinema'],
        $booking['date'],
        $booking['time'],
    ]);
}
function selected(mixed $value, mixed $expected): string
{
    return (string) $value === (string) $expected ? ' selected' : '';
}
function normalize_text(string $value): string
{
    $groups = [
        'a' => 'àáạảãâầấậẩẫăằắặẳẵÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ',
        'e' => 'èéẹẻẽêềếệểễÈÉẸẺẼÊỀẾỆỂỄ',
        'i' => 'ìíịỉĩÌÍỊỈĨ',
        'o' => 'òóọỏõôồốộổỗơờớợởỡÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ',
        'u' => 'ùúụủũưừứựửữÙÚỤỦŨƯỪỨỰỬỮ',
        'y' => 'ỳýỵỷỹỲÝỴỶỸ',
        'd' => 'đĐ',
    ];

    foreach ($groups as $replacement => $characters) {
        $value = preg_replace('/[' . $characters . ']/u', $replacement, $value) ?? $value;
    }

    return strtolower($value);
}
