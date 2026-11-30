# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · **Romani čhib** · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Versia:** 2.3.3 · **Palutni nevi-kerdi:** 22 novembre 2026

**Stari:** web aplikacia — stabili; plugin WordPress (1.34.0) — eksperimentali (ni ankă phirdo pe jekh čačuno WordPress katar jekh nezavisno testeri). **Offline:** i web aplikacia si cali offline; o plugin phirel pe ćiro server thaj kamel internet numai te dikhel e avrutne linkuri (thaj, te del les ćhande, te rodel ando Wayback).

Čhiba e interfaćakiri: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Duj variantură:** o plugin WordPress (o file `trade-free-link-guardian.php`) thaj jekh **web aplikacia ande jekh file** (`index.html`) save phirel ando browser, offline, bi WordPress: **[Anda đivipen](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — i web aplikacia](screenshot.en.png)

## I web aplikacia (`index.html`)

Čhives vaj čhuces opre HTML, Markdown, text, jekh export WXR vaj jekh sitemap thaj lines: e linkuri kaj sas ankalde thaj klasifikime, e problemi kaj sas arakhle offline (http, parametri trackingosko, www/bi www, dublurea, adresi nasul kerde), e fiksuri deterministike save ašaren te len pale, o dokumento fiksime, export CSV (le protekcia kontra formula-injection) thaj JSON, thaj jekh raporto te printil. Romani thaj Anglikani čhiba; skurtături katar i tastatura. Na kerel ni jekh rekesta pe rjeti thaj nane les tracking, cookies vaj kontura. Na dikhel te phenen e avrutne linkuri (o browser na ćhivel les patyivale te kerel kado) — vaś kodo, ker use le plugin.

![Trade-Free Link Guardian — banner](.wordpress-org/banner-1544x500.png)

Jekh plugin WordPress save arakhel e mulé linkuri ande postură, ande pagini, ande menuri thaj ande widgeturi thaj fiksil deterministik sa so šaj te fiksilol — phirel pe ćiro server, bi kontosko SaaS thaj bi telemetria.

## So si

Jekh lokalo kontrolor e linkurenge. E andrutne linkuri si kontrolime strukturalo (baza de date thaj sistemo e file-ongo), e avrutne prekal jekh HTTP rekesta bičhaldi direkt katar ćiro server ko than kaj džal o link. O plugin si jekh PHP file (`trade-free-link-guardian.php`), bi pas build thaj bi dependenci andre — i filozofia „bi granici” / trade-free.

## Funkcii (kontrolime ando kod)

- Skanin: postură, pagini thaj tipuri publike e kontenutosko save si alome, menuri klasike thaj pe blokuri, widgeturi, opcional imaginea; extragerea thaj katar HTML thaj katar e atributură e blokurenge.
- Kontrolin: HEAD le fallback pe GET `Range: bytes=0-0`; e redirectură si ladine pas pas (maks. 5), te irinen o permanento (301/308) katar o temporar; kontrolură paralele (implicit 20); jekh URL unikalo si kontrolime numai jekh drom ande jekh skanin.
- Fiksuri automatike (sako šaj te ankalel/te thovel ande Setări): `http`→`https`, prekeribe e `www.`, redirect permanento ladino dži ko ćhido than, slug anavlo nevo (`_wp_old_slug`), avre modelură deterministike.
- Fiksuri manuale: ćhibaribe e URL-osko, ankalibe e linkosko (o text/i imagine ačhol), pale anibe katar i coș, notă, ignorin.
- Jurnalo e fiksurengo le pale-anibe (eksceptia: o ankalibe e linkosko na ašarel pes korkoro pale); jekh „raporto e propunerengo” save ni ćhivel ni jekh ćhimbaribe.
- Monitoro 404 thaj lokale regulă redirectosko 301/302/410 (potrivire exakta e drumoski).
- Programarea WP-Cron (oprit/sako đes/sako kurko) le jekh e-mail sikavnasko; jekh avertizari ando editori vaś e linkuri save si džanle sar mulé.
- Export CSV (le protekcia kontra formula-injection), raporto de konformitate te printil, multisite.
- Opcional, implicit oprit: arakhibe e „drift”-oskoro e kontenutosko, rodibe ando Wayback Machine, linkuri ka archive.today thaj Memento.
- **Simulacia thaj jurnalo reversibili (2.0.0, web aplikacia):** „Simuli” sikavel, dokumento pe dokumento, sosko ćhimbarela jekh lot fiksură angleder te len les; palal „Sikav diferenci” anel e ćhimbaribe rig pe rig, šaj ašares pale sa e fiksură jekhe dokumentosko vaj sako ćhuthardo, thaj o jurnalo si exportime ando JSON. „Analiza pale” akana puchel te confirmin (ašarel e istoria e pale-anibengiri).
- **Sfera:** e ćhimbaribe dikhen i web aplikacia (file ladine, na jekh sajt đivdo); o plugin WordPress na sas ćhimbardo ni testuime pe jekh čačuno WordPress, ađahar jekh jurnalo reversibili pe e postură andi baza de date, o raporto pe kategorii, e redirectură ande lanț thaj arakhibe soft-404 ačhon buti vaś o plugin.

