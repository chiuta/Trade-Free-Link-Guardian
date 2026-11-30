# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · **Polski** · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Wersja:** 2.3.3 · **Ostatnia aktualizacja:** 22 listopada 2026

**Status:** aplikacja webowa — stabilna; wtyczka WordPress (1.34.0) — eksperymentalna (jeszcze nie uruchomiona na prawdziwym WordPressie przez niezależnego testera). **Offline:** aplikacja webowa działa w pełni offline; wtyczka działa na Twoim serwerze i potrzebuje internetu tylko do sprawdzania linków zewnętrznych (oraz, jeśli to włączysz, do wyszukiwania w Wayback).

Języki interfejsu: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Dwa warianty:** wtyczka WordPress (plik `trade-free-link-guardian.php`) oraz **aplikacja webowa w jednym pliku** (`index.html`), która działa w przeglądarce, offline, bez WordPressa: **[Na żywo](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — aplikacja webowa](screenshot.en.png)

## Aplikacja webowa (`index.html`)

Wklejasz lub wczytujesz HTML, Markdown, tekst, eksport WXR albo mapę witryny (sitemap) i otrzymujesz: wyodrębnione i sklasyfikowane linki, problemy wykryte offline (http, parametry śledzące, www/bez www, duplikaty, błędnie zbudowane adresy), deterministyczne poprawki z możliwością cofnięcia, poprawiony dokument, eksport CSV (z ochroną przed wstrzykiwaniem formuł) i JSON, a także raport do wydruku. Rumuński i angielski; skróty klawiszowe. Nie wysyła żadnych żądań sieciowych i nie ma śledzenia, ciasteczek ani kont. Nie sprawdza, czy linki zewnętrzne odpowiadają (przeglądarka nie pozwala na to niezawodnie) — do tego użyj wtyczki.

![Trade-Free Link Guardian — baner](.wordpress-org/banner-1544x500.png)

Wtyczka WordPress, która znajduje martwe linki we wpisach, stronach, menu i widżetach i deterministycznie naprawia wszystko, co da się naprawić — działa na Twoim serwerze, bez konta SaaS i bez telemetrii.

## Czym jest

Lokalny sprawdzacz linków. Linki wewnętrzne są sprawdzane strukturalnie (baza danych i system plików), zewnętrzne — żądaniem HTTP wysyłanym bezpośrednio przez Twój serwer do celu linku. Wtyczka to jeden plik PHP (`trade-free-link-guardian.php`), bez kroku budowania i bez dołączonych zależności — filozofia „bez granic” / trade-free.

## Funkcje (sprawdzone w kodzie)

- Skanowanie: wpisy, strony i wybrane publiczne typy treści, menu klasyczne i blokowe, widżety, opcjonalnie obrazy; wyodrębnianie zarówno z HTML, jak i z atrybutów bloków.
- Sprawdzanie: HEAD z awaryjnym GET `Range: bytes=0-0`; przekierowania śledzone krok po kroku (maks. 5), z rozróżnieniem trwałych (301/308) i tymczasowych; równoległe sprawdzanie (domyślnie 20); unikalny URL jest sprawdzany tylko raz na skan.
- Poprawki automatyczne (każdą można włączyć/wyłączyć w Ustawieniach): `http`→`https`, przełączanie `www.`, podążanie za trwałym przekierowaniem do ostatecznego celu, zmieniony slug (`_wp_old_slug`), inne wzorce deterministyczne.
- Poprawki ręczne: zamiana URL, usunięcie linku (tekst/obraz zostaje), przywrócenie z kosza, notatka, ignorowanie.
- Dziennik poprawek z cofaniem (wyjątek: usunięcie linku nie jest cofane automatycznie); „raport propozycji”, który niczego nie zmienia.
- Monitor 404 i lokalne reguły przekierowań 301/302/410 (dokładne dopasowanie ścieżki).
- Harmonogram WP-Cron (wył./codziennie/co tydzień) z e-mailem powiadamiającym; ostrzeżenie w edytorze o linkach już znanych jako martwe.
- Eksport CSV (z ochroną przed wstrzykiwaniem formuł), raport zgodności do wydruku, multisite.
- Opcjonalnie, domyślnie wyłączone: wykrywanie „dryfu” treści, wyszukiwanie w Wayback Machine, linki do archive.today i Memento.
- **Symulacja i odwracalny dziennik (2.0.0, aplikacja webowa):** „Symuluj” pokazuje, dokument po dokumencie, co dokładnie zmieniłaby partia poprawek, zanim ją zastosujesz; potem „Pokaż różnice” wypisuje zmianę wiersz po wierszu, możesz cofnąć wszystkie poprawki jednego dokumentu lub każdy wpis, a dziennik eksportuje się jako JSON. „Analizuj ponownie” prosi teraz o potwierdzenie (czyści historię cofania).
- **Zakres:** zmiany dotyczą aplikacji webowej (pobrane pliki, nie działająca witryna); wtyczka WordPress nie była modyfikowana ani testowana na prawdziwym WordPressie, więc odwracalny dziennik dla wpisów w bazie danych, raport według kategorii, łańcuchy przekierowań i wykrywanie soft-404 pozostają pracą dla wtyczki.

