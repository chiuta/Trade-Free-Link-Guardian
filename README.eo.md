# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · **Esperanto** · [Latina](README.la.md)

**Versio:** 2.3.3 · **Laste ĝisdatigita:** 2026-11-22

**Stato:** TTT-aplikaĵo — stabila; WordPress-kromaĵo (1.34.0) — eksperimenta (ankoraŭ ne funkciigita en reala WordPress de sendependa testanto). **Senrete:** la TTT-aplikaĵo funkcias tute senrete; la kromaĵo funkcias en via servilo kaj bezonas interreton nur por kontroli eksterajn ligilojn (kaj, se vi ebligas ĝin, la Wayback-serĉon).

Interfacaj lingvoj: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Du variantoj:** la WordPress-kromaĵo (la dosiero `trade-free-link-guardian.php`) kaj **unudosiera TTT-aplikaĵo** (`index.html`) kiu funkcias en la retumilo, senrete, sen WordPress: **[Vive](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — la TTT-aplikaĵo](screenshot.en.png)

## La TTT-aplikaĵo (`index.html`)

Vi algluas aŭ alŝutas HTML, Markdown, tekston, WXR-eksporton aŭ retmapon kaj vi ricevas: la elprenitajn kaj klasifikitajn ligilojn, problemojn trovitajn senrete (http, spuraj parametroj, www/sen www, duoblaĵoj, misformitaj adresoj), determinismajn riparojn kun malfaro, la korektitan dokumenton, CSV-eksporton (kun protekto kontraŭ formula injekto) kaj JSON, krome presebla raporto. Rumana kaj angla; klavaraj ŝparvojoj. Ĝi faras neniun reteman peton kaj havas nek spurado, nek kuketojn, nek kontojn. Ĝi ne kontrolas ĉu eksteraj ligiloj respondas (la retumilo ne fidinde permesas tion) — por tio uzu la kromaĵon.

![Trade-Free Link Guardian — kapbildo](.wordpress-org/banner-1544x500.png)

WordPress-kromaĵo kiu trovas mortintajn ligilojn en afiŝoj, paĝoj, menuoj kaj fenestraĵoj kaj determinisme riparas ĉion riparebla — ĝi funkcias en via servilo, sen SaaS-konto kaj sen telemezuro.

## Kio ĝi estas

Loka ligilkontrolilo. Internaj ligiloj estas kontrolataj strukture (datumbazo kaj dosiersistemo), eksteraj per HTTP-peto sendata rekte de via servilo al la celo de la ligilo. La kromaĵo estas unu PHP-dosiero (`trade-free-link-guardian.php`), sen konstrua paŝo kaj sen enmetitaj dependaĵoj — la filozofio "sen limoj" / trade-free.

## Funkcioj (kontrolitaj en la kodo)

- Skanado: afiŝoj, paĝoj kaj elektitaj publikaj enhavospecoj, klasikaj kaj blokaj menuoj, fenestraĵoj, laŭvole bildoj; eltiro kaj el HTML kaj el blokaj atributoj.
- Kontrolado: HEAD kun rezerva GET `Range: bytes=0-0`; alidirektoj sekvataj paŝon post paŝo (maks. 5), distingante konstantajn (301/308) disde provizoraj; samtempaj kontroloj (implicite 20); unika URL estas kontrolata nur unufoje por skanado.
- Aŭtomataj riparoj (ĉiu ŝalteblas en Agordoj): `http`→`https`, ŝanĝo de `www.`, konstanta alidirekto sekvata ĝis la fina celo, renomita slug (`_wp_old_slug`), aliaj determinismaj ŝablonoj.
- Manaj riparoj: URL-anstataŭigo, forigo de ligilo (la teksto/bildo restas), restaŭro el rubujo, noto, ignoro.
- Riparĵurnalo kun malfaro (escepto: forigo de ligilo ne estas malfarata aŭtomate); "raporto de proponoj" kiu nenion ŝanĝas.
- 404-monitoro kaj lokaj alidirektaj reguloj 301/302/410 (preciza vojkongruo).
- Planado per WP-Cron (malŝaltita/ĉiutaga/ĉiusemajna) kun sciiga retpoŝto; averto en la redaktilo pri ligiloj jam konataj kiel mortintaj.
- CSV-eksporto (kun protekto kontraŭ formula injekto), presebla konformeca raporto, multisite.
- Laŭvolaj, implicite malŝaltitaj: detekto de enhava "drift", Wayback Machine-serĉo, ligiloj al archive.today kaj Memento.
- **Simulado kaj malfarebla ĵurnalo (2.0.0, TTT-aplikaĵo):** "Simulu" montras, dokumenton post dokumento, precize kion grupo da riparoj ŝanĝus antaŭ ol vi aplikas ĝin; poste "Montru diferencojn" listigas la ŝanĝon linio post linio, vi povas malfari ĉiujn riparojn de unu dokumento aŭ ĉiun enskribon, kaj la ĵurnalo eksportiĝas kiel JSON. "Reanalizi" nun petas konfirmon (ĝi forviŝas la malfarhistorion).
- **Amplekso:** la ŝanĝoj koncernas la TTT-aplikaĵon (elŝutitajn dosierojn, ne vivan retejon); la WordPress-kromaĵo ne estis modifita nek testita en reala WordPress, do malfarebla ĵurnalo pri datumbazaj afiŝoj, la raporto laŭ kategorio, alidirektaj ĉenoj kaj soft-404-detekto restas laboro de la kromaĵo.

