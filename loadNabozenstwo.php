<?php
header('X-Robots-Tag: noindex, nofollow');
header('Content-Type: application/json');

$allowed_origins = [
    'https://altarium.panel.parafiaujanowice.pl',
    'https://altarium.parafiaujanowice.pl',
    'https://www.altarium.admin.parafiaujanowice.pl'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
}

header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header("Access-Control-Max-Age: 3600");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

$dataFile = './bazy-danych/nabozenstwa.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($dataFile)) {
        $data = json_decode(file_get_contents($dataFile), true);
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Plik z danymi nie istnieje']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Niewłaściwa metoda żądania']);
}
?>
