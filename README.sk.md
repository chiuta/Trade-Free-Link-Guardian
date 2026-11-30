# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · **Slovenčina** · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Verzia:** 2.3.3 · **Posledná aktualizácia:** 22. novembra 2026

**Stav:** webová aplikácia — stabilná; doplnok pre WordPress (1.34.0) — experimentálny (zatiaľ ho nespustil nezávislý tester na skutočnom WordPresse). **Offline:** webová aplikácia funguje úplne offline; doplnok beží na vašom serveri a internet potrebuje len na kontrolu externých odkazov (a, ak to zapnete, na dopyt do Wayback).

Jazyky rozhrania: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Dva varianty:** doplnok pre WordPress (súbor `trade-free-link-guardian.php`) a **webová aplikácia v jedinom súbore** (`index.html`), ktorá beží v prehliadači, offline, bez WordPressu: **[Naživo](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — webová aplikácia](screenshot.en.png)

## Webová aplikácia (`index.html`)

Vložíte alebo nahráte HTML, Markdown, text, export WXR alebo mapu stránok a získate: extrahované a klasifikované odkazy, problémy zistené offline (http, parametre sledovania, www/bez www, duplicity, chybne zapísané adresy), deterministické opravy s možnosťou vrátenia, opravený dokument, export do CSV (s ochranou pred vkladaním vzorcov) a JSON, ako aj tlačiteľnú správu. Rumunčina a angličtina; klávesové skratky. Nevykonáva žiadne sieťové požiadavky a nemá sledovanie, súbory cookie ani účty. Nekontroluje, či externé odkazy odpovedajú (prehliadač to spoľahlivo nepovoľuje) — na to použite doplnok.

![Trade-Free Link Guardian — banner](.wordpress-org/banner-1544x500.png)

Doplnok pre WordPress, ktorý nájde nefunkčné odkazy v príspevkoch, stránkach, ponukách a widgetoch a deterministicky opraví všetko, čo sa opraviť dá — beží na vašom serveri, bez účtu SaaS a bez telemetrie.

## Čo to je

Lokálny kontrolór odkazov. Interné odkazy sa kontrolujú štrukturálne (databáza a súborový systém), externé HTTP požiadavkou, ktorú váš server posiela priamo na cieľ odkazu. Doplnok je jediný súbor PHP (`trade-free-link-guardian.php`), bez kroku zostavenia a bez priložených závislostí — filozofia „bez hraníc“ / trade-free.

## Funkcie (overené v kóde)

- Skenovanie: príspevky, stránky a vybrané verejné typy obsahu, klasické a blokové ponuky, widgety, voliteľne obrázky; extrakcia z HTML aj z atribútov blokov.
- Kontrola: HEAD s náhradou GET `Range: bytes=0-0`; presmerovania sa sledujú krok za krokom (max. 5), pričom sa rozlišujú trvalé (301/308) od dočasných; súbežné kontroly (predvolene 20); jedinečná URL sa pri jednom skenovaní kontroluje iba raz.
- Automatické opravy (každú možno zapnúť alebo vypnúť v Nastaveniach): `http`→`https`, prepnutie `www.`, sledovanie trvalého presmerovania až na konečný cieľ, premenovaný slug (`_wp_old_slug`), ďalšie deterministické vzory.
- Manuálne opravy: nahradenie URL, odstránenie odkazu (text/obrázok sa zachová), obnovenie z koša, poznámka, ignorovanie.
- Denník opráv s možnosťou vrátenia (výnimka: odstránenie odkazu sa automaticky nevracia); „správa návrhov“, ktorá nič nemení.
- Monitor 404 a lokálne pravidlá presmerovania 301/302/410 (presná zhoda cesty).
- Plánovanie WP-Cron (vypnuté/denne/týždenne) s oznamovacím e-mailom; upozornenie v editore pri odkazoch, o ktorých už je známe, že sú nefunkčné.
- Export do CSV (s ochranou pred vkladaním vzorcov), tlačiteľná správa o súlade, multisite.
- Voliteľné, predvolene vypnuté: zisťovanie „posunu“ obsahu, dopyt do Wayback Machine, odkazy na archive.today a Memento.
- **Simulácia a vratný denník (2.0.0, webová aplikácia):** „Simulovať“ ukáže, dokument po dokumente, čo presne by dávka opráv zmenila, skôr než ju použijete; potom „Zobraziť rozdiely“ vypíše zmenu riadok po riadku, môžete vrátiť všetky opravy jedného dokumentu alebo každý záznam a denník sa exportuje ako JSON. „Analyzovať znova“ teraz žiada o potvrdenie (vymaže históriu vrátení).
- **Rozsah:** zmeny sa týkajú webovej aplikácie (stiahnuté súbory, nie živý web); doplnok pre WordPress sa nemenil a netestoval na skutočnom WordPresse, takže vratný denník pre príspevky v databáze, správa podľa kategórií, reťazce presmerovaní a zisťovanie soft-404 zostávajú prácou na doplnku.

