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



if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['date'])) {
        $date = $_GET['date'];
        $dataFile = './bazy-danych/days.json';

        if (file_exists($dataFile)) {
            $daysData = json_decode(file_get_contents($dataFile), true);

            if (isset($daysData[$date])) {
                echo json_encode($daysData[$date]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Brak danych dla wybranej daty']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Plik z danymi nie istnieje']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Nie przekazano daty']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Niewłaściwa metoda żądania']);
}
?>
