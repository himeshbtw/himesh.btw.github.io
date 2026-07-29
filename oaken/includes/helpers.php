<?php

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function require_login(): int
{
    if (!isset($_SESSION['user_id'])) {
        json_response(['ok' => false, 'need_login' => true, 'message' => 'Please log in first.'], 401);
    }
    return (int) $_SESSION['user_id'];
}

function term_multiplier(int $months): float
{
    $multipliers = [3 => 1.15, 6 => 1.0, 12 => 0.88];
    return $multipliers[$months] ?? 1.0;
}

function calc_monthly_price(float $basePrice, int $months): float
{
    return round($basePrice * term_multiplier($months), 2);
}
