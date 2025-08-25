<?php 
// Ustaw nagłówki CORS, aby umożliwić dostęp z określonej domeny
header("Access-Control-Allow-Origin: https://altarium.admin.parafiaujanowice.pl");
header("Access-Control-Allow-Origin: https://altarium.panel.parafiaujanowice.pl");
header("Access-Control-Allow-Origin: https://altarium.parafiaujanowice.pl");
header("Access-Control-Allow-Origin: https://www.altarium.admin.parafiaujanowice.pl");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Ustaw nagłówek JSON
header('Content-Type: application/json');

// Sprawdź, czy dane zostały przesłane przez POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Odczytaj dane z żądania POST
    $data = file_get_contents('php://input');
    $dayInfo = json_decode($data, true);

    // Sprawdź, czy dane zostały poprawnie zdekodowane
    if (json_last_error() === JSON_ERROR_NONE && isset($dayInfo['date'])) {
        $date = $dayInfo['date'];
        $dataFile = './bazy-danych/days.json';

        // Wczytaj istniejące dane
        if (file_exists($dataFile)) {
            $existingData = json_decode(file_get_contents($dataFile), true);
        } else {
            $existingData = [];
        }

        // Aktualizuj dane dla wybranej daty
        if (!isset($existingData[$date])) {
            $existingData[$date] = ['date' => $date];
        }

        // Dodaj nowe informacje
        $existingData[$date] = array_merge($existingData[$date], $dayInfo);

        // Zapisz zaktualizowane dane do pliku
        file_put_contents($dataFile, json_encode($existingData, JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'success', 'message' => 'Dane zapisane poprawnie']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Niewłaściwa metoda żądania']);
}
?>