## Instrukcja użytkownika

1. Skopiuj folder do `wp-content/plugins/` (lub zainstaluj archiwum przez **Plugins → Add New → Upload**) i aktywuj go.
2. **Link Guardian → Settings**: wybierz typy treści i dozwolone poprawki automatyczne.
3. **Link Guardian → Dashboard → Scan now**.
4. W **Links** filtruj według „Broken”; w każdym wierszu: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Przed poprawkami zbiorczymi użyj raportu propozycji; potem możesz cofać z **Fix log**.
6. Przed pierwszymi poprawkami zbiorczymi zrób kopię zapasową bazy danych.

## Zgodność, harmonogram i raport e-mailem (wtyczka)

- **Deklarowana zgodność:** WordPress 6.5+ i PHP 7.4+ (nagłówki `Requires at least`, `Requires PHP`). Nagłówek `Tested up to: 7.1` jest deklaracją opiekuna, **do zweryfikowania**: wtyczkę sprawdzono analizą kodu i `php -l` (PHP 8.3.6), nie uruchamiano jej na każdej kombinacji WordPress/PHP. Szybkie wyszukiwanie typowych konstrukcji wyłącznie z PHP 8 (`match`, `?->`, enumy, `readonly`, atrybuty) nie znalazło żadnej, co wspiera, ale nie dowodzi zgodności z PHP 7.4. Według make.wordpress.org harmonogram WordPressa 7.0 podaje 20 maja 2026 jako datę wydania, a WordPress 7.1 został wydany najpóźniej 2 września 2026 (wpis o harmonogramie 7.1.1), więc `Tested up to: 7.1` wskazuje wydaną wersję; wtyczka nadal nie została na niej uruchomiona (sprawdzono 2 listopada 2026).
- **Harmonogram (WP-Cron):** Settings → „Schedule & notifications”: Off / Daily / Weekly (domyślnie Weekly). Jedno zdarzenie `tflg_cron_tick` (pierwsze uruchomienie ≈ 1 godzinę po zapisaniu), małe porcje z kolejnym zdarzeniem co minutę, aż przebieg się zakończy, blokada przed nakładaniem się ticków oraz dzienny `tflg_daily_snapshot` dla historii kondycji. WP-Cron działa tylko wtedy, gdy witryna ma odwiedziny: na mało odwiedzanych witrynach lub z `DISABLE_WP_CRON` wywołuj `wp-cron.php` / `wp cron event run --due-now` z harmonogramu serwera.
- **Raport e-mailem:** domyślnie włączony; po **zaplanowanym** skanie, jeśli przybyło uszkodzonych linków, na skonfigurowany adres lub na e-mail administratora wysyłany jest jeden e-mail w postaci zwykłego tekstu (`wp_mail()`) z liczbą nowych/wszystkich i linkiem do listy. Nie jest wysyłany po skanach ręcznych; od wtyczki 1.34.0 wymienia też do 10 uszkodzonych URL (potem „... and N more”); tekst wiadomości przetestowano samodzielnym skryptem PHP, ale `wp_mail()`, WP-Cron i zapytanie do bazy danych **nie były** uruchamiane na prawdziwym WordPressie.
- **Katalog WordPress.org:** `readme.txt` jest w formacie wordpress.org (nagłówki, FAQ z trzema powyższymi tematami i usługami zewnętrznymi, changelog), a `.wordpress-org/` zawiera ikony i banery. **Nie zgłoszono ani nie opublikowano**; przed zgłoszeniem: sprawdź, czy `Contributors: alexio` jest prawdziwą nazwą użytkownika na wordpress.org, zweryfikuj `Tested up to` i uruchom narzędzie Plugin Check na prawdziwej instalacji.


