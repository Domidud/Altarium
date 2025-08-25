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

header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header("Access-Control-Max-Age: 3600");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

$dataFile = './bazy-danych/nabozenstwa.json';

function generateUniqueId($existingData) {
    $ids = array_column($existingData, 'id');
    do {
        $newId = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT); // Generuje dwucyfrowy ID
    } while (in_array($newId, $ids));
    return $newId;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = file_get_contents('php://input');
    $event = json_decode($data, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych']);
        exit();
    }

    if (file_exists($dataFile)) {
        $existingData = json_decode(file_get_contents($dataFile), true);
    } else {
        $existingData = [];
    }

    if (isset($event['action']) && $event['action'] === 'delete') {
        // Usuwanie wydarzenia
        if (!isset($event['id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Brak ID do usunięcia']);
            exit();
        }

        $filteredData = array_filter($existingData, function($existingEvent) use ($event) {
            return $existingEvent['id'] !== $event['id'];
        });

        if (count($filteredData) === count($existingData)) {
            echo json_encode(['status' => 'error', 'message' => 'Nie znaleziono wydarzenia do usunięcia']);
            exit();
        }

        file_put_contents($dataFile, json_encode(array_values($filteredData), JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'success', 'message' => 'Wydarzenie usunięte poprawnie']);
        exit();
    }

    if (isset($event['name']) && isset($event['startDate']) && isset($event['endDate'])) {
        if (!isset($event['id'])) {
            // Nowe wydarzenie - generowanie unikalnego ID
            $event['id'] = generateUniqueId($existingData);
        } else {
            // Aktualizacja istniejącego wydarzenia
            foreach ($existingData as &$existingEvent) {
                if ($existingEvent['id'] === $event['id']) {
                    $existingEvent = $event;
                    file_put_contents($dataFile, json_encode($existingData, JSON_PRETTY_PRINT));
                    echo json_encode(['status' => 'success', 'message' => 'Wydarzenie zaktualizowane poprawnie']);
                    exit();
                }
            }
        }

        // Dodaj nowe wydarzenie
        $existingData[] = $event;

        file_put_contents($dataFile, json_encode($existingData, JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'success', 'message' => 'Wydarzenie zapisane poprawnie']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Niewłaściwa metoda żądania']);
}
?>
