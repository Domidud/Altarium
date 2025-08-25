<?php
// saveAsysta.php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

// Ścieżka do pliku masses.json
$filePath = 'altarium-dane/bazy-danych/masses.json';

// Załaduj istniejące asysty
$masses = json_decode(file_get_contents($filePath), true);

// Dodaj nową asystę
$masses[] = $data;

// Zapisz z powrotem do pliku
if(file_put_contents($filePath, json_encode($masses, JSON_PRETTY_PRINT))) {
  echo json_encode(["status" => "success"]);
} else {
  echo json_encode(["status" => "error"]);
}
?>