## Prywatność i sieć

- Jedyne wychodzące żądania HTTP: (1) sprawdzanie linków w Twojej własnej treści (w tym opcjonalny dryf, który pobiera najwyżej 1 MiB strony); (2) opcjonalnie `archive.org/wayback/available?url=...`, gdy klikniesz „Find archived version”, tylko jeśli ustawienie jest włączone. Linki archive.today / Memento / Buy Me a Coffee to zwykłe linki otwierane przez Twoją przeglądarkę po kliknięciu.
- Nie ma samoaktualizacji, analityki, licencji ani połączeń „phone-home”.
- **User-Agent:** domyślnie wtyczka wysyła User-Agent przeglądarki Chrome (edytowalne ustawienie), a nie taki, który ją identyfikuje; cele nie dowiadują się z nagłówka nazwy Twojej witryny. W Settings możesz ustawić uczciwy, w postaci `TradeFreeLinkGuardian/x.y (+site)`.
- **Monitor 404** działa na żądaniach odwiedzających, którzy trafiają na 404, i domyślnie zapisuje żądaną ścieżkę, nagłówek Referer (jeśli występuje) oraz wskaźnik bot/człowiek; nie zapisuje adresów IP. Jest usuwany po 60 dniach i można go wyłączyć w Settings. Jeśli masz odwiedzających z UE, wspomnij o tym w polityce prywatności.
- Odinstalowanie (usunięcie z Plugins) usuwa utworzone przez wtyczkę tabele, opcje i transienty.

## Ograniczenia i ostrzeżenia

- Wtyczka **modyfikuje prawdziwą treść** (`post_content`, widżety, menu). Rób kopie zapasowe. Usunięcie linku nie jest cofane automatycznie; w przypadku pozycji menu klasycznego usunięcie **kasuje pozycję bezpowrotnie**.
- Poprawka „trwałe przekierowanie” przepisuje link na miejsce, do którego prowadzi przekierowanie witryny strony trzeciej; jeśli ta witryna została przejęta przez kogoś innego, Twój link podąża za nowym celem. Wyłącz opcję, jeśli nie chcesz tego ryzyka.
- Kod 403 często oznacza blokowanie botów, a nie martwy link.
- Wersje przed 1.33.1 mogły usuwać ukośniki odwrotne z treści wpisów zmodyfikowanych poprawkami; w przypadku dotkniętych wpisów użyj Wersji (Revisions) WordPressa.
- Testowano tylko analizą kodu i `php -l`; w ramach tego audytu nie uruchomiono jej na instalacji WordPressa.
- Interfejs ma 8 języków (RO, EN, FR, IT, ES, PT, DE, HU), wybieranych z selektora (domyślnie zgodnie z językiem przeglądarki, w przeciwnym razie angielski; wybór nie jest zapamiętywany, zgodnie z zasadą trade-free).

## Uruchamianie lokalne

Nie ma budowania. Do programowania: `wp-content/plugins/trade-free-link-guardian/` + lokalna instancja WordPressa. Zobacz [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). Folder `.wordpress-org/` zawiera ikony i banery dla katalogu WordPress.org.

## Historia / Changelog