## Používateľská príručka

1. Skopírujte priečinok do `wp-content/plugins/` (alebo nainštalujte archív cez **Plugins → Add New → Upload**) a aktivujte ho.
2. **Link Guardian → Settings**: vyberte typy obsahu a ktoré automatické opravy sú povolené.
3. **Link Guardian → Dashboard → Scan now**.
4. V **Links** filtrujte podľa „Broken“; pri každom riadku: Skontrolovať znova, Automaticky opraviť, Upraviť URL, Odstrániť odkaz, Ignorovať.
5. Pred hromadnými opravami použite správu návrhov; potom môžete vracať cez **Fix log**.
6. Pred prvými hromadnými opravami zálohujte databázu.

## Kompatibilita, plánovanie a e-mailová správa (doplnok)

- **Deklarovaná kompatibilita:** WordPress 6.5+ a PHP 7.4+ (hlavičky `Requires at least`, `Requires PHP`). Hlavička `Tested up to: 7.1` je vyhlásenie správcu, **ktoré treba overiť**: doplnok bol skontrolovaný analýzou kódu a `php -l` (PHP 8.3.6), nespúšťal sa na každej kombinácii WordPress/PHP. Rýchle hľadanie bežných konštrukcií len pre PHP 8 (`match`, `?->`, enumy, `readonly`, atribúty) žiadne nenašlo, čo kompatibilitu s PHP 7.4 podporuje, ale nedokazuje. Podľa make.wordpress.org harmonogram WordPress 7.0 uvádza ako dátum vydania 20. máj 2026 a WordPress 7.1 bol vydaný už do 2. septembra 2026 (príspevok o harmonograme 7.1.1), takže `Tested up to: 7.1` označuje vydanú verziu; doplnok sa na nej napriek tomu nespúšťal (skontrolované 2. novembra 2026).
- **Plánovanie (WP-Cron):** Settings → „Schedule & notifications“: Vypnuté / Denne / Týždenne (predvolene týždenne). Jedna udalosť `tflg_cron_tick` (prvé spustenie ≈ 1 hodinu po uložení), malé dávky s nadväzujúcou udalosťou po jednej minúte, kým prechod neskončí, zámok proti prekrývajúcim sa tikom, plus denný `tflg_daily_snapshot` pre históriu zdravia. WP-Cron beží iba vtedy, keď má web návštevy: na menej navštevovaných weboch alebo s `DISABLE_WP_CRON` spúšťajte `wp-cron.php` / `wp cron event run --due-now` z plánovača servera.
- **E-mailová správa:** predvolene zapnutá; po **plánovanom** skenovaní, ak sa počet nefunkčných odkazov zvýšil, sa na nastavenú adresu alebo na e-mail správcu odošle jeden e-mail v čistom texte (`wp_mail()`) s počtom nových/celkových a odkazom na zoznam. Neodosiela sa pri manuálnych skenovaniach; od doplnku 1.34.0 vypíše aj až 10 nefunkčných URL (potom „... a ďalších N“); text správy je otestovaný samostatným skriptom PHP, ale `wp_mail()`, WP-Cron a databázový dotaz sa **nespúšťali** na skutočnom WordPresse.
- **Adresár WordPress.org:** `readme.txt` je vo formáte wordpress.org (hlavičky, FAQ s tromi vyššie uvedenými témami a externými službami, zoznam zmien) a `.wordpress-org/` obsahuje ikony a bannery. **Neodoslané ani nezverejnené**; pred odoslaním: skontrolujte, či je `Contributors: alexio` skutočné používateľské meno na wordpress.org, overte `Tested up to` a spustite nástroj Plugin Check na skutočnej inštalácii.


