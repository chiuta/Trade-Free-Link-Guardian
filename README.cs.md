# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · **Čeština** · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Verze:** 2.3.3 · **Naposledy aktualizováno:** 22. listopadu 2026

**Stav:** webová aplikace — stabilní; plugin pro WordPress (1.34.0) — experimentální (nezávislý tester jej dosud nespustil na skutečném WordPressu). **Offline:** webová aplikace funguje zcela offline; plugin běží na vašem serveru a internet potřebuje jen ke kontrole externích odkazů (a pokud to zapnete, k vyhledávání ve Wayback).

Jazyky rozhraní: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Dvě varianty:** plugin pro WordPress (soubor `trade-free-link-guardian.php`) a **webová aplikace v jediném souboru** (`index.html`), která běží v prohlížeči, offline, bez WordPressu: **[Živě](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — webová aplikace](screenshot.en.png)

## Webová aplikace (`index.html`)

Vložíte nebo nahrajete HTML, Markdown, text, export WXR nebo sitemapu a získáte: extrahované a roztříděné odkazy, problémy zjištěné offline (http, sledovací parametry, www/bez www, duplicity, chybně utvořené adresy), deterministické opravy s možností vrácení, opravený dokument, export CSV (s ochranou proti vložení vzorců) a JSON a také tisknutelnou zprávu. Rumunština a angličtina; klávesové zkratky. Neodesílá žádné síťové požadavky a neobsahuje sledování, cookies ani účty. Nekontroluje, zda externí odkazy odpovídají (prohlížeč to spolehlivě neumožňuje) — k tomu použijte plugin.

![Trade-Free Link Guardian — banner](.wordpress-org/banner-1544x500.png)

Plugin pro WordPress, který najde mrtvé odkazy v příspěvcích, stránkách, menu a widgetech a deterministicky opraví vše, co opravit lze — běží na vašem serveru, bez účtu SaaS a bez telemetrie.

## Co to je

Místní kontrola odkazů. Interní odkazy se kontrolují strukturálně (databáze a souborový systém), externí požadavkem HTTP, který váš server odešle přímo na cíl odkazu. Plugin je jediný soubor PHP (`trade-free-link-guardian.php`), bez kroku sestavení a bez přibalených závislostí — filozofie „bez hranic” / trade-free.

## Funkce (ověřené v kódu)

- Skenování: příspěvky, stránky a vybrané veřejné typy obsahu, klasická i blokově založená menu, widgety, volitelně obrázky; extrakce z HTML i z atributů bloků.
- Kontrola: HEAD se záložním GET `Range: bytes=0-0`; přesměrování se sledují krok za krokem (max. 5), s rozlišením trvalých (301/308) od dočasných; souběžné kontroly (výchozí 20); jedinečná URL se při jednom skenování kontroluje pouze jednou.
- Automatické opravy (každou lze v Nastavení zapnout/vypnout): `http`→`https`, přepnutí `www.`, sledování trvalého přesměrování až k finálnímu cíli, přejmenovaný slug (`_wp_old_slug`), další deterministické vzory.
- Ruční opravy: nahrazení URL, odebrání odkazu (text/obrázek zůstane), obnovení z koše, poznámka, ignorování.
- Protokol oprav s možností vrácení (výjimka: odebrání odkazu se automaticky nevrací); „zpráva s návrhy”, která nic nemění.
- Monitor 404 a místní pravidla přesměrování 301/302/410 (přesná shoda cesty).
- Plánování přes WP-Cron (vypnuto/denně/týdně) s oznamovacím e-mailem; upozornění v editoru u odkazů, o nichž je již známo, že jsou mrtvé.
- Export CSV (s ochranou proti vložení vzorců), tisknutelná zpráva o shodě, multisite.
- Volitelné, ve výchozím stavu vypnuté: detekce „driftu” obsahu, vyhledávání ve Wayback Machine, odkazy na archive.today a Memento.
- **Simulace a vratný deník (2.0.0, webová aplikace):** „Simulovat” ukazuje dokument po dokumentu, co přesně by dávka oprav změnila, než ji použijete; poté „Zobrazit rozdíly” vypíše změnu řádek po řádku, můžete vrátit všechny opravy jednoho dokumentu nebo každý záznam a deník lze exportovat jako JSON. „Znovu analyzovat” nyní žádá o potvrzení (maže historii vrácení).
- **Rozsah:** změny se týkají webové aplikace (stažené soubory, nikoli živý web); plugin pro WordPress nebyl upravován ani testován na skutečném WordPressu, takže vratný deník u příspěvků v databázi, zpráva podle kategorií, řetězce přesměrování a detekce soft-404 zůstávají prací na pluginu.

## Uživatelská příručka