### 2.0.1 — 2026-10-27
- Tylko dokumentacja (wtyczka pozostaje na 1.33.1, nietknięta): deklarowana zgodność, harmonogram WP-Cron, raport e-mailem i usługi zewnętrzne w `README` i `readme.txt`; wiersze „Status” i „Offline”; `CHANGELOG.md`. Wcześniej: v2.0.0.

### 1.36.4 — 2026-10-23
- Wykrywanie hosta lokalnego: `localhostile.com` lub `10.example.com` nie są już traktowane jako lokalne (i nie omijają już ostrzeżenia „http, nie https”); `localhost`, adresy IP i `*.local/.internal/.lan` pozostają lokalne.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: cele dotykowe i minimalny rozmiar tekstu

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 z 600 000 iteracji, ochrona przed clickjackingiem.

### 1.36.0 — 2026-10-22
- Narzędzie webowe działa teraz naprawdę offline: prawdziwy service worker (cache-first z rewalidacją w tle), manifest PWA i ikony; można je zainstalować, gdy jest serwowane przez https. Plik nadal działa samodzielnie z file://.
- Poprawiono etykietę przejrzystości: przykładowe dane demo nie pojawiają się już jako fałszywy zewnętrzny host (egress jest teraz pusty); serviceWorker jest zadeklarowany i wymieniono 8 języków interfejsu.

### 1.34.0 — 2026-10-14
- Kopia zapasowa i etykietowanie danych (fff-kit).

### web 1.33.5 — 12 października 2026
- Wersja i data ostatniej aktualizacji są pokazywane w aplikacji (stopka); wtyczka pozostaje na 1.33.1, nietknięta.

### web 1.33.4 — 11 października 2026
- Aplikacja webowa: błędne schematy, takie jak `htp:/bad` (z jednym ukośnikiem), są teraz oznaczane jako błędnie zbudowany URL; nowe kontrole: `http:example.com` (bez ukośników, z naprawą do `http://example.com`) oraz port poza zakresem 0–65535.
- Hash CSP skryptu został przeliczony; wtyczka pozostaje na 1.33.1, nietknięta.

### web 1.33.3 — 11 października 2026
- Aplikacja webowa: skróty klawiszowe (Ctrl+Enter w polu tekstowym analizuje wklejony tekst; „/” przenosi fokus na filtr wyników), z podpowiedzią w interfejsie (rumuński i angielski); respektuje `prefers-reduced-motion`.
- Naprawiono: wersja pokazywana w nagłówku, ta w eksportach (`version` w JSON) i ta w README są teraz zgodne (1.33.3-web); wtyczka pozostaje na 1.33.1, nietknięta.

### web 1.33.2 — 11 października 2026
- Aplikacja webowa: nowa poprawka „Napraw błędny schemat” (http// → http://, http:/, http;//, htps://, http:///, podwójny schemat); link „http//bad” jest teraz naprawiany co do schematu, choć pozostaje oznaczony jako pozbawiony TLD.
- Hash CSP skryptu został przeliczony; wersja aplikacji webowej 1.33.2 (wtyczka pozostaje na 1.33.1, nietknięta).

## Licencja

MIT (zob. `LICENSE`).

## Autor

Alexio — Alexandru-Ionuț Chiuță · kontakt: alexio@trom.tf · https://trom.tf/

## Podsumowanie

Samodzielnie hostowany sprawdzacz uszkodzonych linków dla WordPressa i deterministyczny naprawiacz linków (jeden plik PHP, WordPress 6.5+, PHP 7.4+). Każde żądanie wychodzące trafia do linku w Twojej własnej treści; jedyne opcjonalne wywołanie strony trzeciej to wyszukiwanie w Wayback Machine, które uruchamiasz ręcznie. Bez telemetrii, bez SaaS. Wersja 1.33.1 naprawia lukę SSRF w sprawdzaczu równoległym oraz błąd usuwania ukośników odwrotnych przy przepisywaniu treści. Edytuje prawdziwą treść wpisów: rób kopie zapasowe.
