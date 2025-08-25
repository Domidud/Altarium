<?php
session_start();

// Zablokowanie pamięci podręcznej, by nie dało się wrócić „strzałką wstecz”
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Sprawdzenie, czy użytkownik jest zalogowany
if (!isset($_SESSION['altarium_user'])) {
  header("Location: start"); // zamień na właściwy adres logowania
  exit;
}
?>

<!DOCTYPE html>
<html lang="pl">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ALTARIUM</title>

  <!--
    - favicon
  -->
  <link rel="icon" type="image/png" href="./my-favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="./my-favicon/favicon.svg" />
  <link rel="shortcut icon" href="./my-favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="./my-favicon/apple-touch-icon.png" />
  <meta name="apple-mobile-web-app-title" content="Altarium" />
  <link rel="manifest" href="./my-favicon/site.webmanifest" />

  <!--
    - custom css link
  -->
  <link rel="stylesheet" href="./css/style-panel-opiekuna.css">

  <!--
    - biblioteka internetowa ikon
  -->

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!--
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

  <!-- Ładowanie -->
  <div id="preloader">
    <div class="loader"></div>
  </div>


  <!--
    - #MAIN
  -->

  <main>

    <!--
      - #BOCZNY PANEL INFORMACJE O UŻYTKOWNIKU
    -->

    <aside class="sidebar" data-sidebar>

      <div class="sidebar-info">
        <figure class="avatar-box">
          <img src="./images/logo-altarium.png" alt="logo" width="80">
        </figure>
        <div class="info-content">
          <h1 class="name" title="LSO Ujanowice">
            LSO Ujanowice
          </h1>
          <p class="title">Opiekun</p>
        </div>

        <button class="info_more-btn" data-sidebar-btn>
          <span>Więcej opcji</span>

          <ion-icon name="chevron-down"></ion-icon>
        </button>

      </div>

      <div class="sidebar-info_more">

        <div class="separator"></div>

        <ul class="contacts-list">

          <li class="contact-item">
            <div class="icon-box">
              <i class="fa-solid fa-user-gear"></i>
              <button data-nav-link>Użytkownicy</button>
            </div>
          </li>

          <li class="contact-item">
            <div class="icon-box">
              <i class="fa-solid fa-print"></i>
              <button data-nav-link>Służenia</button>
            </div>
          </li>

          <li class="contact-item">
            <div class="icon-box">
              <i class="fa-regular fa-folder-open"></i>
              <button data-nav-link>Materiały</button>
            </div>
          </li>


          <li class="contact-item">
            <div class="icon-box">
              <i class="fa-regular fa-calendar-days"></i>
              <button data-nav-link>Kalendarz</button>
            </div>
          </li>


          <li class="contact-item">
            <div class="icon-box">
              <i class="fa-regular fa-calendar-days"></i>
              <button data-nav-link>Nabożeństwa</button>
            </div>
          </li>


        </ul>

        <div class="separator"></div>

        <ul class="social-list">

          <li class="social-item">
            <a href="https://www.facebook.com/profile.php?id=61558153830656" class="social-link">
              <ion-icon name="logo-facebook"></ion-icon>
            </a>
          </li>

          <li class="social-item">
            <a href="https://www.instagram.com/parafia.ujanowice?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="social-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li class="social-item">
            <a href="https://youtube.com/@parafiaujanowice?feature=shared" class="social-link">
              <ion-icon name="logo-youtube"></ion-icon>
            </a>
          </li>

          <li class="social-item">
            <p class="social-link">© 2025 AMDG </p>
          </li>

        </ul>

      </div>

    </aside>


    <!--
      - #PANEL UŻYTKOWNIKA
    -->

    <div class="main-content">

      <!--
        - #MENU
      -->

      <nav class="navbar">

        <ul class="navbar-list">

          <li class="navbar-item">
            <button class="navbar-link  active" data-nav-link>Główna</button>
          </li>

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Obecność</button>
          </li>

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Frekwencja</button>
          </li>

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Asysty</button>
          </li>

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Kokpit</button>
          </li>

          <li class="navbar-item">
            <form action="logout.php" method="post">
              <button type="submit" class="Btn">
                <div class="sign"><i class="fa-solid fa-power-off"></i></div>
                <div class="napiswyloguj">Wyloguj</div>
              </button>
            </form>
          </li>
        </ul>
      </nav>


      <!--
        - #UŻYTKOWNICY
      -->

      <article class="about" data-page="użytkownicy">
        <header>
          <h2 class="h2 article-title">UŻYTKOWNICY</h2>
        </header>
        <br>
        <div class="search-bar">
          <input type="text" id="searchInput" placeholder="Szukaj po imieniu lub nazwisku...">
          <ul id="searchSuggestions" class="suggestions-list"></ul>
        </div>

        <div class="print-bar">
          <button id="printListButton" class="btn-print">
            <i class="fas fa-print"></i> Drukuj listę użytkowników
          </button>
        </div>

        <!-- Okno dodawania dodatkowych informacji o użytkowniku -->

        <div id="infoModal" class="okno-dodatkowych-informacji-modal" style="display:none;">
          <div class="okno-dodatkowych-informacji-content nowoczesne-okno">
            <div class="naglowek-modal-info">
              <h3><i class="fas fa-info-circle"></i> Dodaj informację</h3>
              <button class="zamknij-modal-krzyzyk" onclick="attemptCloseInfoModal()">&times;</button>
            </div>
            <div class="okno-dodatkowych-informacji-info-buttons">
              <button data-type="E-mail" onclick="selectInfoType('E-mail')">📧 E-mail</button>
              <button data-type="Telefon" onclick="selectInfoType('Telefon')">📱 Telefon</button>
              <button data-type="Adres" onclick="selectInfoType('Adres')">🏠 Adres</button>
              <button data-type="Imię i nazwisko matki" onclick="selectInfoType('Imię i nazwisko matki')">👩 Matka</button>
              <button data-type="Imię i nazwisko ojca" onclick="selectInfoType('Imię i nazwisko ojca')">👨 Ojciec</button>
              <button data-type="E-mail matki" onclick="selectInfoType('E-mail matki')">📧 Matka</button>
              <button data-type="E-mail ojca" onclick="selectInfoType('E-mail ojca')">📧 Ojciec</button>
              <button data-type="Telefon matki" onclick="selectInfoType('Telefon matki')">📞 Matka</button>
              <button data-type="Telefon ojca" onclick="selectInfoType('Telefon ojca')">📞 Ojciec</button>
              <button data-type="Numer legitymacji" onclick="selectInfoType('Numer legitymacji')">🆔 Legitymacja</button>
              <button data-type="Stanowisko LSO" onclick="selectInfoType('Stanowisko LSO')">🎖️ Stanowisko LSO</button>
              <button data-type="Uwagi" onclick="selectInfoType('Uwagi')">📝 Uwagi</button>
              <button data-type="Inne" onclick="selectInfoType('Inne')">🧩 Inne</button>
            </div>

            <input type="hidden" id="infoType" value="Inne">
            <div id="customLabelContainer">
              <input type="text" id="customLabel" placeholder="Nazwa informacji (np. E-mail)">
            </div>
            <input type="text" id="infoValue" placeholder="Wpisz wartość" style="margin-top: 10px;">

            <div class="okno-dodatkowych-informacji-buttons">
              <button onclick="saveInformacja()"><i class="fas fa-save"></i> Zapisz</button>
            </div>
          </div>
        </div>

        <!-- Okno podglądu dodatkowych informacji -->

        <div id="previewModal" class="okno-dodatkowych-informacji-modal">
          <div class="okno-dodatkowych-informacji-content nowoczesne-okno">
            <div id="previewHeader" class="naglowek-uzytkownika"></div>
            <div id="previewContent"></div>
            <div class="okno-dodatkowych-informacji-buttons">
              <button onclick="closePreviewModal()">Zamknij</button>
            </div>
          </div>
        </div>
        <h3 class="h3 service-title">Dodaj nowego użytkownika</h3>
        <div class="container">

          <!-- Formularz dodawania ministranta -->
          <form id="addForm" class="dodaj-ministranta">
            <div class="form-row">
              <div class="form-group">
                <label for="name">Imię:</label>
                <input type="text" id="name" name="name" required>
              </div>
              <div class="form-group">
                <label for="surname">Nazwisko:</label>
                <input type="text" id="surname" name="surname" required>
              </div>
              <div class="form-group">
                <label for="birthdate">Data urodzenia:</label>
                <input type="date" id="birthdate" name="birthdate" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="function">Funkcja:</label>
                <select id="function" name="function" required>
                  <option value="Aspirant">Aspirant</option>
                  <option value="Ministrant">Ministrant</option>
                  <option value="Lektor">Lektor</option>
                  <option value="Ceremoniarz">Ceremoniarz</option>
                </select>
              </div>
              <div class="form-group">
                <label for="pin">PIN:</label>
                <input type="text" id="pin" name="pin" required>
              </div>
              <div class="form-group">
                <button type="submit" id="submitButton" class="przycisk-dodaj">
                  <i class="fas fa-plus"></i> Dodaj</button>
              </div>
            </div>
          </form>
          <h3 class="h3 service-title">Lista członków LSO Ujanowice</h3>
          <!-- Tabela ministrantów -->
          <div id="ministrantTables" class="table-container"></div>
        </div>
      </article>

      <!-- #ZARZĄDZANIE SŁUŻENIAMI-->
      <article class="about" data-page="służenia">
        <header>
          <h2 class="h2 article-title">SŁUŻENIA</h2>
        </header>
        <section class="about-text">
          <p>Zarządzaj służbami obowiązkowymi, niedzielnymi i wakacyjnymi. Zmieniaj i kontroluj przynależność do grup niedzielnych. Możesz resetować dane po podaniu PIN-u oraz kontrolować zmiany w tabelach. Dodatkowo, Altarium pozwala Ci na wydrukowanie spersonalizowanych harmonogramów.</p>
        </section>


        <!-- Pasek szybkiego dostępu -->
        <div class="pasek-dostepu">
          <input type="text" id="searchUser" class="wyszukaj-uzytkownika" placeholder="Wyszukaj użytkownika...">
          <ul id="searchResults" class="lista-wyszukiwania"></ul>

          <button class="przycisk-ikona resetuj-wakacyjne" data-target="wakacje" title="Resetuj służenia wakacyjne">
            <i class="fa-solid fa-sync"></i> Reset Wakacje
          </button>

          <button class="przycisk-ikona resetuj-obowiazkowe" data-target="obowiazkowe" title="Resetuj służenia obowiązkowe">
            <i class="fa-solid fa-sync"></i> Reset Obowiązkowe
          </button>

          <button class="przycisk-ikona resetuj-niedzielne" data-target="grupa" title="Resetuj grupę niedzielną">
            <i class="fa-solid fa-sync"></i> Reset Grupa
          </button>
        </div>

        <!-- Okno kontrolne -->
        <div class="okno-kontrolne">
          <h3>Harmonogram Służeń Niedzielnych</h3>

          <!-- Pasek z harmonogramem -->
          <div class="pasek-harmonogramu">
            <div class="grupa grupa1">
              Grupa 1: <span id="group1Time"></span>
            </div>
            <div class="grupa grupa2">
              Grupa 2: <span id="group2Time"></span>
            </div>
            <div class="grupa grupa3">
              Grupa 3: <span id="group3Time"></span>
            </div>
            <div class="grupa dni-zmiany">
              Dni do zmiany: <span id="daysToChange"></span>
            </div>
          </div>

          <!-- Przyciski drukowania -->
          <div class="przyciski-druku">
            <button class="przycisk-drukuj drukuj-powszedni" id="printWeekdaySchedule" title="Drukuj harmonogram powszedni">
              <i class="fa-solid fa-print"></i> Powszedni
            </button>
            <button class="przycisk-drukuj drukuj-niedzielny" id="printSundaySchedule" title="Drukuj harmonogram niedzielny">
              <i class="fa-solid fa-print"></i> Niedzielny
            </button>
            <button class="przycisk-drukuj drukuj-wakacyjny" id="printVacationSchedule" title="Drukuj harmonogram wakacyjny">
              <i class="fa-solid fa-print"></i> Wakacyjny
            </button>
          </div>
        </div>


        <!-- Sekcja "Służenia Obowiązkowe" -->
        <div id="weeklyDuties" class="tab-content">
          <!-- Tabele dla każdej funkcji -->
          <div id="dutyTables" class="table-container"></div>
        </div>

      </article>


      <!--
    - #OBECNOŚĆ NA SŁUŻENIACH
    -->

      <article class="about" data-page="obecność">
        <header>
          <h2 class="h2 article-title">OBECNOŚĆ</h2>
        </header>
        <br>

        <form id="attendanceForm" class="formularz-wyboru-daty">
          <label for="selectedDate" class="etykieta-wyboru-daty">Wybierz datę:</label>
          <div class="kontener-wyboru-daty">
            <input type="date" id="selectedDate" class="pole-wyboru-daty" required>
            <button id="todayButton" class="przycisk-wyboru-daty" type="button">
              <i class="fa-regular fa-calendar-check ikona-wyboru-daty"></i> Dzisiaj
            </button>
          </div>
        </form>

        <p id="weekRange"></p>
        <div id="carouselContainer">
          <button id="prevWeek">&laquo;</button>
          <div id="weekCarousel">
            <!-- Elementy dni tygodnia zostaną wygenerowane dynamicznie w JS -->
          </div>
          <button id="nextWeek">&raquo;</button>
        </div>

        <section id="dayInfo">
          <div class="kontener-tytul">
            <label for="dayTitle">Tytuł:</label>
            <h2 id="dayTitle" class="nieedytowalny"></h2>
            <button class="przycisk-edytuj" data-target="dayTitle">Edytuj</button>
          </div>
          <div class="kontener-godziny">
            <label for="massTimes">Godziny Mszy:</label>
            <p id="massTimes" class="nieedytowalny"></p>
            <button class="przycisk-edytuj" data-target="massTimes">Edytuj</button>
          </div>
          <div class="kontener-opis">
            <label for="dayDescription">Opis dnia:</label>
            <p id="dayDescription" class="nieedytowalny"></p>
            <button class="przycisk-edytuj" data-target="dayDescription">Edytuj</button>
            <p id="noDescriptionMessage" style="display: none;">Brak opisu dostępnego dla tego dnia.</p>
          </div>
          <!-- Sekcja z podpowiedzią daty i możliwością kopiowania -->
          <div id="calendarHint" class="kontener-podpowiedz-kalendarza">
            <label for="dateHint">Podpowiedź daty:</label>
            <textarea id="dateHint" class="pole-do-kopiowania" readonly rows="3"></textarea>
            <button id="copyButton" class="przycisk-kopiuj">Kopiuj</button>
          </div>


          <div id="editButtons" class="kontener-przyciski hidden">
            <button id="saveDayInfo">Zapisz zmiany</button>
            <button id="cancelDescription">Anuluj</button>
          </div>
        </section>

        <!-- Nowa sekcja przycisków statusu -->
        <div id="taskButtons">
          <button class="status-button" data-status="todo">Do zrobienia <i class="fa-solid fa-circle-exclamation"></i></button>
          <button class="status-button" data-status="inProgress">W realizacji <i class="fa-solid fa-hourglass"></i></button>
          <button class="status-button" data-status="done">Zrobione <i class="fa-solid fa-thumbs-up"></i></button>
          <button id="noteButton" class="status-button">Notatka <i class="fa-solid fa-sticky-note"></i></button>
        </div>

        <!-- NOTATKI -->
        <div id="noteModal" class="hidden">
          <h3>Notatka dla wybranej daty</h3>
          <textarea id="noteContent" rows="5" placeholder="Wpisz swoją notatkę..."></textarea>
          <div class="modal-buttons">
            <button id="saveNote">Zapisz</button>
            <button id="closeModal">Anuluj</button>
          </div>
        </div>

        <!-- Tło modal dla notatek -->
        <div id="modalBackdrop" class="hidden"></div>

        <!-- Pasek narzędzi -->
        <div id="toolbar">
          <button id="refreshButton" class="przycisk-odswiez">
            <i class="fas fa-sync-alt"></i>
            <span class="tooltip">Odśwież dane</span>
          </button>
          <button id="manualAttendanceButton" class="przycisk-dodaj-obecnosc">
            <i class="fas fa-plus"></i>
            <span class="tooltip">Dodaj obecność</span>
          </button>
          <button id="controlButton" class="przycisk-kontola">
            <i class="fas fa-cogs"></i>
            <span class="tooltip">Kontrola (K)</span>
          </button>
          <button id="celebrationButton" class="przycisk-uroczystosc" disabled>
            <i class="fas fa-gift"></i>
            <span class="tooltip">Uroczystość (U)</span>
          </button>
          <button id="weekdayButton" class="przycisk-dzien-powszedni" disabled>
            <i class="fas fa-calendar-day"></i>
            <span class="tooltip">Dzień Powszedni (P)</span>
          </button>
          <button id="firstFridaySaturdayButton" class="przycisk-pierwszy-piatek-sobota" disabled>
            <i class="fas fa-calendar-week"></i>
            <span class="tooltip">Pierwszy Piątek i Sobota (S)</span>
          </button>
          <button id="sundayButton" class="przycisk-niedziela" disabled>
            <i class="fas fa-sun"></i>
            <span class="tooltip">Niedziela (N)</span>
          </button>
        </div>

        <h3 class="h3 service-title">Lista obecnych</h3>

        <section id="attendanceTables" class="table-container">
          <!-- Tabele obecności wygenerowane w JS -->
        </section>
        <br>
        <h3 class="h3 service-title">Lista niobecnych</h3>

        <section id="absentList" class="table-container">
          <!-- Lista nieobecnych wygenerowana w JS -->
        </section>

        <div id="manualAttendanceModal" class="dodaj-wpis-obecnosci" style="display: none;">
          <div class="okno">
            <span class="zamknij">&times;</span>
            <h3>Dodaj wpis obecności</h3>

            <div>
              <label>Funkcja:</label><br>
              <button class="role-select" data-role="Aspirant">Aspirant</button>
              <button class="role-select" data-role="Ministrant">Ministrant</button>
              <button class="role-select" data-role="Lektor">Lektor</button>
              <button class="role-select" data-role="Ceremoniarz">Ceremoniarz</button>
            </div>

            <div id="userSelectContainer" style="margin-top: 10px; display: none;">
              <label>Osoba:</label>
              <select id="userSelect"></select>
            </div>

            <div>
              <label>Godzina:</label>
              <input type="time" id="manualHour">
            </div>

            <button id="addAttendanceEntry">Dodaj wpis</button>
          </div>
        </div>

      </article>



      <!--
        - #NABOŻEŃSTWA
      -->

      <article class="about" data-page="nabożeństwa">
        <header>
          <h2 class="h2 article-title">NABOŻEŃSTWA</h2>
        </header>
        <section id="sekcja-karuzeli-wydarzen">
          <div class="sekcja-zawartosc">
            <h2>Nabożeństwa</h2>
            <div class="karuzela-container">
              <div id="karuzela-wydarzen" class="karuzela">
                <!-- Karuzela zostanie dynamicznie wypełniona -->
              </div>
              <button id="prev-slide" class="przycisk-nawigacja lewy-przycisk">
                <i class="fa-solid fa-chevron-left"></i>
              </button>
              <button id="next-slide" class="przycisk-nawigacja prawy-przycisk">
                <i class="fa-solid fa-chevron-right"></i>
              </button>
            </div>
          </div>
        </section>

        <section id="sekcja-kreatora-wydarzen">
          <div class="sekcja-zawartosc">
            <h2>Kreator Nabożeństw</h2>
            <form id="formularz-wydarzenia">
              <label for="nazwa-wydarzenia">
                <i class="fa-solid fa-clipboard"></i> Nazwa nabożeństwa:
              </label>
              <input type="text" id="nazwa-wydarzenia" name="nazwa-wydarzenia" class="pole-tekstowe" placeholder="Podaj nazwę nabożeństwa" required>

              <label for="dni-tygodnia">
                <i class="fa-solid fa-calendar-week"></i> Wybierz dni tygodnia:
              </label>
              <div id="dni-tygodnia" class="pole-dni">
                <button type="button" class="dzien-kafelek" data-dzien="monday">Poniedziałek</button>
                <button type="button" class="dzien-kafelek" data-dzien="tuesday">Wtorek</button>
                <button type="button" class="dzien-kafelek" data-dzien="wednesday">Środa</button>
                <button type="button" class="dzien-kafelek" data-dzien="thursday">Czwartek</button>
                <button type="button" class="dzien-kafelek" data-dzien="friday">Piątek</button>
                <button type="button" class="dzien-kafelek" data-dzien="saturday">Sobota</button>
                <button type="button" class="dzien-kafelek" data-dzien="sunday">Niedziela</button>
              </div>

              <label for="data-start">
                <i class="fa-solid fa-calendar"></i> Zakres dat:
              </label>
              <div class="pole-daty">
                <input type="date" id="data-start" name="data-start" class="pole-data" required>
                <span>do</span>
                <input type="date" id="data-koniec" name="data-koniec" class="pole-data" required>
              </div>

              <button type="submit" class="przycisk przycisk-zapisz">
                <i class="fa-solid fa-floppy-disk"></i> Zapisz nabożeństwo
              </button>
            </form>
          </div>
        </section>

      </article>



      <!--
        - #ASYSTY
      -->

      <article class="about" data-page="asysty">
        <header>
          <h2 class="h2 article-title">ASYSTY</h2>
        </header>
        <section class="about-text">

          <br>
        </section>
        <!-- Kalendarz -->
        <section class="kalendarz-container">
          <div class="kalendarz-header">
            <button id="prevMonth" class="kalendarz-btn"><i class="fas fa-chevron-left"></i></button>
            <h2 id="currentMonth"></h2>
            <button id="nextMonth" class="kalendarz-btn"><i class="fas fa-chevron-right"></i></button>
          </div>
          <div class="kalendarz-grid">
            <div class="dni-tygodnia">
              <span>Pn</span><span>Wt</span><span>Śr</span><span>Czw</span><span>Pt</span><span>Sb</span><span>Nd</span>
            </div>
            <div id="kalendarz-dni" class="dni-container"></div>
          </div>
        </section>

        <!-- Panel Asyst Liturgicznych -->
        <div class="panel-container">
          <!-- Sekcja Kreatora Asyst -->
          <section id="sekcja-kreatora-asyst">
            <h2>Kreator Asyst</h2>
            <!-- Wybór szablonu asyst (opcjonalnie) -->
            <div class="form-group">
              <label for="wybor-szablonu">Wybierz szablon asyst:</label>
              <select id="wybor-szablonu">
                <option value="">-- Brak szablonu --</option>
                <!-- Tutaj możesz dynamicznie wypełnić opcjami, np. przy ładowaniu szablonów -->
              </select>
            </div>
            <!-- Pole do nadania nazwy asyście -->
            <div class="form-group">
              <label for="nazwa-asysty">Nazwa asysty:</label>
              <input type="text" id="nazwa-asysty" placeholder="Wpisz nazwę asysty">
            </div>
            <!-- Lista posług (dynamicznie dodawane wiersze) -->
            <div id="lista-poslug"></div>
            <!-- Przycisk dodaj posługę -->
            <button id="dodaj-posluge">Dodaj posługę</button>
            <!-- Przycisk zapisz asystę – pojawi się po dodaniu przynajmniej jednej posługi -->
            <button id="zapisz-asyste" style="display:none;">Zapisz</button>
          </section>

          <!-- Sekcja Asyst w wybranym dniu -->
          <section id="sekcja-asyst-dnia">
            <h2>Asysty w wybranym dniu</h2>
            <div id="lista-asyst-dnia">
              <!-- Tutaj będą wyświetlane zapisane asysty dla wybranej daty -->
            </div>
          </section>

          <!-- Sekcja Kreatora Funkcji (domyślnie zwinięta) -->
          <section id="sekcja-funkcji" class="rozwijalna zamknieta">
            <h2 class="naglowek-rozwijalny">Funkcje <span class="strzalka">▼</span></h2>
            <div class="zawartosc-rozwijalna">
              <!-- Lista funkcji -->
              <div id="lista-funkcji">
                <!-- Elementy z funkcjami dodawanymi dynamicznie -->
              </div>
              <div class="przyciski">
                <button id="dodaj-funkcje">Dodaj funkcję</button>
                <button id="zapisz-funkcje">Zapisz</button>
              </div>
            </div>
          </section>

          <!-- Sekcja Szablonów Asyst (domyślnie zwinięta) -->
          <section id="sekcja-szablonow" class="rozwijalna zamknieta">
            <h2 class="naglowek-rozwijalny">Szablony Asyst <span class="strzalka">▼</span></h2>
            <div class="zawartosc-rozwijalna">
              <!-- Lista szablonów -->
              <div id="lista-szablonow">
                <!-- Dynamicznie wypełniane szablony -->
              </div>
              <!-- Formularz tworzenia nowego szablonu -->
              <div class="form-group">
                <button id="utworz-szablon">Utwórz nowy szablon</button>
                <input type="text" id="nazwa-szablonu" placeholder="Nazwa szablonu">
              </div>
              <!-- Lista funkcji przypisanych do szablonu -->
              <div id="lista-funkcji-szablonu"></div>
            </div>
          </section>
        </div>

      </article>



      <!--
        - #HOME STRONA GŁÓWNA ALTARIUM
      -->

      <article class="about  active" data-page="główna">

        <header>
          <h2 class="h2 article-title">ALTARIUM</h2>
        </header>
        <br>
        <section class="about-text">
          <p>
            <strong>Króluj nam Chryste!</strong><br><br>
            Witamy w <strong>Altarium</strong> – przestrzeni stworzonej z&nbsp;myślą o <strong> Liturgicznej Służbie Ołtarza Parafii Ujanowice. </strong>Dzięki&nbsp;systemowi Altarium możesz łatwo sprawdzić harmonogram służby, aktualne miejsce w rankingu oraz zgłosić usprawiedliwienie swojej nieobecności. Cieszymy się, że jesteś częścią tej wspólnoty. Razem umacniamy naszą wiarę i&nbsp;,,SŁużmy Bogu z&nbsp;Radością".
          </p>
        </section>
        <br>

        <!--
          - Kalendarz Liturgiczny
        -->

        <section class="service">
          <h3 class="h3 service-title">Kalendarz Liturgiczny</h3>
          <ul class="service-list">
            <li class="service-item">

              <div class="service-icon-box">
                <img src="https://parafiaujanowice.pl/wp-content/uploads/2024/10/ikona-ministranci.png" alt="służba" width="40">
              </div>

              <div class="service-content-box">
                <h4 class="h4 service-item-title">Najbliższe obowiązkowe służenie</h4>
                <p id="next-duty" class="service-item-text">Ładowanie...</p>
              </div>

            </li>


            <li class="service-item">
              <div class="service-icon-box">
                <img src="https://parafiaujanowice.pl/wp-content/uploads/2024/10/ikona-msza.png" alt="dziszejsza msza" width="40">
              </div>
              <div class="service-content-box">
                <?php
                // Pobranie dzisiejszej daty w odpowiednim formacie
                $today = date('Y-m-d');
                $url = 'https://parafiaujanowice.pl/altarium-dane/loadDayInfo.php?date=' . $today;

                // Pobranie zawartości URL za pomocą file_get_contents()
                $response = @file_get_contents($url);

                // Sprawdzanie, czy żądanie się powiodło
                if ($response === FALSE) {
                  echo '<p>Błąd pobierania informacji o dniu. Spróbuj ponownie później.</p>';
                } else {
                  $dayInfo = json_decode($response, true);

                  if ($dayInfo === null) {
                    echo '<p>Błąd: Nieprawidłowy format danych JSON.</p>';
                  } elseif (isset($dayInfo['status']) && $dayInfo['status'] === 'error') {
                    echo '<p>' . htmlspecialchars($dayInfo['message']) . '</p>';
                  } else {
                    // Wyświetlenie godzin mszy, jeśli istnieją
                    if (isset($dayInfo['massTimes'])) {
                      echo '<h4 class="h4 service-item-title">Msze św: ' . htmlspecialchars($dayInfo['massTimes']) . '</h4>';
                      echo '<p class="service-item-text">Serdecznie zapraszamy do posługi podczas dzisiejszych Mszy Świętych w&nbsp;naszym kościele parafialnym.</p>';
                    } else {
                      echo '<p>Brak informacji o dzisiejszym dniu.</p>';
                    }
                  }
                }
                ?>
              </div>
            </li>

            <li class="service-item">
              <div class="service-icon-box">
                <img src="https://parafiaujanowice.pl/wp-content/uploads/2024/10/ikona-msza2.png" alt="kalendarz liturgiczny" width="40">
              </div>
              <div class="service-content-box">
                <?php
                // Pobranie dzisiejszej daty w odpowiednim formacie
                $today = date('Y-m-d');
                $url = 'https://parafiaujanowice.pl/altarium-dane/loadDayInfo.php?date=' . $today;

                // Pobranie zawartości URL za pomocą file_get_contents()
                $response = @file_get_contents($url);

                // Sprawdzanie, czy żądanie się powiodło
                if ($response === FALSE) {
                  echo '<p>Błąd pobierania informacji o dniu. Spróbuj ponownie później.</p>';
                } else {
                  $dayInfo = json_decode($response, true);

                  if ($dayInfo === null) {
                    echo '<p>Błąd: Nieprawidłowy format danych JSON.</p>';
                  } elseif (isset($dayInfo['status']) && $dayInfo['status'] === 'error') {
                    echo '<p>' . htmlspecialchars($dayInfo['message']) . '</p>';
                  } else {
                    // Wyświetlenie tytułu i opisu dnia, jeśli istnieją
                    if (isset($dayInfo['title'], $dayInfo['description'])) {
                      echo '<h4 class="h4 service-item-title">' . htmlspecialchars($dayInfo['title']) . '</h4>';
                      echo '<p class="service-item-text">' . htmlspecialchars($dayInfo['description']) . '</p>';
                    } else {
                      echo '<p>Brak informacji o dzisiejszym dniu.</p>';
                    }
                  }
                }
                ?>
              </div>
            </li>

            <li class="service-item">
              <div class="service-icon-box">
                <img src="https://parafiaujanowice.pl/wp-content/uploads/2024/10/ikona-kalendarz-liturgiczy.png" width="40">
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Czytania na dziś</h4>
                <p id="pierwsze-czytanie" class="service-item-text">Ładowanie...</p>
                <p id="drugie-czytanie" class="service-item-text">Ładowanie...</p>
                <p id="ewangelia" class="service-item-text">Ładowanie...</p>
              </div>
            </li>
          </ul>

        </section>

        <!--
          - Księgi Liturgiczne
        -->

        <section class="clients">

          <h3 class="h3 clients-title">Księgi Liturgiczne</h3>

          <ul class="clients-list has-scrollbar">

            <li class="clients-item">
              <a href="https://ministranci.waw.pl/wp-content/uploads/docs/Mszal.pdf">
                <img src="./images/mszał-rzymski.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="http://www.organum.pl/images/pdf/lm1.pdf">
                <img src="./images/lekcjonarz-1.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="http://www.organum.pl/images/pdf/lm2.pdf">
                <img src="./images/lekcjonarz-2.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="http://www.organum.pl/images/pdf/lm3.pdf">
                <img src="./images/lekcjonarz-3.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="http://www.organum.pl/images/pdf/lm4.pdf">
                <img src="./images/lekcjonarz-4.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="http://www.organum.pl/images/pdf/lm5.pdf">
                <img src="./images/lekcjonarz-5.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="http://www.organum.pl/images/pdf/lm6.pdf">
                <img src="./images/lekcjonarz-6.png">
              </a>
            </li>


          </ul>

        </section>
        <br>
        <!--
          - materiały formacyjne
        -->

        <section class="clients">

          <h3 class="h3 clients-title">Materiały Formacyjne</h3>

          <ul class="clients-list has-scrollbar">

            <li class="clients-item">
              <a href="https://zpasjidoliturgii.pl/">
                <img src="./images/logo-z-pasji-do-lturgii.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://lso.tarnow.pl/">
                <img src="./images/logo-lso.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://parafiaujanowice.pl/dekanalna-szkola-lektora/">
                <img src="./images/logo-DSL-2025.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://niezbednik.niedziela.pl/">
                <img src="./images/logo-niezbednik.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://www.facebook.com/profile.php?id=100094264145993">
                <img src="./images/logo-centrum-myśli.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://www.facebook.com/profile.php?id=61567131339018">
                <img src="./images/godlo-ksm.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://hallow.com/pl/">
                <img src="./images/logo-hallow.png">
              </a>
            </li>

            <li class="clients-item">
              <a href="https://bibliaaudio.pl/wideoaudio/">
                <img src="./images/logo-biblia-audio.png">
              </a>
            </li>

          </ul>

        </section>

      </article>


      <!--
        - #KALENDARZ
      -->

      <article class="about" data-page="kalendarz">
        <header>
          <h2 class="h2 article-title">KALENDARZ</h2>
        </header>
        <section class="about-text">
          <p>
            OPIS
          </p>
          <br>
        </section>
        <iframe src="https://calendar.google.com/calendar/embed?height=600&wkst=1&ctz=Europe%2FWarsaw&showTz=0&src=bHNvQHBhcmFmaWF1amFub3dpY2UucGw&color=%23039be5" style="border-width:0" width="800" height="600" frameborder="0" scrolling="no"></iframe>
      </article>


      <!--
        - #MATERIAŁY
      -->

      <article class="about" data-page="materiały">
        <header>
          <h2 class="h2 article-title">MATERIAŁY</h2>
        </header>
        <section class="about-text">
          <p>
            OPIS
          </p>
          <br>
        </section>
        <div class="card-body" style="padding: 0;">
          <iframe src="https://drive.google.com/embeddedfolderview?id=1elW_zz4gMpDQZxPIzNaQKiVxLYTSiJCo#list"
            style="width:100%; height:600px; border:none;"></iframe>
        </div>
      </article>

      <!--
        - #RANKING, PUNKTY, WPISY PUNKTOWE
      -->

      <article class="about" data-page="ranking">

        <header>
          <h2 class="h2 article-title">TYTUŁ</h2>
        </header>
        <br>
        <section class="about-text">
          <p>
            OPIS
          </p>
          <br>
        </section>

      </article>


      <!--
        - #SŁUŻENIA OBOWIĄZKOWE
      -->

      <article class="about" data-page="kokpit">
        <header>
          <h2 class="h2 article-title">KOKPIT</h2>
        </header>
        <section class="about-text">
          <p>
            OPIS
          </p>
          <br>
        </section>
        <!-- Sekcja "Służenia Obowiązkowe" -->
        <div id="weeklyDuties" class="tab-content">
          <h3><i class="fas fa-calendar-day"></i> Służenia Obowiązkowe</h3>
          <!-- Tabele dla każdej funkcji -->
          <div id="dutyTables" class="table-container"></div>
        </div>
      </article>



      <!--
        - #FREKFENCJA
      -->

      <article class="about" data-page="frekwencja">
        <header>
          <h2 class="h2 article-title">TYTUŁ</h2>
        </header>
        <section class="about-text">
          <p>
            OPIS
          </p>
          <br>
        </section>
      </article>









      <!--
        - #USPRAWIEDLIWIENIA
      -->

      <article class="contact" data-page="kontakt">
        <header>
          <h2 class="h2 article-title">TYTUŁ</h2>
        </header>
        <br>
        <section class="about-text">
          <p>
            opis
          </p>
        </section>
      </article>




    </div>

  </main>




  <!--
    - SCRIPT
  -->

  <script src="./js/panel-administratora.js"></script>
  <script src="./js/obecnosci.js"></script>
  <script src="./js/zarzadzanie-uzytkownikami.js"></script>
  <script src="./js/nabozenstwa.js"></script>
  <script src="./js/sluzenia.js"></script>

  <!--
    - ionicon link
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <script>
    // Jeśli użytkownik wrócił do strony "wstecz", wymuś odświeżenie
    window.addEventListener('pageshow', function(event) {
      if (event.persisted || performance.getEntriesByType("navigation")[0].type === "back_forward") {
        window.location.reload();
      }
    });
  </script>

</body>

</html>
