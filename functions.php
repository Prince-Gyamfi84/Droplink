<?php
declare(strict_types=1);

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function tracking_code(): string {
    return 'DL-' . strtoupper(bin2hex(random_bytes(4)));
}
function allowed_status_transition(string $from, string $to): bool {
    $map = [
        'pending' => ['assigned', 'cancelled'],
        'assigned' => ['picked_up', 'cancelled'],
        'picked_up' => ['in_transit'],
        'in_transit' => ['delivered'],
        'delivered' => [],
        'cancelled' => []
    ];
    return in_array($to, $map[$from] ?? [], true);
}
function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: login.php'); exit;
    }
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array($_SESSION['user']['role'] ?? '', $roles, true)) {
        http_response_code(403); exit('Access denied.');
    }
}
function current_user(): array { return $_SESSION['user'] ?? []; }
function set_flash(string $message): void { $_SESSION['flash'] = $message; }
function flash(): string {
    $m = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $m;
}
