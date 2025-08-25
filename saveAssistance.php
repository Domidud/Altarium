<?php
header('Content-Type: application/json');

// Włącz raportowanie błędów
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ścieżki do plików JSON
$file_masses = './bazy-danych/masses.json';
$file_ministrants = './bazy-danych/ministrants.json';

// Odczytaj dane z pliku masses.json
$data_masses = file_exists($file_masses) ? file_get_contents($file_masses) : '[]';
$masses = json_decode($data_masses, true);

// Sprawdzenie błędów podczas dekodowania JSON
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych w pliku JSON masses.json: ' . json_last_error_msg()]);
    exit;
}

// Odczytaj dane JSON z ciała żądania
$input = file_get_contents('php://input');
$request = json_decode($input, true);

// Sprawdzenie błędów podczas dekodowania JSON
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych w ciele żądania: ' . json_last_error_msg()]);
    exit;
}

$action = $request['action'] ?? '';

switch ($action) {
    case 'create_mass':
        $title = $request['title'] ?? '';
        $time = $request['time'] ?? '';
        $date = $request['date'] ?? '';

        if (!$title || !$time || !$date) {
            echo json_encode(['status' => 'error', 'message' => 'Brak wymaganych pól']);
            exit;
        }

        // Sprawdź, czy msza już istnieje w danym dniu
        $found = false;
        foreach ($masses as &$mass) {
            if ($mass['date'] === $date && $mass['time'] === $time) {
                $found = true;
                break;
            }
        }

        if ($found) {
            echo json_encode(['status' => 'error', 'message' => 'Msza o tej godzinie już istnieje']);
            exit;
        }

        // Dodaj nową mszę
        $masses[] = [
            'title' => $title,
            'time' => $time,
            'date' => $date,
            'tasks' => []
        ];

        $json_data = json_encode($masses, JSON_PRETTY_PRINT);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['status' => 'error', 'message' => 'Błąd podczas kodowania danych do JSON: ' . json_last_error_msg()]);
            exit;
        }

        $result = file_put_contents($file_masses, $json_data);
        if ($result === false) {
            echo json_encode(['status' => 'error', 'message' => 'Błąd podczas zapisywania mszy']);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Msza została dodana']);
        }
        break;

    case 'remove_mass':
    $title = $request['title'] ?? '';
    $time = $request['time'] ?? '';
    $date = $request['date'] ?? ''; // Upewnij się, że data jest przekazywana i używana

    if (!$title || !$time || !$date) {
        echo json_encode(['status' => 'error', 'message' => 'Brak wymaganych pól']);
        exit;
    }

    $found = false;
    foreach ($masses as $key => $mass) {
        if ($mass['title'] === $title && $mass['time'] === $time && $mass['date'] === $date) {
            unset($masses[$key]);
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo json_encode(['status' => 'error', 'message' => 'Nie znaleziono mszy do usunięcia']);
        exit;
    }

    $masses = array_values($masses); // Resetuj klucze tablicy

    $json_data = json_encode($masses, JSON_PRETTY_PRINT);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['status' => 'error', 'message' => 'Błąd podczas kodowania danych do JSON: ' . json_last_error_msg()]);
        exit;
    }

    $result = file_put_contents($file_masses, $json_data);
    if ($result === false) {
        echo json_encode(['status' => 'error', 'message' => 'Błąd podczas zapisywania mszy']);
    } else {
        echo json_encode(['status' => 'success', 'message' => 'Msza została usunięta']);
    }
    break;