## Súkromie a sieť

- Jediné odchádzajúce HTTP požiadavky: (1) kontrola odkazov vo vašom vlastnom obsahu (vrátane voliteľného posunu, ktorý stiahne najviac 1 MiB stránky); (2) voliteľne `archive.org/wayback/available?url=...`, keď kliknete na „Find archived version“, len ak je nastavenie zapnuté. Odkazy archive.today / Memento / Buy Me a Coffee sú jednoduché odkazy, ktoré prehliadač otvorí po kliknutí.
- Nie sú tu žiadne samoaktualizácie, analytika, licencie ani volania „domov“.
- **User-Agent:** doplnok predvolene posiela User-Agent prehliadača Chrome (upraviteľné nastavenie), nie taký, ktorý ho identifikuje; ciele sa z hlavičky nedozvedia názov vášho webu. V Settings môžete nastaviť úprimný, v tvare `TradeFreeLinkGuardian/x.y (+site)`.
- **Monitor 404** beží na požiadavkách návštevníkov, ktorí sa dostanú na 404, a predvolene ukladá požadovanú cestu, hlavičku Referer (ak existuje) a indikátor bot/človek; IP adresy neukladá. Maže sa po 60 dňoch a v Settings sa dá vypnúť. Ak máte návštevníkov z EÚ, uveďte to vo svojich zásadách ochrany súkromia.
- Odinštalovanie (odstránenie z Plugins) odstráni tabuľky, voľby a prechodné údaje, ktoré vytvoril.

## Obmedzenia a upozornenia

- Doplnok **upravuje skutočný obsah** (`post_content`, widgety, ponuky). Robte zálohy. Odstránenie odkazu sa automaticky nevracia; pri položke klasickej ponuky odstránenie **položku natrvalo zmaže**.
- Oprava „trvalé presmerovanie“ prepíše odkaz tam, kam vedie presmerovanie cudzieho webu; ak ten web prevzal niekto iný, váš odkaz nasleduje nový cieľ. Ak toto riziko nechcete, voľbu vypnite.
- 403 často znamená blokovanie botov, nie nefunkčný odkaz.
- Verzie pred 1.33.1 mohli z obsahu príspevkov upravených opravami vymazať spätné lomky; pri dotknutých príspevkoch použite revízie WordPressu (Revisions).
- Testované len analýzou kódu a `php -l`; v rámci tohto auditu sa nespúšťalo na inštalácii WordPressu.
- Rozhranie má 8 jazykov (RO, EN, FR, IT, ES, PT, DE, HU), volených z výberu (predvolene sa riadi jazykom prehliadača, inak angličtina; voľba sa neukladá, v súlade s princípom trade-free).

## Lokálne spustenie

Nie je tu žiadne zostavenie. Na vývoj: `wp-content/plugins/trade-free-link-guardian/` + lokálna inštancia WordPressu. Pozri [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). Priečinok `.wordpress-org/` obsahuje ikony a bannery pre adresár WordPress.org.

## História / Zoznam zmien