## Ghid e xasnaripeskoro

1. Kopiin o dosar ando `wp-content/plugins/` (vaj instalin i arhiva katar **Plugins → Add New → Upload**) thaj aktivin les.
2. **Link Guardian → Settings**: alo e tipuri e kontenutosko thaj save automatike fiksură si lasime.
3. **Link Guardian → Dashboard → Scan now**.
4. Ando **Links**, filtrin pe „Broken”; pe sako rând: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Angleder katar e fiksură ando mass, xasnavin o raporto e propunerengo; palal šaj ašares pale katar **Fix log**.
6. Ker backup e bazako de date angleder katar e angluno fiksură ando mass.

## Kompatibilitate, programarea thaj raporto prekal e-mail (plugin)

- **Kompatibilitate declarime:** WordPress 6.5+ thaj PHP 7.4+ (e headerură `Requires at least`, `Requires PHP`). O header `Tested up to: 7.1` si jekh deklaracia e mentenerosko, **save trebuj te verificilol**: o plugin sas kontrolime prekal analiza e kodosko thaj `php -l` (PHP 8.3.6), na sas ladino pe sa e kombinacie WordPress/PHP. Jekh rodibe lokho vaś konstrukcie komune numai PHP 8 (`match`, `?->`, enums, `readonly`, atributură) na arakhlas ni jekh, so sprijinil, ama na dokazil e kompatibilitate le PHP 7.4. Palal make.wordpress.org o program e WordPress 7.0 ćhivel 20 maj 2026 sar data e ankalibaskiri, thaj WordPress 7.1 sas ankalde dži ko 2 septembre 2026 (o post e programosko 7.1.1), ađahar `Tested up to: 7.1` anel jekh versia ankalde; o plugin ni akana na sas ladino pe late (kontrolime 2 novembre 2026).
- **Programarea (WP-Cron):** Settings → „Schedule & notifications”: Off / Daily / Weekly (implicit Weekly). Jekh evento `tflg_cron_tick` (o angluno lađaribe ≈ 1 ora palal i salvare), kotora cikne le jekh evento de continuare pal jekh minuta dži kana kerel o pas, jekh lokhi kontra e tikuri kaj ćhinavnas pes, thaj jekh `tflg_daily_snapshot` sako đes vaś i istoria e sastipeskiri. WP-Cron phirel numai kana o sajt lel dikhimata: pe sajtură cikne vaj le `DISABLE_WP_CRON`, lađav `wp-cron.php` / `wp cron event run --due-now` katar o programatori e serveroskoro.
- **Raporto prekal e-mail:** implicit aktivo; palal jekh skanin **programime**, te vazdile e mulé linkuri, jekh e-mail text simplo (`wp_mail()`) le nevi/total numere thaj jekh link ka lista si bičhaldo ka adresa konfigurime vaj ka e-mailo e administratorosko. Na si bičhaldo vaś e skaninură manuale; dži katar o plugin 1.34.0 anel vi dži ko 10 katar e mulé URL-uri (pal kodo „... thaj N maj”); o text e mesajosko si testuime le jekh skript PHP korkoro, ama `wp_mail()`, WP-Cron thaj i interogarea e bazako de date **na** sas ladine pe jekh čačuno WordPress.
- **Direktoro WordPress.org:** `readme.txt` si ando formato wordpress.org (headerură, FAQ le trin teme opral thaj e avrutne servicii, changelog) thaj `.wordpress-org/` ćhivel e ikoni thaj e banerură. **Na si trimis ni publikime**; angleder te bičhalel: kontrolin kaj `Contributors: alexio` si jekh čačuno anav de xasnaripen pe wordpress.org, verifikin `Tested up to` thaj ladin o instrumento Plugin Check pe jekh čačuni instalare.


