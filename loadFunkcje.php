<?php
// loadFunkcje.php
header('Content-Type: application/json');
$filePath = 'altarium-dane/bazy-danych/functions.json';

// Sprawdź, czy plik istnieje
if(file_exists($filePath)) {
    $functions = json_decode(file_get_contents($filePath), true);
    echo json_encode($functions);
} else {
    echo json_encode([]);
}
?>
