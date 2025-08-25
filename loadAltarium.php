<?php
// Ustaw nagłówki, aby zapobiec indeksowaniu strony przez wyszukiwarki
header('X-Robots-Tag: noindex, nofollow');
header('Content-Type: application/json');

// Zdefiniowanie dozwolonych domen (po których zapytanie jest akceptowane)
$allowed_origins = [
    'https://altarium.panel.parafiaujanowice.pl',
    'https://altarium.parafiaujanowice.pl',
    'https://www.altarium.admin.parafiaujanowice.pl'
];

// Pobranie wartości nagłówka 'Origin' z zapytania
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// Sprawdzenie, czy zapytanie pochodzi z jednej z dozwolonych domen
if (in_array($origin, $allowed_origins)) {
    // Ustawienie nagłówka Access-Control-Allow-Origin tylko wtedy, gdy domena jest dozwolona
    header("Access-Control-Allow-Origin: $origin");
}

// Nagłówki CORS dla dozwolonych metod i nagłówków
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header("Access-Control-Max-Age: 3600"); // Cache preflight requests przez godzinę

// Obsługa zapytań OPTIONS (zapytania typu preflight w CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Zakończ zapytanie OPTIONS, aby nie było dalszego przetwarzania
    exit();
}

// Twój sekretny klucz API
$authorized_key = 'dziedziak';

// Sprawdź, czy klucz API został podany w URL i czy jest poprawny
if (!isset($_GET['key']) || $_GET['key'] !== $authorized_key) {
    // Jeśli klucz jest niepoprawny lub nie został podany, zwróć błąd
    header('HTTP/1.0 403 Forbidden');
    echo json_encode(['status' => 'error', 'message' => 'Nieautoryzowany dostęp', 'code' => 403]);
    exit();
}

// Sprawdź, czy plik istnieje
if (file_exists('./bazy-danych/ministrants.json')) {
    // Odczytaj dane z pliku i wyślij w odpowiedzi
    $data = file_get_contents('./bazy-danych/ministrants.json');
    $ministrants = json_decode($data, true);

    // Sprawdź, czy dane są poprawnie zdekodowane
    if (json_last_error() === JSON_ERROR_NONE) {
        echo json_encode($ministrants);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych w pliku JSON']);
    }
} else {
    // Jeśli plik nie istnieje, zwróć błąd
    echo json_encode(['status' => 'error', 'message' => 'Plik ministrants.json nie istnieje']);
}
?>