case 'add_person':
    $title = $request['title'] ?? '';
    $time = $request['time'] ?? '';
    $date = $request['date'] ?? ''; // Upewnij się, że data jest przekazywana i używana
    $personId = $request['personId'] ?? '';
    $function = $request['function'] ?? '';
    $description = $request['description'] ?? '';

    if (!$title || !$time || !$date || !$personId || !$function || !$description) {
        echo json_encode(['status' => 'error', 'message' => 'Brak wymaganych pól']);
        exit;
    }

    $found = false;
    foreach ($masses as &$mass) {
        if ($mass['title'] === $title && $mass['time'] === $time && $mass['date'] === $date) {
            $mass['tasks'][] = [
                'personId' => $personId,
                'function' => $function,
                'description' => $description
            ];
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo json_encode(['status' => 'error', 'message' => 'Msza nie została znaleziona']);
        exit;
    }

    $json_data = json_encode($masses, JSON_PRETTY_PRINT);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['status' => 'error', 'message' => 'Błąd podczas kodowania danych do JSON: ' . json_last_error_msg()]);
        exit;
    }

    $result = file_put_contents($file_masses, $json_data);
    if ($result === false) {
        echo json_encode(['status' => 'error', 'message' => 'Błąd podczas zapisywania mszy']);
    } else {
        echo json_encode(['status' => 'success', 'message' => 'Osoba została dodana do mszy']);
    }
    break;


    case 'add_person':
        $title = $request['title'] ?? '';
        $time = $request['time'] ?? '';
        $date = $request['date'] ?? '';
        $personId = $request['personId'] ?? '';
        $function = $request['function'] ?? '';
        $description = $request['description'] ?? '';

        if (!$title || !$time || !$date || !$personId || !$function || !$description) {
            echo json_encode(['status' => 'error', 'message' => 'Brak wymaganych pól']);
            exit;
        }

        $found = false;
        foreach ($masses as &$mass) {
            if ($mass['title'] === $title && $mass['time'] === $time && $mass['date'] === $date) {
                $mass['tasks'][] = [
                    'personId' => $personId,
                    'function' => $function,
                    'description' => $description
                ];
                $found = true;
                break;
            }
        }

        if (!$found) {
            echo json_encode(['status' => 'error', 'message' => 'Msza nie została znaleziona']);
            exit;
        }

        $json_data = json_encode($masses, JSON_PRETTY_PRINT);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['status' => 'error', 'message' => 'Błąd podczas kodowania danych do JSON: ' . json_last_error_msg()]);
            exit;
        }

        $result = file_put_contents($file_masses, $json_data);
        if ($result === false) {
            echo json_encode(['status' => 'error', 'message' => 'Błąd podczas zapisywania mszy']);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Osoba została dodana do mszy']);
        }
        break;

    case 'remove_person':
        $title = $request['title'] ?? '';
        $time = $request['time'] ?? '';
        $date = $request['date'] ?? '';
        $personId = $request['personId'] ?? '';

        if (!$title || !$time || !$date || !$personId) {
            echo json_encode(['status' => 'error', 'message' => 'Brak wymaganych pól']);
            exit;
        }

        $found = false;
        foreach ($masses as &$mass) {
            if ($mass['title'] === $title && $mass['time'] === $time && $mass['date'] === $date) {
                foreach ($mass['tasks'] as $key => $task) {
                    if ($task['personId'] === $personId) {
                        unset($mass['tasks'][$key]);
                        $found = true;
                        break 2;
                    }
                }
            }
        }

        if (!$found) {
            echo json_encode(['status' => 'error', 'message' => 'Osoba nie została znaleziona']);
            exit;
        }

        // Resetuj klucze tablicy
        foreach ($masses as &$mass) {
            $mass['tasks'] = array_values($mass['tasks']);
        }

        $json_data = json_encode($masses, JSON_PRETTY_PRINT);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['status' => 'error', 'message' => 'Błąd podczas kodowania danych do JSON: ' . json_last_error_msg()]);
            exit;
        }

        $result = file_put_contents($file_masses, $json_data);
        if ($result === false) {
            echo json_encode(['status' => 'error', 'message' => 'Błąd podczas zapisywania mszy']);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Osoba została usunięta z mszy']);
        }
        break;

    case 'load_ministrants':
        // Załaduj ministrantów z pliku JSON
        $data_ministrants = file_exists($file_ministrants) ? file_get_contents($file_ministrants) : '[]';
        $ministrants = json_decode($data_ministrants, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['status' => 'error', 'message' => 'Nieprawidłowy format danych w pliku JSON ministrants.json: ' . json_last_error_msg()]);
            exit;
        }

        echo json_encode($ministrants);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Nieznana akcja']);
        break;
}
?>
