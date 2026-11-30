# Přispívání do Trade-Free Link Guardian

Děkuji, že zvažujete příspěvek. Pár věcí, které je užitečné vědět, než začnete.

## Struktura jediného souboru — záměrná, nikoli náhodná

Veškerý kód pluginu je v jediném souboru PHP, `trade-free-link-guardian.php`. Není to momentální rozhodnutí, je to filozofie projektu: „without borders“ — žádný krok sestavení, žádné externí závislosti k instalaci, funkční pouhým zkopírováním jediného souboru. Je součástí širšího portfolia aplikací o jednom souboru postavených na stejném principu.

Pokud přicházíte se zkušeností z moderního vývoje pro WordPress (jmenné prostory, autoloading, samostatné soubory pro každou třídu), může se vám struktura zdát neobvyklá. Je záměrná, nikoli technický dluh, který by se měl řešit velkým refaktoringem. Příspěvek, který navrhuje rozdělit soubor na více souborů, nebude přijat jen z tohoto důvodu — ale příspěvek, který něco zlepšuje *uvnitř* této struktury (nová funkce, oprava, další test), je vítán.

## Rychlá orientace v souboru

Na začátku souboru je obsah („TABLE OF CONTENTS“) — každá třída má přesný hledaný text (například `SECTION: TFLG_Checker`), který můžete v libovolném editoru vyhledat (Ctrl+F / Cmd+F) a přeskočit přímo tam. To je lepší než čísla řádků, která by se při jakékoli změně zastarala.

Třináct tříd ve stručnosti:
- `TFLG_Util` — bezstavové pomocné funkce používané všude
- `TFLG_DB` — schéma a všechny přímé dotazy do databáze
- `TFLG_Scanner` — extrahuje odkazy z obsahu
- `TFLG_Checker` — provádí požadavek HTTP, který rozhoduje, zda odkaz žije
- `TFLG_Fixer` — šest deterministických oprav, použití/vrácení
- `TFLG_List_Table` — tabulka obrazovky Links (jen admin)
- `TFLG_Admin` — HTML každé administrátorské stránky, menu, CSS/JS
- `TFLG_Ajax` — každý koncový bod `wp_ajax_`
- `TFLG_Network_Admin` — pohled na úrovni sítě, jen multisite
- `TFLG_Editor_Check` — upozornění při ukládání příspěvku
- `TFLG_404_Monitor` — pasivní protokol chyb 404
- `TFLG_Cron` — volitelné plánované skenování
- `TFLG_Plugin` — aktivace, deaktivace, odinstalace, konstruktor, který vše propojí

## Testování — povinné, nikoli volitelné

Ke každé nové funkci nebo opravě musí patřit testy. Stávající testy neběží přes klasický PHPUnit nainstalovaný jako závislost — jsou to samostatné skripty PHP, které z hlavního souboru extrahují skutečný kód (počítáním složených závorek, nikoli domněnkami o textu) a spouštějí jej izolovaně, s minimálními náhražkami (stub) potřebných funkcí WordPressu. U logiky v JavaScriptu skutečné testy běží v Node.js — ty, které se dotýkají manipulace s DOM (například řazení v Book View), používají `jsdom` pro skutečné, nikoli povrchně simulované prostředí DOM.

Test, který jen potvrzuje to, co už očekáváte, moc nepomáhá. Nejužitečnější testy v tomto projektu jsou ty, které ověřují právě okrajový případ, v němž se snadno chybuje — například že funkce náhledu nikdy nezapisuje do databáze, nebo že obsah (table of contents) zůstává po přeuspořádání synchronizován se skutečným obsahem.

## Bezpečnost — přímá kontrola, nikoli předpoklad

Každý nový dotaz SQL musí používat `$wpdb->prepare()` se skutečnými parametry, nikoli interpolaci řetězců. Každá akce, která mění stav (AJAX, formulář), musí ověřit jak oprávnění (`current_user_can`), tak nonce. Každý zobrazený obsah, který by mohl pocházet z méně důvěryhodného zdroje než administrátor — název externí stránky, hlavička HTTP odeslaná návštěvníkem — musí být při zobrazení escapován, nikoli jen očištěn při vstupu.

## Žádná telemetrie, žádné výjimky

Nic v tomto pluginu neodesílá data externím službám bez výslovné akce uživatele. Příspěvek, který přidává jakoukoli formu automatického hlášení na externí server, byť sebelépe míněný, nebude přijat.

## Jak odeslat příspěvek

Projekt bude zveřejněn na WordPress.org s využitím standardního toku SVN této platformy. U příspěvků kódu je nejjednodušší jasně popsat navrhovanou změnu a její důvod spolu s odpovídajícími testy a poslat je přímo autorovi (viz kontaktní údaje v hlavičce pluginu nebo v readme.txt).
