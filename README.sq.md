# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · **Shqip** · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Versioni:** 2.3.3 · **Përditësuar së fundi:** 2026-11-22

**Statusi:** aplikacion ueb — i qëndrueshëm; shtojcë WordPress (1.34.0) — eksperimentale (ende e pashkuar në një WordPress të vërtetë nga një testues i pavarur). **Jashtë linje:** aplikacioni ueb funksionon plotësisht jashtë linje; shtojca funksionon në serverin tuaj dhe ka nevojë për internet vetëm për të kontrolluar lidhjet e jashtme (dhe, nëse e aktivizoni, kërkimin në Wayback).

Gjuhët e ndërfaqes: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Dy variante:** shtojca WordPress (skedari `trade-free-link-guardian.php`) dhe një **aplikacion ueb me një skedar të vetëm** (`index.html`) që funksionon në shfletues, jashtë linje, pa WordPress: **[Drejtpërdrejt](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — aplikacioni ueb](screenshot.en.png)

## Aplikacioni ueb (`index.html`)

Ngjitni ose ngarkoni HTML, Markdown, tekst, një eksport WXR ose një hartë faqeje dhe merrni: lidhjet e nxjerra dhe të klasifikuara, problemet e zbuluara jashtë linje (http, parametra gjurmimi, www/pa www, dublikime, adresa të shtrembëruara), rregullime përcaktuese me mundësi zhbërjeje, dokumentin e korrigjuar, eksport CSV (me mbrojtje nga injektimi i formulave) dhe JSON, si dhe një raport të printueshëm. Rumanisht dhe anglisht; shkurtore tastiere. Nuk bën asnjë kërkesë rrjeti dhe nuk ka gjurmim, cookie apo llogari. Nuk kontrollon nëse lidhjet e jashtme përgjigjen (shfletuesi nuk e lejon këtë në mënyrë të besueshme) — për këtë përdorni shtojcën.

![Trade-Free Link Guardian — banderolë](.wordpress-org/banner-1544x500.png)

Një shtojcë WordPress që gjen lidhjet e vdekura në artikuj, faqe, menu dhe widget-e dhe riparon në mënyrë përcaktuese çdo gjë që mund të riparohet — funksionon në serverin tuaj, pa llogari SaaS dhe pa telemetri.

## Çfarë është

Një kontrollues lokal lidhjesh. Lidhjet e brendshme kontrollohen strukturalisht (baza e të dhënave dhe sistemi i skedarëve), ato të jashtmet përmes një kërkese HTTP që serveri juaj e dërgon drejtpërdrejt te destinacioni i lidhjes. Shtojca është një skedar i vetëm PHP (`trade-free-link-guardian.php`), pa hap ndërtimi dhe pa varësi të përfshira — filozofia "pa kufij" / trade-free.

## Veçoritë (të verifikuara në kod)

- Skanimi: artikuj, faqe dhe lloje të zgjedhura përmbajtjeje publike, menu klasike dhe me blloqe, widget-e, opsionalisht imazhe; nxjerrje si nga HTML ashtu edhe nga atributet e blloqeve.
- Kontrolli: HEAD me rezervë GET `Range: bytes=0-0`; ridrejtimet ndiqen hap pas hapi (maks. 5), duke dalluar ato të përhershmet (301/308) nga ato të përkohshmet; kontrolle të njëkohshme (parazgjedhja 20); një URL unike kontrollohet vetëm një herë për skanim.
- Rregullime automatike (secili mund të aktivizohet/çaktivizohet te Cilësimet): `http`→`https`, ndërrim i `www.`, ridrejtim i përhershëm i ndjekur deri te destinacioni përfundimtar, slug i riemërtuar (`_wp_old_slug`), modele të tjera përcaktuese.
- Rregullime manuale: zëvendësim i URL-së, heqje e lidhjes (teksti/imazhi ruhet), rikthim nga koshi, shënim, shpërfillje.
- Regjistër rregullimesh me zhbërje (përjashtim: heqja e lidhjes nuk zhbëhet automatikisht); një "raport propozimesh" që nuk ndryshon asgjë.
- Monitor 404 dhe rregulla lokale ridrejtimi 301/302/410 (përputhje e saktë e shtegut).
- Planifikim me WP-Cron (joaktiv/ditor/javor) me e-mail njoftimi; një paralajmërim në redaktor për lidhjet që dihet tashmë se janë të vdekura.
- Eksport CSV (me mbrojtje nga injektimi i formulave), raport pajtueshmërie i printueshëm, multisite.
- Opsionale, të çaktivizuara si parazgjedhje: zbulim i "drift"-it të përmbajtjes, kërkim në Wayback Machine, lidhje te archive.today dhe Memento.
- **Simulim dhe ditar i kthyeshëm (2.0.0, aplikacioni ueb):** "Simulo" tregon, dokument pas dokumenti, saktësisht çfarë do të ndryshonte një grup rregullimesh përpara se t'i aplikoni; më pas "Shfaq ndryshimet" liston ndryshimin rresht pas rreshti, mund të zhbëni të gjitha rregullimet e një dokumenti ose çdo hyrje veç e veç, dhe ditari eksportohet si JSON. "Rianalizo" tani kërkon konfirmim (fshin historikun e zhbërjes).
- **Fusha:** ndryshimet i përkasin aplikacionit ueb (skedarë të shkarkuar, jo një sajt në punë); shtojca WordPress nuk u modifikua dhe nuk u testua në një WordPress të vërtetë, kështu që një ditar i kthyeshëm mbi postimet e bazës së të dhënave, raporti sipas kategorisë, zinxhirët e ridrejtimeve dhe zbulimi i soft-404 mbeten punë e shtojcës.