## Privatnost thaj rjeti

- E jekh-vaste HTTP rekestură kaj džan avri: (1) kontrolibe e linkurengo ande ćiro kontenuto (maj but o opcionali drift, save ladel maksimum 1 MiB e paginako); (2) opcional, `archive.org/wayback/available?url=...` kana klikis pe „Find archived version”, numai te si o setari aktivo. E linkuri archive.today / Memento / Buy Me a Coffee si linkuri simple phravde katar ćiro browser pe klik.
- Nane auto-update-uri, analytics, licenci vaj apeluri „phone-home”.
- **User-Agent:** implicit o plugin bičhalel jekh User-Agent e browserosko Chrome (setari ćhimbavno), na jekh save identifikil les; e destinacii na džanen o nav ćire sajtosko katar o header. Šaj ćhives jekh sinćero, ando forma `TradeFreeLinkGuardian/x.y (+site)`, ande Settings.
- O **monitoro 404** phirel pe e rekestură e dikhnengere save avén pe jekh 404 thaj, implicit, ćhivel o drum rodlo, o header Referer (te si) thaj jekh semno bot/manuš; na ćhivel e adresi IP. Si ašarde palal 60 đesa thaj šaj si opreime ande Settings. Te si tut dikhnen katar i EU, phen kodo ande ćiri politika de privatnost.
- I dezinstalarea (ašaribe katar Plugins) ankalel e tabeluri, e opcii thaj e transient-urile save kerdas.

## Limite thaj avertizări

- O plugin **ćhimbarel čačuno kontenuto** (`post_content`, widgeturi, menuri). Ker backup-urile. O ankalibe e linkosko na ašarel pes korkoro pale; vaś jekh element katar jekh menu klasiko, o ankalibe **ašarel o element pe sa i vrjama**.
- O fiks „redirect permanento” ćhinavel o link kaj džal o redirect e avrutne sajtosko; te kodo sajt sas lino katar varekon aver, ćiro link džal pal o nevo destino. Ankal i opcia te na kames kado risko.
- Jekh 403 but drom sikavel blokare e botengiri, na jekh mulo link.
- E versie angleder katar 1.33.1 šaj ašaren e backslash-urile katar o kontenuto e posturengo ćhimbarde prekal e fiksură; vaś e postură kerde nasul, xasnavin e Revizii WordPress.
- Testuime numai prekal analiza e kodosko thaj `php -l`; na sas ladino pe jekh instalare WordPress ando kadi audit.
- I interfaća si 8 čhibenca (RO, EN, FR, IT, ES, PT, DE, HU), alone katar jekh selektori (implicit džal pal i čhib e browserosko, aver anglikani; i alosarda na si ćhivdi, pal o principio trade-free).

## Phirel lokalo

Nane build. Vaś developmento: `wp-content/plugins/trade-free-link-guardian/` + jekh lokalo WordPress. Dikh [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). O dosar `.wordpress-org/` ćhivel e ikoni thaj e banerură vaś o direktoro WordPress.org.

## Istoria / Changelog