## Uzogvidilo

1. Kopiu la dosierujon en `wp-content/plugins/` (aŭ instalu la arkivon per **Plugins → Add New → Upload**) kaj aktivigu ĝin.
2. **Link Guardian → Settings**: elektu la enhavospecojn kaj kiujn aŭtomatajn riparojn permesi.
3. **Link Guardian → Dashboard → Scan now**.
4. En **Links**, filtru laŭ "Broken"; sur ĉiu vico: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Antaŭ amasaj riparoj, uzu la raporton de proponoj; poste vi povas malfari el **Fix log**.
6. Faru sekurkopion de la datumbazo antaŭ la unuaj amasaj riparoj.

## Kongruo, planado kaj retpoŝta raporto (kromaĵo)

- **Deklarita kongruo:** WordPress 6.5+ kaj PHP 7.4+ (kapoj `Requires at least`, `Requires PHP`). La kapo `Tested up to: 7.1` estas deklaro de la prizorganto, **por kontrolo**: la kromaĵo estis kontrolita per kodanalizo kaj `php -l` (PHP 8.3.6), ne funkciigita en ĉiu kombinaĵo WordPress/PHP. Rapida serĉo pri oftaj nur-PHP-8-aj konstruoj (`match`, `?->`, enum-oj, `readonly`, atributoj) trovis neniun, kio subtenas sed ne pruvas kongruon kun PHP 7.4. Laŭ make.wordpress.org, la horaro de WordPress 7.0 listigas 20-an de majo 2026 kiel eldondaton, kaj WordPress 7.1 jam estis eldonita ĝis la 2-a de septembro 2026 (la afiŝo pri la horaro de 7.1.1), do `Tested up to: 7.1` nomas eldonitan version; la kromaĵo tamen ne estis funkciigita sur ĝi (kontrolite la 2-an de novembro 2026).
- **Planado (WP-Cron):** Settings → "Schedule & notifications": Off / Daily / Weekly (implicite Weekly). Unu evento `tflg_cron_tick` (unua ekzekuto ≈ 1 horon post konservo), malgrandaj pecoj kun sekva evento post unu minuto ĝis la trairo finiĝas, ŝloso kontraŭ transkovraj tikoj, plus ĉiutaga `tflg_daily_snapshot` por la sanhistorio. WP-Cron funkcias nur kiam la retejo ricevas vizitojn: en trankvilaj retejoj aŭ kun `DISABLE_WP_CRON`, ekfunkciigu `wp-cron.php` / `wp cron event run --due-now` el la planilo de la servilo.
- **Retpoŝta raporto:** implicite ŝaltita; post **planita** skanado, se rompitaj ligiloj pliiĝis, unu simpla-teksta retpoŝto (`wp_mail()`) kun la novaj/tutaj nombroj kaj ligilo al la listo estas sendata al la agordita adreso aŭ al la administranta retpoŝto. Ne sendata por manaj skanadoj; ekde la kromaĵo 1.34.0 ĝi ankaŭ listigas ĝis 10 el la rompitaj URL-oj (poste "... kaj N pliaj"); la mesaĝa teksto estas testita per memstara PHP-skripto, sed `wp_mail()`, WP-Cron kaj la datumbaza serĉo **ne** estis funkciigitaj en reala WordPress.
- **WordPress.org-dosierujo:** `readme.txt` estas en formato de wordpress.org (kapoj, FAQ kun la tri supraj temoj kaj la eksteraj servoj, ŝanĝoprotokolo) kaj `.wordpress-org/` entenas piktogramojn kaj kapbildojn. **Ne sendita nek publikigita**; antaŭ sendo: kontrolu ke `Contributors: alexio` estas reala uzantnomo ĉe wordpress.org, kontrolu `Tested up to` kaj rulu la ilon Plugin Check sur reala instalaĵo.


