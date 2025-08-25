<?php
// Sprawdzenie nagłówka Origin i ustawienie Access-Control-Allow-Origin
$allowed_origins = [
    'https://altarium.panel.parafiaujanowice.pl',
    'https://altarium.parafiaujanowice.pl',
    'https://altarium.admin.parafiaujanowice.pl'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// Jeśli zapytanie pochodzi z jednej z dozwolonych domen, ustaw nagłówek CORS
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
}

// Dodatkowe nagłówki CORS
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Max-Age: 3600");

$file = './bazy-danych/masses.json'; // Upewnij się, że ścieżka do pliku jest poprawna

if (file_exists($file)) {
    $data = file_get_contents($file);

    if ($data === false) {
        echo json_encode(['status' => 'error', 'message' => 'Błąd podczas odczytu pliku']);
        exit;
    }

    if (empty($data)) {
        // Jeśli plik jest pusty, zwróć pustą tablicę
        echo json_encode([]);
        exit;
    }

    $masses = json_decode($data, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych w pliku JSON: ' . json_last_error_msg()]);
        exit;
    }

    if (is_array($masses)) {
        echo json_encode($masses);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Dane mszy są niepoprawne']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Plik masses.json nie istnieje']);
}
?>