### 2.0.1 — 2026-10-27
- Numai dokumentacia (o plugin ačhol ko 1.33.1, bi ćhimbaribe): kompatibilitate declarime, programarea WP-Cron, raporto prekal e-mail thaj e avrutne servicii ando `README` thaj `readme.txt`; e rânduri „Stari” thaj „Offline”; `CHANGELOG.md`. Maj angleder: v2.0.0.

### 1.36.4 — 2026-10-23
- Arakhibe e lokalo host-oskoro: `localhostile.com` vaj `10.example.com` na si maj lokale (thaj na maj iken avri katar i avertizari „http, na https”); `localhost`, e adresi IP thaj `*.local/.internal/.lan` ačhon lokale.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: zoni de atingere thaj minimo mărime e textosko

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 600.000 iteraciji, protekcia kontra clickjacking.

### 1.36.0 — 2026-10-22
- O instrumento web akana phirel čačes offline: čačuno service worker (cache-first le revalidare ando fundal), manifesto PWA thaj ikoni; šaj instalil kana si servito prekal https. O file ačhol te phirel korkoro vi katar file://.
- Eticheta e transparencako ćhimbardi: o exemplo demo na si maj sikavdo sar jekh fals avrutno host (egress akana si čučo); serviceWorker si declarime thaj e 8 čhiba e interfaćakere si lime ande lista.

### 1.34.0 — 2026-10-14
- Backup thaj etichetarea e datengiri (fff-kit).

### web 1.33.5 — 12 octombre 2026
- I versia thaj i data e palutne nevi-kerdi si sikade ande aplikacia (ando footer); o plugin ačhol ko 1.33.1, bi ćhimbaribe.

### web 1.33.4 — 11 octombre 2026
- Web aplikacia: e schemi nasul sar `htp:/bad` (le jekh slash) si akana markime sar URL nasul kerdo; nevi kontrolură: `http:example.com` (bi slash-uri, le reparare ka `http://example.com`) thaj jekh port avri katar 0–65535.
- O hash CSP e skriptosko sas calculime pale; o plugin ačhol ko 1.33.1, bi ćhimbaribe.

### web 1.33.3 — 11 octombre 2026
- Web aplikacia: skurtături katar i tastatura (Ctrl+Enter ando text analizil o text čhutho; „/” ćhivel o focus pe filtro e rezultatengo), le jekh sikavipen ande interfaća (romanes thaj anglikanes); respektil `prefers-reduced-motion`.
- Fiksime: i versia sikadi ando header, kodo ando exporturi (`version` ando JSON) thaj kodo ando README akana si jekh (1.33.3-web); o plugin ačhol ko 1.33.1, bi ćhimbaribe.

### web 1.33.2 — 11 octombre 2026
- Web aplikacia: nevo fiks „Repar i schema nasul kerdi” (http// → http://, http:/, http;//, htps://, http:///, dupla schema); o link „http//bad” si akana reparime ka schema, ma ačhol markime sar bi TLD.
- O hash CSP e skriptosko sas calculime pale; i versia e web aplikaciaki 1.33.2 (o plugin ačhol ko 1.33.1, bi ćhimbaribe).

## Licenca

MIT (dikh `LICENSE`).

## Autori

Alexio — Alexandru-Ionuț Chiuță · kontakto: alexio@trom.tf · https://trom.tf/

## Rezumato ando Anglikani

Jekh WordPress kontrolori e mule linkurengo thaj deterministiko fiksitori e linkurengo, ćhutho pe ćiro server (jekh PHP file, WordPress 6.5+, PHP 7.4+). Sako rekesta kaj džal avri džal ka jekh link ando ćiro kontenuto; o korkoro opcionalo apelo ka jekh trito si jekh rodibe ando Wayback Machine save lansis les ćire vastenca. Bi telemetria, bi SaaS. I versia 1.33.1 fiksil jekh gaura SSRF ando kontrolori paralelo thaj jekh bug kaj ankalelas e backslash-urile kana ćhinavelas o kontenuto. Ćhimbarel čačuno kontenuto e posturengo: ker backup-urile.