## Privateco kaj reto

- La solaj eliraj HTTP-petoj: (1) kontrolo de la ligiloj en via propra enhavo (inkluzive de la laŭvola drift, kiu elŝutas maksimume 1 MiB de la paĝo); (2) laŭvole, `archive.org/wayback/available?url=...` kiam vi alklakas "Find archived version", nur se la agordo estas ŝaltita. La ligiloj al archive.today / Memento / Buy Me a Coffee estas simplaj ligiloj malfermataj de via retumilo post alklako.
- Ne ekzistas memĝisdatigoj, analizado, permesiloj nek "phone-home"-vokoj.
- **User-Agent:** implicite la kromaĵo sendas User-Agent de retumilo Chrome (redaktebla agordo), ne tian kiu identigas ĝin; la celoj ne ekscias la nomon de via retejo el la kapo. Vi povas agordi honestan, de la formo `TradeFreeLinkGuardian/x.y (+site)`, en Agordoj.
- La **404-monitoro** funkcias laŭ la petoj de vizitantoj kiuj atingas 404 kaj, implicite, konservas la petitan vojon, la kapon Referer (se ĉeestas) kaj indikilon bot/homo; ĝi ne konservas IP-adresojn. Ĝi estas forigata post 60 tagoj kaj povas esti malŝaltita en Agordoj. Se vi havas vizitantojn en EU, mencu tion en via privateca politiko.
- Malinstalo (forigo el Plugins) forigas la tabelojn, opciojn kaj transientojn kiujn ĝi kreis.

## Limoj kaj avertoj

- La kromaĵo **modifas realan enhavon** (`post_content`, fenestraĵoj, menuoj). Faru sekurkopiojn. Forigo de ligilo ne estas malfarata aŭtomate; por klasika menuero, forigo **forigas la eron porĉiam**.
- La riparo "konstanta alidirekto" reskribas la ligilon al tie kien la alidirekto de tria retejo kondukas; se tiu retejo estis transprenita de iu alia, via ligilo sekvas la novan celon. Malŝaltu la opcion se vi ne volas tiun riskon.
- 403 ofte signifas blokadon de robotoj, ne mortintan ligilon.
- Versioj antaŭ 1.33.1 povis forigi retroklinojn el la enhavo de afiŝoj modifitaj per riparoj; por tuŝitaj afiŝoj uzu WordPress Revisions.
- Testita nur per kodanalizo kaj `php -l`; ĝi ne estis funkciigita en WordPress-instalaĵo kadre de ĉi tiu revizio.
- La interfaco havas 8 lingvojn (RO, EN, FR, IT, ES, PT, DE, HU), elekteblajn per elektilo (la implicito sekvas la lingvon de la retumilo, alie la anglan; la elekto ne estas konservata, laŭ la trade-free principo).

## Loka funkciigo

Ne estas konstruo. Por evoluigo: `wp-content/plugins/trade-free-link-guardian/` + loka WordPress-instanco. Vidu [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). La dosierujo `.wordpress-org/` entenas la piktogramojn kaj kapbildojn por la WordPress.org-dosierujo.

## Historio / Ŝanĝoprotokolo