### 2.0.1 — 2026-10-27
- Iba dokumentácia (doplnok zostáva na 1.33.1, nedotknutý): deklarovaná kompatibilita, plánovanie WP-Cron, e-mailová správa a externé služby v `README` a `readme.txt`; riadky „Stav“ a „Offline“; `CHANGELOG.md`. Predtým: v2.0.0.

### 1.36.4 — 2026-10-23
- Zisťovanie lokálneho hostiteľa: `localhostile.com` alebo `10.example.com` sa už nepovažujú za lokálne (a už neunikajú upozorneniu „http, nie https“); `localhost`, adresy IP a `*.local/.internal/.lan` zostávajú lokálne.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: dotykové plochy a minimálna veľkosť textu

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 600 000 iterácií, ochrana proti clickjackingu.

### 1.36.0 — 2026-10-22
- Webový nástroj teraz naozaj funguje offline: skutočný service worker (najprv cache, revalidácia na pozadí), manifest PWA a ikony; pri sprístupnení cez https sa dá nainštalovať. Súbor stále funguje samostatne z file://.
- Opravený štítok transparentnosti: ukážková vzorka sa už nezobrazuje ako falošný externý hostiteľ (egress je teraz prázdny); serviceWorker je deklarovaný a 8 jazykov rozhrania je uvedených.

### 1.34.0 — 2026-10-14
- Zálohovanie a označovanie údajov (fff-kit).

### web 1.33.5 — 12. októbra 2026
- Verzia a dátum poslednej aktualizácie sa zobrazujú v aplikácii (pätička); doplnok zostáva na 1.33.1, nedotknutý.

### web 1.33.4 — 11. októbra 2026
- Webová aplikácia: chybné schémy ako `htp:/bad` (s jedným lomítkom) sa teraz označujú ako chybne zapísaná URL; nové kontroly: `http:example.com` (bez lomítok, s opravou na `http://example.com`) a port mimo rozsahu 0–65535.
- Hash CSP skriptu bol prepočítaný; doplnok zostáva na 1.33.1, nedotknutý.

### web 1.33.3 — 11. októbra 2026
- Webová aplikácia: klávesové skratky (Ctrl+Enter v textovom poli analyzuje vložený text; „/“ presunie fokus na filter výsledkov) s nápovedou v rozhraní (rumunčina a angličtina); rešpektuje `prefers-reduced-motion`.
- Opravené: verzia zobrazená v hlavičke, verzia v exportoch (`version` v JSON) a verzia v README sa teraz zhodujú (1.33.3-web); doplnok zostáva na 1.33.1, nedotknutý.

### web 1.33.2 — 11. októbra 2026
- Webová aplikácia: nová oprava „Opraviť chybnú schému“ (http// → http://, http:/, http;//, htps://, http:///, dvojitá schéma); odkaz „http//bad“ sa teraz opraví na schému, hoci zostáva označený ako bez TLD.
- Hash CSP skriptu bol prepočítaný; verzia webovej aplikácie 1.33.2 (doplnok zostáva na 1.33.1, nedotknutý).

## Licencia

MIT (pozri `LICENSE`).

## Autor

Alexio — Alexandru-Ionuț Chiuță · kontakt: alexio@trom.tf · https://trom.tf/

## Zhrnutie v angličtine

Vlastnoručne hostovaný kontrolór nefunkčných odkazov pre WordPress a deterministický opravovač odkazov (jediný súbor PHP, WordPress 6.5+, PHP 7.4+). Každá odchádzajúca požiadavka smeruje na odkaz vo vašom vlastnom obsahu; jediné voliteľné volanie tretej strany je dopyt do Wayback Machine, ktorý spúšťate ručne. Bez telemetrie, bez SaaS. Verzia 1.33.1 opravuje medzeru SSRF v súbežnom kontrolóri a chybu odstraňovania spätných lomiek pri prepisovaní obsahu. Upravuje skutočný obsah príspevkov: robte zálohy.
