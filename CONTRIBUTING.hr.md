# Doprinos projektu Trade-Free Link Guardian

Hvala što razmišljaš o doprinosu. Evo nekoliko korisnih stvari koje treba znati prije nego počneš.

## Struktura jedne datoteke — namjerna, ne slučajna

Sav kôd dodatka nalazi se u jednoj PHP datoteci, `trade-free-link-guardian.php`. To nije trenutačan izbor, nego filozofija projekta: „without borders” — bez koraka izgradnje, bez vanjskih ovisnosti za instalaciju, funkcionalno samo kopiranjem jedne datoteke. Dio je šireg portfelja single-file aplikacija izgrađenih na istom načelu.

Ako dolaziš iz modernog WordPress razvoja (imenski prostori, autoloading, zasebne datoteke po klasi), struktura ti može djelovati neobično. Namjerna je, a ne tehnički dug koji treba riješiti velikim refaktoriranjem. Doprinos koji predlaže razdvajanje datoteke na više njih neće biti prihvaćen samo zbog tog razloga — ali doprinos koji poboljšava nešto *unutar* ove strukture (nova funkcija, ispravak, dodatni test) je dobrodošao.

## Brza orijentacija u datoteci

Na početku datoteke nalazi se sadržaj („TABLE OF CONTENTS”) — svaka klasa ima točan tekst za pretraživanje (na primjer `SECTION: TFLG_Checker`) koji možeš potražiti (Ctrl+F / Cmd+F) u bilo kojem uređivaču da bi došao ravno do nje. Preferira se umjesto brojeva redaka, koji bi zastarjeli pri svakoj izmjeni.

Trinaest klasa, ukratko:
- `TFLG_Util` — pomoćne funkcije bez stanja, korištene posvuda
- `TFLG_DB` — shema i svi izravni upiti prema bazi podataka
- `TFLG_Scanner` — izdvaja poveznice iz sadržaja
- `TFLG_Checker` — šalje HTTP zahtjev koji odlučuje je li poveznica živa
- `TFLG_Fixer` — šest determinističkih ispravaka, primjena/poništavanje
- `TFLG_List_Table` — tablica zaslona Links (samo admin)
- `TFLG_Admin` — HTML svake admin stranice, izbornik, CSS/JS
- `TFLG_Ajax` — svaka krajnja točka `wp_ajax_`
- `TFLG_Network_Admin` — prikaz na razini mreže, samo multisite
- `TFLG_Editor_Check` — upozorenje pri spremanju objave
- `TFLG_404_Monitor` — pasivni dnevnik pogrešaka 404
- `TFLG_Cron` — neobvezno planirano skeniranje
- `TFLG_Plugin` — aktivacija, deaktivacija, deinstalacija, konstruktor koji sve povezuje

## Testiranje — obavezno, ne neobavezno

Svaku novu funkciju ili ispravak moraju pratiti testovi. Postojeći testovi ne rade preko klasičnog PHPUnita instaliranog kao ovisnost — to su samostalne PHP skripte koje izdvajaju stvarni kôd iz glavne datoteke (brojanjem vitičastih zagrada, a ne pretpostavkama o tekstu) i izvode ga izolirano, s minimalnim stubovima za potrebne WordPress funkcije. Za JavaScript logiku, stvarni testovi rade s Node.js — oni koji diraju manipulaciju DOM‑om (na primjer sortiranje u Book View) koriste `jsdom` za pravo, a ne površno simulirano DOM okruženje.

Test koji samo potvrđuje ono što već očekuješ da će se dogoditi ne pomaže mnogo. Najkorisniji testovi u ovom projektu su oni koji provjeravaju upravo granični slučaj u kojem je lako pogriješiti — na primjer, da funkcija pregleda nikad ne piše u bazu podataka ili da sadržaj ostaje sinkroniziran sa stvarnim sadržajem nakon promjene redoslijeda.

## Sigurnost — izravna provjera, a ne pretpostavka

Svaki novi SQL upit mora koristiti `$wpdb->prepare()` sa stvarnim parametrima, a ne interpolaciju nizova. Svaka radnja koja mijenja stanje (AJAX, obrazac) mora provjeriti i sposobnost (`current_user_can`) i nonce. Svaki prikazani sadržaj koji bi mogao doći iz manje pouzdanog izvora od administratora — naslov vanjske stranice, HTTP zaglavlje koje je poslao posjetitelj — mora se escapeati pri prikazu, a ne samo čistiti pri unosu.

## Bez telemetrije, bez iznimaka

Ništa u ovom dodatku ne šalje podatke vanjskim uslugama bez izričite radnje korisnika. Doprinos koji dodaje bilo koji oblik automatskog izvještavanja vanjskom poslužitelju, koliko god dobronamjeran, neće biti prihvaćen.

## Kako poslati doprinos

Projekt će biti objavljen na WordPress.org, koristeći standardni SVN tijek platforme. Za doprinose kôdu najjednostavnije je jasno opisati predloženu izmjenu i njezin razlog, zajedno s odgovarajućim testovima, izravno autoru (vidi podatke za kontakt u zaglavlju dodatka ili u readme.txt).
