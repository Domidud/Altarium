<?php
// Nagłówki bezpieczeństwa i Content-Type
header('X-Robots-Tag: noindex, nofollow');
header('Content-Type: application/json');

// Dozwolone źródła dla CORS
$allowed_origins = [
    'https://altarium.panel.parafiaujanowice.pl',
    'https://altarium.parafiaujanowice.pl',
    'https://altarium.admin.parafiaujanowice.pl',
    'https://www.altarium.admin.parafiaujanowice.pl'
];

// Sprawdź nagłówek Origin z żądania
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// Ustaw nagłówki CORS, jeśli źródło jest dozwolone
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
} else {
    // Zaloguj próbę użycia nieautoryzowanego źródła (opcjonalnie, do debugowania)
    error_log("Nieautoryzowane źródło: $origin");
}

// Dodatkowe nagłówki CORS
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header("Access-Control-Max-Age: 3600");

// Obsługuje żądania OPTIONS dla wstępnej kontroli CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204); // Brak treści
    exit();
}

// Sprawdź, czy żądanie jest typu POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pobierz surowe dane POST
    $data = file_get_contents('php://input');
    $ministrants = json_decode($data, true);
    // Sprawdź błędy JSON
    if (json_last_error() === JSON_ERROR_NONE) {
        // Zapisz dane do pliku JSON
        $file_path = './bazy-danych/ministrants.json';
        if (file_put_contents($file_path, json_encode($ministrants['data'], JSON_PRETTY_PRINT))) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Dane zapisane poprawnie']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Nie udało się zapisać danych']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych']);
    }
} else {
    // Jeśli żądanie nie jest POST, zwróć błąd
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Niewłaściwa metoda żądania']);
}
?>
