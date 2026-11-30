# Współtworzenie Trade-Free Link Guardian

Dziękuję, że rozważasz wkład. Kilka rzeczy wartych poznania, zanim zaczniesz.

## Struktura pojedynczego pliku — celowa, nie przypadkowa

Cały kod wtyczki mieści się w jednym pliku PHP, `trade-free-link-guardian.php`. To nie wybór chwili, lecz filozofia projektu: „without borders” — bez kroku budowania, bez zewnętrznych zależności do instalacji, działa po skopiowaniu jednego pliku. Jest częścią szerszego portfolio aplikacji jednoplikowych budowanych według tej samej zasady.

Jeśli przychodzisz z doświadczeniem w nowoczesnym tworzeniu dla WordPressa (przestrzenie nazw, autoloading, osobne pliki na klasę), ta struktura może wydać się nietypowa. Jest zamierzona, nie jest długiem technicznym do usunięcia dużym refaktoringiem. Wkład proponujący podział pliku na kilka nie zostanie przyjęty tylko z tego powodu — natomiast wkład ulepszający coś *wewnątrz* tej struktury (nowa funkcja, poprawka, dodatkowy test) jest mile widziany.

## Szybka orientacja w pliku

Na początku pliku znajduje się spis treści („TABLE OF CONTENTS”) — każda klasa ma dokładny tekst do wyszukania (na przykład `SECTION: TFLG_Checker`), który możesz znaleźć (Ctrl+F / Cmd+F) w dowolnym edytorze, aby przejść prosto do niej. Jest to preferowane zamiast numerów linii, które dezaktualizowałyby się przy każdej zmianie.

Trzynaście klas w skrócie:
- `TFLG_Util` — funkcje pomocnicze bez stanu, używane wszędzie
- `TFLG_DB` — schemat i wszystkie bezpośrednie zapytania do bazy danych
- `TFLG_Scanner` — wyodrębnia linki z treści
- `TFLG_Checker` — wykonuje żądanie HTTP, które rozstrzyga, czy link żyje
- `TFLG_Fixer` — sześć deterministycznych poprawek, zastosowanie/cofnięcie
- `TFLG_List_Table` — tabela ekranu Links (tylko admin)
- `TFLG_Admin` — HTML każdej strony administracyjnej, menu, CSS/JS
- `TFLG_Ajax` — każdy punkt końcowy `wp_ajax_`
- `TFLG_Network_Admin` — widok na poziomie sieci, tylko multisite
- `TFLG_Editor_Check` — ostrzeżenie przy zapisie wpisu
- `TFLG_404_Monitor` — pasywny dziennik błędów 404
- `TFLG_Cron` — opcjonalne zaplanowane skanowanie
- `TFLG_Plugin` — aktywacja, dezaktywacja, odinstalowanie, konstruktor, który wszystko łączy

## Testowanie — obowiązkowe, nie opcjonalne

Każda nowa funkcja lub poprawka musi być opatrzona testami. Istniejące testy nie działają przez klasyczny PHPUnit instalowany jako zależność — to samodzielne skrypty PHP, które wyodrębniają prawdziwy kod z głównego pliku (przez liczenie nawiasów klamrowych, nie przez zgadywanie tekstu) i uruchamiają go w izolacji, z minimalnymi zaślepkami dla potrzebnych funkcji WordPressa. Dla logiki JavaScript prawdziwe testy działają w Node.js — te, które dotykają manipulacji DOM (na przykład sortowanie w Book View), używają `jsdom` do prawdziwego, a nie powierzchownie symulowanego środowiska DOM.

Test, który tylko potwierdza to, czego i tak się spodziewasz, niewiele pomaga. Najbardziej użyteczne testy w tym projekcie to te, które sprawdzają dokładnie przypadek brzegowy, w którym łatwo się pomylić — na przykład że funkcja podglądu nigdy nie zapisuje do bazy danych albo że spis treści pozostaje zsynchronizowany z rzeczywistą treścią po zmianie kolejności.

## Bezpieczeństwo — bezpośrednia weryfikacja, nie założenie

Każde nowe zapytanie SQL musi używać `$wpdb->prepare()` z prawdziwymi parametrami, a nie interpolacji łańcuchów. Każda akcja zmieniająca stan (AJAX, formularz) musi sprawdzać zarówno uprawnienie (`current_user_can`), jak i nonce. Każda wyświetlana treść, która mogłaby pochodzić z mniej zaufanego źródła niż administrator — tytuł zewnętrznej strony, nagłówek HTTP wysłany przez odwiedzającego — musi być escapowana przy wyświetlaniu, a nie tylko oczyszczana przy wejściu.

## Bez telemetrii, bez wyjątków

Nic w tej wtyczce nie wysyła danych do usług zewnętrznych bez wyraźnej akcji użytkownika. Wkład dodający jakąkolwiek formę automatycznego raportowania na zewnętrzny serwer, choćby z najlepszymi intencjami, nie zostanie przyjęty.

## Jak przesłać wkład

Projekt ma zostać opublikowany na WordPress.org, z użyciem standardowego przepływu SVN tej platformy. W przypadku wkładów kodowych najprościej jest jasno opisać proponowaną zmianę i jej powód, wraz z odpowiednimi testami, i przesłać je bezpośrednio autorowi (zob. dane kontaktowe w nagłówku wtyczki lub w readme.txt).