## Udhëzues përdorimi

1. Kopjoni dosjen te `wp-content/plugins/` (ose instaloni arkivin nga **Plugins → Add New → Upload**) dhe aktivizojeni.
2. **Link Guardian → Settings**: zgjidhni llojet e përmbajtjes dhe cilat rregullime automatike lejohen.
3. **Link Guardian → Dashboard → Scan now**.
4. Te **Links**, filtroni sipas "Broken"; në çdo rresht: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Para rregullimeve masive, përdorni raportin e propozimeve; më pas mund të zhbëni nga **Fix log**.
6. Bëni kopje rezervë të bazës së të dhënave para rregullimeve të para masive.

## Përputhshmëria, planifikimi dhe raporti me e-mail (shtojca)

- **Përputhshmëria e deklaruar:** WordPress 6.5+ dhe PHP 7.4+ (kokat `Requires at least`, `Requires PHP`). Koka `Tested up to: 7.1` është një deklaratë e mirëmbajtësit, **për t'u verifikuar**: shtojca u kontrollua me analizë kodi dhe `php -l` (PHP 8.3.6), nuk u ekzekutua në çdo kombinim WordPress/PHP. Një kërkim i shpejtë për konstruksione të zakonshme vetëm të PHP 8 (`match`, `?->`, enum, `readonly`, atribute) nuk gjeti asnjë, gjë që e mbështet, por nuk e provon përputhshmërinë me PHP 7.4. Sipas make.wordpress.org, kalendari i WordPress 7.0 jep 20 majin 2026 si datë publikimi, dhe WordPress 7.1 ishte publikuar tashmë deri më 2 shtator 2026 (postimi i kalendarit 7.1.1), pra `Tested up to: 7.1` emërton një version të publikuar; shtojca prapë nuk u ekzekutua mbi të (kontrolluar më 2 nëntor 2026).
- **Planifikimi (WP-Cron):** Settings → "Schedule & notifications": Off / Daily / Weekly (parazgjedhja Weekly). Një ngjarje `tflg_cron_tick` (ekzekutimi i parë ≈ 1 orë pas ruajtjes), pjesë të vogla me një ngjarje vijuese një-minutëshe deri sa të mbarojë kalimi, një bllokim kundër tik-eve të mbivendosura, plus një `tflg_daily_snapshot` ditor për historikun e shëndetit. WP-Cron ekzekutohet vetëm kur sajti ka vizita: në sajte të qeta ose me `DISABLE_WP_CRON`, nisni `wp-cron.php` / `wp cron event run --due-now` nga planifikuesi i serverit.
- **Raporti me e-mail:** i aktivizuar si parazgjedhje; pas një skanimi **të planifikuar**, nëse lidhjet e prishura janë shtuar, dërgohet një e-mail me tekst të thjeshtë (`wp_mail()`) me numrat e rinj/totalë dhe një lidhje te lista, te adresa e konfiguruar ose te e-maili i administratorit. Nuk dërgohet për skanimet manuale; që nga shtojca 1.34.0 liston edhe deri në 10 nga URL-të e prishura (pastaj "... dhe edhe N"); teksti i mesazhit është testuar me një skript PHP të pavarur, por `wp_mail()`, WP-Cron dhe pyetja në bazën e të dhënave **nuk** janë ekzekutuar në një WordPress të vërtetë.
- **Drejtoria e WordPress.org:** `readme.txt` është në formatin e wordpress.org (koka, FAQ me tri temat e mësipërme dhe shërbimet e jashtme, ditar ndryshimesh) dhe `.wordpress-org/` përmban ikona dhe banderola. **Nuk është dorëzuar as publikuar**; para dorëzimit: kontrolloni që `Contributors: alexio` është një emër përdoruesi real në wordpress.org, verifikoni `Tested up to` dhe ekzekutoni mjetin Plugin Check në një instalim të vërtetë.


