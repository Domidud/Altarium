<?php
// saveFunkcje.php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

// Jeśli otrzymano dane, zapisujemy je, w przeciwnym razie zwracamy błąd
if(is_array($data)) {
    $filePath = 'altarium-dane/bazy-danych/functions.json';
    if(file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT))) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Brak danych"]);
}
?>