### 2.0.1 — 2026-10-27
- Nur dokumentaro (la kromaĵo restas ĉe 1.33.1, netuŝita): deklarita kongruo, WP-Cron-planado, retpoŝta raporto kaj eksteraj servoj en `README` kaj `readme.txt`; linioj "Status" kaj "Offline"; `CHANGELOG.md`. Antaŭe: v2.0.0.

### 1.36.4 — 2026-10-23
- Detekto de loka gastiga komputilo: `localhostile.com` aŭ `10.example.com` ne plu estas traktataj kiel lokaj (kaj ne plu eskapas la averton "http, ne https"); `localhost`, IP-adresoj kaj `*.local/.internal/.lan` restas lokaj.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: tuŝcelaj areoj kaj minimuma teksta grandeco

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 kun 600 000 ripetoj, protekto kontraŭ clickjacking.

### 1.36.0 — 2026-10-22
- La TTT-ilo nun vere funkcias senrete: reala service worker (cache-first kun fona revalidigo), PWA-manifesto kaj piktogramoj; ĝi estas instalebla kiam servata per https. La dosiero ankoraŭ funkcias memstare el file://.
- Riparita travidebla etikedo: la demonstra specimeno ne plu aperas kiel falsa ekstera gastiganto (egress nun malplenas); serviceWorker estas deklarita kaj la 8 interfacaj lingvoj estas listigitaj.

### 1.34.0 — 2026-10-14
- Sekurkopio kaj etikedado de datumoj (fff-kit).

### web 1.33.5 — 12-a de oktobro 2026
- La versio kaj la dato de la lasta ĝisdatigo estas montrataj en la aplikaĵo (piedo); la kromaĵo restas ĉe 1.33.1, netuŝita.

### web 1.33.4 — 11-a de oktobro 2026
- TTT-aplikaĵo: malĝustaj skemoj kiel `htp:/bad` (kun unu oblikvo) nun estas markataj kiel misformita URL; novaj kontroloj: `http:example.com` (sen oblikvoj, kun riparo al `http://example.com`) kaj pordo ekster la intervalo 0–65535.
- La CSP-haketo de la skripto estis rekalkulita; la kromaĵo restas ĉe 1.33.1, netuŝita.

### web 1.33.3 — 11-a de oktobro 2026
- TTT-aplikaĵo: klavaraj ŝparvojoj (Ctrl+Enter en la tekstujo analizas la algluitan tekston; "/" movas la fokuson al la rezulta filtrilo), kun sugesto en la interfaco (rumane kaj angle); respektas `prefers-reduced-motion`.
- Riparite: la versio montrata en la kapo, tiu en la eksportoj (`version` en JSON) kaj tiu en la README nun kongruas (1.33.3-web); la kromaĵo restas ĉe 1.33.1, netuŝita.

### web 1.33.2 — 11-a de oktobro 2026
- TTT-aplikaĵo: nova riparo "Ripari misformitan skemon" (http// → http://, http:/, http;//, htps://, http:///, duobla skemo); la ligilo "http//bad" nun estas riparata al la skemo, kvankam ĝi restas markita kiel sen TLD.
- La CSP-haketo de la skripto estis rekalkulita; versio de la TTT-aplikaĵo 1.33.2 (la kromaĵo restas ĉe 1.33.1, netuŝita).

## Permesilo

MIT (vidu `LICENSE`).

## Aŭtoro

Alexio — Alexandru-Ionuț Chiuță · kontakto: alexio@trom.tf · https://trom.tf/

## Angla resumo

Memgastigita WordPress-kontrolilo de rompitaj ligiloj kaj determinisma ligilriparilo (unu PHP-dosiero, WordPress 6.5+, PHP 7.4+). Ĉiu eliranta peto iras al ligilo en via propra enhavo; la sola laŭvola voko al tria partio estas Wayback Machine-serĉo kiun vi ekigas permane. Neniu telemezuro, neniu SaaS. La versio 1.33.1 riparas SSRF-breĉon en la samtempa kontrolilo kaj cimon de forigo de retroklinoj dum reskribo de enhavo. Ĝi redaktas realan afiŝenhavon: konservu sekurkopiojn.