## Privatësia dhe rrjeti

- Të vetmet kërkesa HTTP dalëse: (1) kontrolli i lidhjeve në përmbajtjen tuaj (përfshirë "drift"-in opsional, që shkarkon më së shumti 1 MiB të faqes); (2) opsionalisht, `archive.org/wayback/available?url=...` kur klikoni "Find archived version", vetëm nëse cilësimi është i aktivizuar. Lidhjet te archive.today / Memento / Buy Me a Coffee janë lidhje të thjeshta që shfletuesi juaj i hap me klikim.
- Nuk ka vetëpërditësime, analitikë, licenca apo thirrje "phone-home".
- **User-Agent:** si parazgjedhje shtojca dërgon një User-Agent të shfletuesit Chrome (cilësim i ndryshueshëm), jo një që e identifikon; destinacionet nuk mësojnë emrin e sajtit tuaj nga koka. Mund të vendosni një të ndershëm, të formës `TradeFreeLinkGuardian/x.y (+site)`, te Cilësimet.
- **Monitori 404** funksionon mbi kërkesat e vizitorëve që arrijnë në një 404 dhe, si parazgjedhje, ruan shtegun e kërkuar, kokën Referer (nëse ekziston) dhe një tregues bot/njeri; nuk ruan adresa IP. Fshihet pas 60 ditësh dhe mund të çaktivizohet te Cilësimet. Nëse keni vizitorë në BE, përmendeni në politikën tuaj të privatësisë.
- Çinstalimi (fshirja nga Plugins) heq tabelat, opsionet dhe transientët që ka krijuar.

## Kufizime dhe paralajmërime

- Shtojca **modifikon përmbajtje të vërtetë** (`post_content`, widget-e, menu). Bëni kopje rezervë. Heqja e lidhjes nuk zhbëhet automatikisht; për një element menuje klasike, heqja **e fshin elementin përgjithmonë**.
- Rregullimi "ridrejtim i përhershëm" e rishkruan lidhjen drejt kudo ku të çojë ridrejtimi i një sajti të tretë; nëse ai sajt është marrë nga dikush tjetër, lidhja juaj ndjek destinacionin e ri. Çaktivizoni opsionin nëse nuk e doni këtë rrezik.
- Një 403 shpesh do të thotë bllokim botesh, jo lidhje e vdekur.
- Versionet para 1.33.1 mund të fshinin vijat e pjerrëta të kundërta nga përmbajtja e postimeve të modifikuara përmes rregullimeve; për postimet e prekura përdorni Revizionet e WordPress.
- Testuar vetëm përmes analizës së kodit dhe `php -l`; nuk u ekzekutua në një instalim WordPress në kuadër të këtij auditimi.
- Ndërfaqja ka 8 gjuhë (RO, EN, FR, IT, ES, PT, DE, HU), të zgjedhura nga një përzgjedhës (parazgjedhja ndjek gjuhën e shfletuesit, përndryshe anglisht; zgjedhja nuk ruhet, në përputhje me parimin trade-free).

## Ekzekutimi lokal

Nuk ka ndërtim. Për zhvillim: `wp-content/plugins/trade-free-link-guardian/` + një instancë lokale WordPress. Shihni [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). Dosja `.wordpress-org/` përmban ikonat dhe banderolat për drejtorinë e WordPress.org.

