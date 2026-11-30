# Prispievanie do Trade-Free Link Guardian

Ďakujem, že zvažujete príspevok. Pár užitočných vecí, ktoré treba vedieť, než začnete.

## Štruktúra jediného súboru — zámerná, nie náhodná

Celý kód pluginu je v jedinom súbore PHP, `trade-free-link-guardian.php`. Nie je to momentálna voľba, je to filozofia projektu: „without borders“ — žiadny krok zostavenia, žiadne externé závislosti na inštaláciu, funguje iba skopírovaním jediného súboru. Je súčasťou širšieho portfólia single-file aplikácií postavených na rovnakom princípe.

Ak prichádzate so skúsenosťou s modernou vývojom pre WordPress (menné priestory, autoloading, samostatné súbory pre každú triedu), štruktúra sa vám môže zdať nezvyčajná. Je zámerná, nie technický dlh na vyriešenie veľkým refaktoringom. Príspevok, ktorý navrhuje rozdeliť súbor na viacero, nebude prijatý iba z tohto dôvodu — ale príspevok, ktorý zlepšuje niečo *vo vnútri* tejto štruktúry (nová funkcia, oprava, ďalší test), je vítaný.

## Rýchla orientácia v súbore

Na začiatku súboru je obsah („TABLE OF CONTENTS“) — každá trieda má presný text na vyhľadanie (napríklad `SECTION: TFLG_Checker`), ktorý môžete hľadať (Ctrl+F / Cmd+F) v ľubovoľnom editore a dostať sa priamo tam. Uprednostňuje sa pred číslami riadkov, ktoré by sa pri každej zmene zastarali.

Trinásť tried v skratke:
- `TFLG_Util` — pomocné funkcie bez stavu, používané všade
- `TFLG_DB` — schéma a všetky priame dopyty do databázy
- `TFLG_Scanner` — extrahuje odkazy z obsahu
- `TFLG_Checker` — vykoná požiadavku HTTP, ktorá rozhodne, či odkaz žije
- `TFLG_Fixer` — šesť deterministických opráv, uplatnenie/vrátenie
- `TFLG_List_Table` — tabuľka obrazovky Links (iba admin)
- `TFLG_Admin` — HTML každej administračnej stránky, menu, CSS/JS
- `TFLG_Ajax` — každý koncový bod `wp_ajax_`
- `TFLG_Network_Admin` — zobrazenie na úrovni siete, iba multisite
- `TFLG_Editor_Check` — upozornenie pri ukladaní príspevku
- `TFLG_404_Monitor` — pasívny záznam chýb 404
- `TFLG_Cron` — voliteľné plánované skenovanie
- `TFLG_Plugin` — aktivácia, deaktivácia, odinštalovanie, konštruktor, ktorý všetko prepája

## Testovanie — povinné, nie voliteľné

Každá nová funkcia alebo oprava musí byť sprevádzaná testami. Existujúce testy nebežia cez klasický PHPUnit nainštalovaný ako závislosť — sú to samostatné skripty PHP, ktoré extrahujú skutočný kód z hlavného súboru (počítaním zložených zátvoriek, nie predpokladmi o texte) a spúšťajú ho izolovane, s minimálnymi stubmi pre potrebné funkcie WordPressu. Pre logiku JavaScriptu bežia skutočné testy v Node.js — tie, ktoré sa dotýkajú manipulácie s DOM (napríklad triedenie v Book View), používajú `jsdom` pre skutočné prostredie DOM, nie povrchne simulované.

Test, ktorý len potvrdzuje to, čo už očakávate, veľmi nepomáha. Najužitočnejšie testy v tomto projekte sú tie, ktoré overujú presne okrajový prípad, v ktorom sa ľahko pomýliť — napríklad že funkcia náhľadu nikdy nezapisuje do databázy alebo že obsah zostáva po zmene poradia synchronizovaný so skutočným obsahom.

## Bezpečnosť — priama kontrola, nie predpoklad

Každý nový dopyt SQL musí používať `$wpdb->prepare()` so skutočnými parametrami, nie interpoláciu reťazcov. Každá akcia, ktorá mení stav (AJAX, formulár), musí overiť oprávnenie (`current_user_can`) aj nonce. Každý zobrazený obsah, ktorý by mohol pochádzať zo zdroja menej dôveryhodného než administrátor — titulok externej stránky, hlavička HTTP odoslaná návštevníkom — sa musí escapovať pri zobrazení, nielen očistiť pri vstupe.

## Bez telemetrie, bez výnimiek

Nič v tomto plugine neodosiela údaje externým službám bez výslovnej akcie používateľa. Príspevok, ktorý pridáva akúkoľvek formu automatického hlásenia na externý server, nech je akokoľvek dobre mienený, nebude prijatý.

## Ako odoslať príspevok

Projekt sa má zverejniť na WordPress.org pomocou štandardného pracovného postupu SVN tejto platformy. Pri príspevkoch kódu je najjednoduchšie jasne opísať navrhovanú zmenu a jej dôvod spolu s príslušnými testami a poslať to priamo autorovi (pozri kontaktné údaje v hlavičke pluginu alebo v readme.txt).