1. Zkopírujte složku do `wp-content/plugins/` (nebo nainstalujte archiv přes **Plugins → Add New → Upload**) a aktivujte ji.
2. **Link Guardian → Settings**: vyberte typy obsahu a které automatické opravy jsou povoleny.
3. **Link Guardian → Dashboard → Scan now**.
4. V **Links** filtrujte podle „Broken”; u každého řádku: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Před hromadnými opravami použijte zprávu s návrhy; poté můžete vracet z **Fix log**.
6. Před prvními hromadnými opravami zálohujte databázi.

## Kompatibilita, plánování a e-mailová zpráva (plugin)

- **Deklarovaná kompatibilita:** WordPress 6.5+ a PHP 7.4+ (hlavičky `Requires at least`, `Requires PHP`). Hlavička `Tested up to: 7.1` je prohlášení správce, **k ověření**: plugin byl zkontrolován analýzou kódu a `php -l` (PHP 8.3.6), nebyl spuštěn na každé kombinaci WordPress/PHP. Rychlé hledání běžných konstrukcí pouze pro PHP 8 (`match`, `?->`, enumy, `readonly`, atributy) žádnou nenašlo, což kompatibilitu s PHP 7.4 podporuje, ale nedokazuje. Podle make.wordpress.org uvádí plán WordPressu 7.0 jako datum vydání 20. května 2026 a WordPress 7.1 byl vydán již do 2. září 2026 (příspěvek s plánem 7.1.1), takže `Tested up to: 7.1` uvádí vydanou verzi; plugin na ní přesto spuštěn nebyl (zkontrolováno 2. listopadu 2026).
- **Plánování (WP-Cron):** Settings → „Schedule & notifications”: Off / Daily / Weekly (výchozí Weekly). Jedna událost `tflg_cron_tick` (první spuštění ≈ 1 hodinu po uložení), malé dávky s navazující událostí po jedné minutě, dokud průchod neskončí, zámek proti překrývání ticků a navíc denní `tflg_daily_snapshot` pro historii stavu. WP-Cron běží, jen když web navštěvují uživatelé: na málo navštěvovaných webech nebo s `DISABLE_WP_CRON` spouštějte `wp-cron.php` / `wp cron event run --due-now` z plánovače serveru.
- **E-mailová zpráva:** ve výchozím stavu zapnutá; po **plánovaném** skenování, pokud přibylo nefunkčních odkazů, se na nastavenou adresu nebo na e-mail správce odešle jeden e-mail s prostým textem (`wp_mail()`) s počty nových/celkových a odkazem na seznam. U ručních skenování se neodesílá; od pluginu 1.34.0 uvádí také až 10 nefunkčních URL (poté „... and N more”); text zprávy byl otestován samostatným skriptem PHP, ale `wp_mail()`, WP-Cron a databázový dotaz **nebyly** spuštěny na skutečném WordPressu.
- **Adresář WordPress.org:** `readme.txt` je ve formátu wordpress.org (hlavičky, FAQ se třemi výše uvedenými tématy a externími službami, changelog) a `.wordpress-org/` obsahuje ikony a bannery. **Nebyl odeslán ani zveřejněn**; před odesláním: ověřte, že `Contributors: alexio` je skutečné uživatelské jméno na wordpress.org, ověřte `Tested up to` a spusťte nástroj Plugin Check na skutečné instalaci.


## Soukromí a síť

- Jediné odchozí požadavky HTTP: (1) kontrola odkazů ve vašem vlastním obsahu (včetně volitelného driftu, který stáhne nejvýše 1 MiB stránky); (2) volitelně `archive.org/wayback/available?url=...`, když kliknete na „Find archived version”, jen pokud je nastavení zapnuté. Odkazy na archive.today / Memento / Buy Me a Coffee jsou obyčejné odkazy, které váš prohlížeč otevře po kliknutí.
- Neexistují žádné automatické aktualizace, analytika, licence ani volání „phone-home”.
- **User-Agent:** ve výchozím stavu plugin odesílá User-Agent prohlížeče Chrome (upravitelné nastavení), nikoli takový, který jej identifikuje; cíle se z hlavičky nedozvědí název vašeho webu. V Settings můžete nastavit poctivý ve tvaru `TradeFreeLinkGuardian/x.y (+site)`.
- **Monitor 404** běží na požadavcích návštěvníků, kteří narazí na 404, a ve výchozím stavu ukládá požadovanou cestu, hlavičku Referer (je-li přítomna) a ukazatel bot/člověk; neukládá IP adresy. Maže se po 60 dnech a lze jej v Settings vypnout. Máte-li návštěvníky z EU, uveďte to ve svých zásadách ochrany osobních údajů.
- Odinstalace (smazání z Plugins) odstraní tabulky, volby a transienty, které plugin vytvořil.

## Omezení a upozornění