## Historiku / Ditari i ndryshimeve

### 2.0.1 — 2026-10-27
- Vetëm dokumentacion (shtojca mbetet në 1.33.1, e paprekur): përputhshmëria e deklaruar, planifikimi WP-Cron, raporti me e-mail dhe shërbimet e jashtme në `README` dhe `readme.txt`; rreshtat "Status" dhe "Offline"; `CHANGELOG.md`. Më parë: v2.0.0.

### 1.36.4 — 2026-10-23
- Zbulimi i hostit lokal: `localhostile.com` ose `10.example.com` nuk trajtohen më si lokalë (dhe nuk i shpëtojnë më paralajmërimit "http, jo https"); `localhost`, adresat IP dhe `*.local/.internal/.lan` mbeten lokalë.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: zona prekjeje dhe madhësia minimale e tekstit

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 me 600,000 iteracione, mbrojtje kundër clickjacking.

### 1.36.0 — 2026-10-22
- Mjeti ueb tani funksionon vërtet jashtë linje: service worker i vërtetë (cache-first me rivlerësim në sfond), manifest PWA dhe ikona; mund të instalohet kur shërbehet përmes https. Skedari funksionon ende më vete nga file://.
- Etiketa e transparencës u rregullua: shembulli demo nuk shfaqet më si host i jashtëm i rremë (egress tani është bosh); serviceWorker është deklaruar dhe 8 gjuhët e ndërfaqes janë listuar.

### 1.34.0 — 2026-10-14
- Kopje rezervë dhe etiketim i të dhënave (fff-kit).

### web 1.33.5 — 12 tetor 2026
- Versioni dhe data e përditësimit të fundit shfaqen në aplikacion (fundfaqe); shtojca mbetet në 1.33.1, e paprekur.

### web 1.33.4 — 11 tetor 2026
- Aplikacioni ueb: skemat e gabuara si `htp:/bad` (me një vijë të pjerrët të vetme) tani shënohen si URL e shtrembëruar; kontrolle të reja: `http:example.com` (pa vija të pjerrëta, me riparim në `http://example.com`) dhe një portë jashtë intervalit 0–65535.
- Hash-i CSP i skriptit u rillogarit; shtojca mbetet në 1.33.1, e paprekur.

### web 1.33.3 — 11 tetor 2026
- Aplikacioni ueb: shkurtore tastiere (Ctrl+Enter në kutinë e tekstit analizon tekstin e ngjitur; "/" e kalon fokusin te filtri i rezultateve), me një sugjerim në ndërfaqe (rumanisht dhe anglisht); respekton `prefers-reduced-motion`.
- Rregulluar: versioni i shfaqur në kokë, ai në eksporte (`version` në JSON) dhe ai në README tani përputhen (1.33.3-web); shtojca mbetet në 1.33.1, e paprekur.

### web 1.33.2 — 11 tetor 2026
- Aplikacioni ueb: rregullim i ri "Ripato skemën e shtrembëruar" (http// → http://, http:/, http;//, htps://, http:///, skemë e dyfishtë); lidhja "http//bad" tani riparohet në skemë, megjithëse mbetet e shënuar si pa TLD.
- Hash-i CSP i skriptit u rillogarit; versioni i aplikacionit ueb 1.33.2 (shtojca mbetet në 1.33.1, e paprekur).

## Licenca

MIT (shihni `LICENSE`).

## Autori

Alexio — Alexandru-Ionuț Chiuță · kontakt: alexio@trom.tf · https://trom.tf/

## Përmbledhje në anglisht

Një kontrollues lidhjesh të prishura për WordPress i vetëstrehuar dhe rregullues përcaktues lidhjesh (një skedar i vetëm PHP, WordPress 6.5+, PHP 7.4+). Çdo kërkesë dalëse shkon te një lidhje në përmbajtjen tuaj; e vetmja thirrje opsionale e palës së tretë është një kërkim në Wayback Machine që e nisni vetë. Pa telemetri, pa SaaS. Versioni 1.33.1 rregullon një boshllëk SSRF në kontrolluesin e njëkohshëm dhe një gabim të heqjes së vijave të pjerrëta të kundërta gjatë rishkrimit të përmbajtjes. Redakton përmbajtje të vërtetë postimesh: mbani kopje rezervë.
