<?php

function pdoConnect()
{
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;

    return new PDO(
        'mysql:host=' . $DB_HOST . ';dbname=' . $DB_NAME . ';charset=utf8mb4',
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

function databaseQuery(PDO $pdo, string $field, $value): array
{
    $allowed = ['id', 'url', 'code', 'username'];
    if (!in_array($field, $allowed, true)) {
        return ['num' => 0, 'result' => []];
    }

    $stmt = $pdo->prepare("SELECT * FROM url_data WHERE {$field} = ? LIMIT 1");
    if ($field === 'username') {
        $stmt = $pdo->prepare('SELECT * FROM lunan_user WHERE username = ? LIMIT 1');
    }

    $stmt->execute([$value]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return ['num' => count($result), 'result' => $result];
}

function is_url(string $url): bool
{
    return (bool) filter_var($url, FILTER_VALIDATE_URL);
}

function GetRandStr(int $length): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $str = '';
    $max = strlen($chars) - 1;

    for ($i = 0; $i < $length; $i++) {
        $str .= $chars[random_int(0, $max)];
    }

    return $str;
}

function get_http_type(): string
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
}