- Plugin **mění skutečný obsah** (`post_content`, widgety, menu). Zálohujte. Odebrání odkazu se automaticky nevrací; u položky klasického menu odebrání **položku trvale smaže**.
- Oprava „trvalé přesměrování” přepíše odkaz tam, kam vede přesměrování cizího webu; pokud web převzal někdo jiný, váš odkaz sleduje nový cíl. Pokud toto riziko nechcete, volbu vypněte.
- Kód 403 často znamená blokování botů, nikoli mrtvý odkaz.
- Verze před 1.33.1 mohly z obsahu příspěvků upravených opravami smazat zpětná lomítka; u postižených příspěvků použijte Revize WordPressu (Revisions).
- Testováno jen analýzou kódu a `php -l`; v rámci tohoto auditu nebylo spuštěno na instalaci WordPressu.
- Rozhraní má 8 jazyků (RO, EN, FR, IT, ES, PT, DE, HU), volených ze selektoru (výchozí se řídí jazykem prohlížeče, jinak angličtina; volba se neukládá, v souladu se zásadou trade-free).

## Lokální spuštění

Žádné sestavení neexistuje. Pro vývoj: `wp-content/plugins/trade-free-link-guardian/` + lokální instance WordPressu. Viz [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). Složka `.wordpress-org/` obsahuje ikony a bannery pro adresář WordPress.org.

## Historie / Changelog

### 2.0.1 — 2026-10-27
- Pouze dokumentace (plugin zůstává na 1.33.1, nedotčen): deklarovaná kompatibilita, plánování WP-Cron, e-mailová zpráva a externí služby v `README` a `readme.txt`; řádky „Stav” a „Offline”; `CHANGELOG.md`. Dříve: v2.0.0.

### 1.36.4 — 2026-10-23
- Detekce místního hostitele: `localhostile.com` nebo `10.example.com` se již nepovažují za místní (a již neunikají varování „http, ne https”); `localhost`, IP adresy a `*.local/.internal/.lan` zůstávají místní.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: dotykové cíle a minimální velikost textu

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 s 600 000 iteracemi, ochrana proti clickjackingu.

### 1.36.0 — 2026-10-22
- Webový nástroj nyní opravdu funguje offline: skutečný service worker (cache-first s revalidací na pozadí), manifest PWA a ikony; lze jej nainstalovat, je-li poskytován přes https. Soubor stále funguje samostatně z file://.
- Opraven štítek transparentnosti: ukázková data se již nezobrazují jako falešný externí hostitel (egress je nyní prázdný); serviceWorker je deklarován a je uvedeno 8 jazyků rozhraní.

### 1.34.0 — 2026-10-14
- Záloha a označování dat (fff-kit).

### web 1.33.5 — 12. října 2026
- Verze a datum poslední aktualizace se zobrazují v aplikaci (zápatí); plugin zůstává na 1.33.1, nedotčen.

### web 1.33.4 — 11. října 2026
- Webová aplikace: chybná schémata jako `htp:/bad` (s jedním lomítkem) se nyní označují jako chybně utvořená URL; nové kontroly: `http:example.com` (bez lomítek, s opravou na `http://example.com`) a port mimo rozsah 0–65535.
- Hash CSP skriptu byl přepočítán; plugin zůstává na 1.33.1, nedotčen.

### web 1.33.3 — 11. října 2026
- Webová aplikace: klávesové zkratky (Ctrl+Enter v textovém poli analyzuje vložený text; „/” přesune fokus na filtr výsledků) s nápovědou v rozhraní (rumunština a angličtina); respektuje `prefers-reduced-motion`.
- Opraveno: verze zobrazená v záhlaví, verze v exportech (`version` v JSON) a verze v README se nyní shodují (1.33.3-web); plugin zůstává na 1.33.1, nedotčen.

### web 1.33.2 — 11. října 2026
- Webová aplikace: nová oprava „Opravit chybně utvořené schéma” (http// → http://, http:/, http;//, htps://, http:///, dvojité schéma); odkaz „http//bad” se nyní opraví na schéma, ačkoli zůstává označen jako bez TLD.
- Hash CSP skriptu byl přepočítán; verze webové aplikace 1.33.2 (plugin zůstává na 1.33.1, nedotčen).

## Licence

MIT (viz `LICENSE`).

## Autor

Alexio — Alexandru-Ionuț Chiuță · kontakt: alexio@trom.tf · https://trom.tf/

## Shrnutí

Samostatně hostovaná kontrola nefunkčních odkazů pro WordPress a deterministický opravář odkazů (jediný soubor PHP, WordPress 6.5+, PHP 7.4+). Každý odchozí požadavek míří na odkaz ve vašem vlastním obsahu; jediné volitelné volání třetí strany je vyhledávání ve Wayback Machine, které spouštíte ručně. Žádná telemetrie, žádné SaaS. Verze 1.33.1 opravuje mezeru SSRF v souběžné kontrole a chybu mazání zpětných lomítek při přepisu obsahu. Upravuje skutečný obsah příspěvků: zálohujte.
