# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · **Hrvatski** · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Verzija:** 2.3.3 · **Zadnje ažuriranje:** 22. studenoga 2026.

**Status:** web-aplikacija — stabilna; WordPress dodatak (1.34.0) — eksperimentalan (još ga nije na stvarnom WordPressu pokrenuo neovisni ispitivač). **Izvanmrežno:** web-aplikacija radi posve izvanmrežno; dodatak radi na vašem poslužitelju i internet mu treba samo za provjeru vanjskih poveznica (i, ako to uključite, za pretraživanje u Waybacku).

Jezici sučelja: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Dvije inačice:** WordPress dodatak (datoteka `trade-free-link-guardian.php`) i **web-aplikacija u jednoj datoteci** (`index.html`) koja radi u pregledniku, izvanmrežno, bez WordPressa: **[Uživo](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — web-aplikacija](screenshot.en.png)

## Web-aplikacija (`index.html`)

Zalijepite ili učitate HTML, Markdown, tekst, WXR izvoz ili sitemap i dobivate: izdvojene i razvrstane poveznice, probleme otkrivene izvanmrežno (http, parametre za praćenje, www/bez www, duplikate, neispravne adrese), determinističke ispravke s mogućnošću poništavanja, ispravljeni dokument, CSV izvoz (sa zaštitom od umetanja formula) i JSON, te izvješće za ispis. Rumunjski i engleski; tipkovnički prečaci. Ne šalje nikakve mrežne zahtjeve i nema praćenja, kolačića ni računa. Ne provjerava odgovaraju li vanjske poveznice (preglednik to ne dopušta pouzdano) — za to upotrijebite dodatak.

![Trade-Free Link Guardian — baner](.wordpress-org/banner-1544x500.png)

WordPress dodatak koji pronalazi mrtve poveznice u objavama, stranicama, izbornicima i widgetima te deterministički popravlja sve što se može popraviti — radi na vašem poslužitelju, bez SaaS računa i bez telemetrije.

## Što je to

Lokalni provjeravatelj poveznica. Unutarnje se poveznice provjeravaju strukturno (baza podataka i datotečni sustav), a vanjske HTTP zahtjevom koji vaš poslužitelj šalje izravno na odredište poveznice. Dodatak je jedna PHP datoteka (`trade-free-link-guardian.php`), bez koraka izgradnje i bez ugrađenih ovisnosti — filozofija „bez granica” / trade-free.

## Značajke (provjerene u kodu)

- Skeniranje: objave, stranice i odabrane javne vrste sadržaja, klasični i blokovski izbornici, widgeti, po želji slike; izdvajanje i iz HTML-a i iz atributa blokova.
- Provjera: HEAD s povratkom na GET `Range: bytes=0-0`; preusmjeravanja se prate korak po korak (najviše 5), uz razlikovanje trajnih (301/308) od privremenih; istodobne provjere (zadano 20); jedinstveni URL provjerava se samo jednom po skeniranju.
- Automatske ispravke (svaka se može uključiti/isključiti u Postavkama): `http`→`https`, zamjena `www.`, praćenje trajnog preusmjeravanja do konačnog odredišta, preimenovani slug (`_wp_old_slug`), ostali deterministički obrasci.
- Ručne ispravke: zamjena URL-a, uklanjanje poveznice (tekst/slika se zadržava), vraćanje iz smeća, bilješka, zanemarivanje.
- Dnevnik ispravaka s poništavanjem (iznimka: uklanjanje poveznice ne poništava se automatski); „izvješće prijedloga” koje ništa ne mijenja.
- Nadzor 404 i lokalna pravila preusmjeravanja 301/302/410 (točno podudaranje putanje).
- Raspoređivanje putem WP-Cron (isključeno/dnevno/tjedno) s obavijesnom e-porukom; upozorenje u uređivaču za poveznice za koje se već zna da su mrtve.
- CSV izvoz (sa zaštitom od umetanja formula), izvješće o sukladnosti za ispis, multisite.
- Neobavezno, zadano isključeno: otkrivanje „pomaka” sadržaja, pretraživanje u Wayback Machineu, poveznice na archive.today i Memento.
- **Simulacija i povratni dnevnik (2.0.0, web-aplikacija):** „Simuliraj” prikazuje, dokument po dokument, što bi točno promijenila skupina ispravaka prije nego je primijenite; nakon toga „Prikaži razlike” navodi promjenu redak po redak, možete poništiti sve ispravke jednog dokumenta ili svaki unos, a dnevnik se izvozi kao JSON. „Ponovno analiziraj” sada traži potvrdu (briše povijest poništavanja).
- **Opseg:** promjene se odnose na web-aplikaciju (preuzete datoteke, a ne web-mjesto uživo); WordPress dodatak nije mijenjan niti testiran na stvarnom WordPressu, pa povratni dnevnik za objave u bazi podataka, izvješće po kategorijama, lanci preusmjeravanja i otkrivanje soft-404 ostaju posao za dodatak.

## Korisnički vodič

1. Kopirajte mapu u `wp-content/plugins/` (ili instalirajte arhivu putem **Plugins → Add New → Upload**) i aktivirajte je.
2. **Link Guardian → Settings**: odaberite vrste sadržaja i koje su automatske ispravke dopuštene.
3. **Link Guardian → Dashboard → Scan now**.
4. U **Links** filtrirajte po „Broken”; na svakom retku: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Prije skupnih ispravaka upotrijebite izvješće prijedloga; poslije možete poništavati iz **Fix log**.
6. Prije prvih skupnih ispravaka napravite sigurnosnu kopiju baze podataka.

## Kompatibilnost, raspoređivanje i izvješće e-poštom (dodatak)

- **Deklarirana kompatibilnost:** WordPress 6.5+ i PHP 7.4+ (zaglavlja `Requires at least`, `Requires PHP`). Zaglavlje `Tested up to: 7.1` izjava je održavatelja, **koju treba provjeriti**: dodatak je provjeren analizom koda i `php -l` (PHP 8.3.6), a nije pokrenut na svakoj kombinaciji WordPressa/PHP-a. Brzo pretraživanje uobičajenih konstrukcija samo za PHP 8 (`match`, `?->`, enumi, `readonly`, atributi) nije ih pronašlo, što podupire, ali ne dokazuje kompatibilnost s PHP 7.4. Prema make.wordpress.org, raspored za WordPress 7.0 navodi 20. svibnja 2026. kao datum izdanja, a WordPress 7.1 već je bio izdan do 2. rujna 2026. (objava o rasporedu 7.1.1), pa `Tested up to: 7.1` navodi izdanu inačicu; dodatak ipak nije pokrenut na njoj (provjereno 2. studenoga 2026.).
- **Raspoređivanje (WP-Cron):** Settings → „Schedule & notifications”: Off / Daily / Weekly (zadano Weekly). Jedan događaj `tflg_cron_tick` (prvo pokretanje ≈ 1 sat nakon spremanja), mali komadi s događajem nastavka svake minute dok prolaz ne završi, zaključavanje protiv preklapanja otkucaja, te dnevni `tflg_daily_snapshot` za povijest zdravlja. WP-Cron radi samo kad web-mjesto ima posjete: na slabo posjećenim mjestima ili uz `DISABLE_WP_CRON` pokrenite `wp-cron.php` / `wp cron event run --due-now` iz rasporedivača poslužitelja.
- **Izvješće e-poštom:** zadano uključeno; nakon **zakazanog** skeniranja, ako se broj neispravnih poveznica povećao, šalje se jedna e-poruka običnog teksta (`wp_mail()`) s brojem novih/ukupnih i poveznicom na popis na konfiguriranu adresu ili na adresu administratora. Ne šalje se za ručna skeniranja; od dodatka 1.34.0 navodi i do 10 neispravnih URL-ova (zatim „... and N more”); tekst poruke testiran je samostalnom PHP skriptom, ali `wp_mail()`, WP-Cron i upit u bazu podataka **nisu** pokrenuti na stvarnom WordPressu.
- **Direktorij WordPress.org:** `readme.txt` je u formatu wordpress.org (zaglavlja, FAQ s tri gornje teme i vanjskim uslugama, popis promjena), a `.wordpress-org/` sadrži ikone i banere. **Nije predan niti objavljen**; prije predaje: provjerite je li `Contributors: alexio` stvarno korisničko ime na wordpress.org, provjerite `Tested up to` i pokrenite alat Plugin Check na stvarnoj instalaciji.


## Privatnost i mreža

- Jedini odlazni HTTP zahtjevi: (1) provjera poveznica u vašem vlastitom sadržaju (uključujući neobavezni „drift”, koji preuzima najviše 1 MiB stranice); (2) neobavezno, `archive.org/wayback/available?url=...` kada kliknete „Find archived version”, samo ako je postavka uključena. Poveznice archive.today / Memento / Buy Me a Coffee obične su poveznice koje vaš preglednik otvara na klik.
- Nema samoažuriranja, analitike, licenci ni poziva „phone-home”.
- **User-Agent:** zadano dodatak šalje User-Agent preglednika Chrome (postavka se može uređivati), a ne onaj koji ga identificira; odredišta iz zaglavlja ne saznaju naziv vašeg web-mjesta. U Settings možete postaviti iskren, oblika `TradeFreeLinkGuardian/x.y (+site)`.
- **Nadzor 404** radi na zahtjevima posjetitelja koji stignu na 404 i zadano sprema traženu putanju, zaglavlje Referer (ako postoji) i pokazatelj bot/čovjek; ne sprema IP adrese. Briše se nakon 60 dana i može se isključiti u Settings. Ako imate posjetitelje iz EU-a, navedite to u svojoj politici privatnosti.
- Deinstalacija (brisanje iz Plugins) uklanja tablice, opcije i transijente koje je stvorio.

## Ograničenja i upozorenja

- Dodatak **mijenja stvarni sadržaj** (`post_content`, widgete, izbornike). Pravite sigurnosne kopije. Uklanjanje poveznice ne poništava se automatski; za stavku klasičnog izbornika uklanjanje **trajno briše stavku**.
- Ispravak „trajno preusmjeravanje” prepisuje poveznicu na ono kamo vodi preusmjeravanje tuđeg web-mjesta; ako je to mjesto preuzela druga osoba, vaša poveznica slijedi novo odredište. Isključite opciju ako ne želite taj rizik.
- 403 često znači blokiranje botova, a ne mrtvu poveznicu.
- Inačice prije 1.33.1 mogle su izbrisati obrnute kose crte iz sadržaja objava izmijenjenih ispravcima; za pogođene objave upotrijebite WordPress Revisions.
- Testirano samo analizom koda i `php -l`; u sklopu ove revizije nije pokrenuto na WordPress instalaciji.
- Sučelje ima 8 jezika (RO, EN, FR, IT, ES, PT, DE, HU), koji se biraju u izborniku (zadano prati jezik preglednika, inače engleski; izbor se ne sprema, u skladu s načelom trade-free).

## Lokalno pokretanje

Nema izgradnje. Za razvoj: `wp-content/plugins/trade-free-link-guardian/` + lokalna instanca WordPressa. Vidi [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). Mapa `.wordpress-org/` sadrži ikone i banere za direktorij WordPress.org.

## Povijest / Popis promjena

### 2.0.1 — 2026-10-27
- Samo dokumentacija (dodatak ostaje na 1.33.1, netaknut): deklarirana kompatibilnost, raspoređivanje WP-Cron, izvješće e-poštom i vanjske usluge u `README` i `readme.txt`; retci „Status” i „Offline”; `CHANGELOG.md`. Prethodno: v2.0.0.

### 1.36.4 — 2026-10-23
- Otkrivanje lokalnog hosta: `localhostile.com` ili `10.example.com` više se ne smatraju lokalnima (i više ne izbjegavaju upozorenje „http, ne https”); `localhost`, IP adrese i `*.local/.internal/.lan` ostaju lokalni.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: ciljevi dodira i najmanja veličina teksta

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 sa 600 000 iteracija, zaštita od clickjackinga.

### 1.36.0 — 2026-10-22
- Web-alat sada doista radi izvanmrežno: pravi service worker (cache-first s revalidacijom u pozadini), PWA manifest i ikone; može se instalirati kada se poslužuje preko https-a. Datoteka i dalje radi samostalno iz file://.
- Ispravljena oznaka transparentnosti: demo-uzorak više se ne pojavljuje kao lažni vanjski host (egress je sada prazan); serviceWorker je deklariran i navedeno je 8 jezika sučelja.

### 1.34.0 — 2026-10-14
- Sigurnosna kopija i označavanje podataka (fff-kit).

### web 1.33.5 — 12. listopada 2026.
- Inačica i datum zadnjeg ažuriranja prikazuju se u aplikaciji (podnožje); dodatak ostaje na 1.33.1, netaknut.

### web 1.33.4 — 11. listopada 2026.
- Web-aplikacija: pogrešne sheme poput `htp:/bad` (s jednom kosom crtom) sada se označavaju kao neispravan URL; nove provjere: `http:example.com` (bez kosih crta, s popravkom u `http://example.com`) i port izvan raspona 0–65535.
- Hash CSP-a skripte ponovno je izračunat; dodatak ostaje na 1.33.1, netaknut.

### web 1.33.3 — 11. listopada 2026.
- Web-aplikacija: tipkovnički prečaci (Ctrl+Enter u tekstnom okviru analizira zalijepljeni tekst; „/” premješta fokus na filtar rezultata), s naznakom u sučelju (rumunjski i engleski); poštuje `prefers-reduced-motion`.
- Ispravljeno: inačica prikazana u zaglavlju, ona u izvozima (`version` u JSON-u) i ona u README-u sada se podudaraju (1.33.3-web); dodatak ostaje na 1.33.1, netaknut.

### web 1.33.2 — 11. listopada 2026.
- Web-aplikacija: nova ispravka „Popravi neispravnu shemu” (http// → http://, http:/, http;//, htps://, http:///, dvostruka shema); poveznica „http//bad” sada se popravlja na shemu, iako ostaje označena kao poveznica bez TLD-a.
- Hash CSP-a skripte ponovno je izračunat; inačica web-aplikacije 1.33.2 (dodatak ostaje na 1.33.1, netaknut).

## Licenca

MIT (vidi `LICENSE`).

## Autor

Alexio — Alexandru-Ionuț Chiuță · kontakt: alexio@trom.tf · https://trom.tf/

## Kratki sažetak

Samostalno hostirani WordPress provjeravatelj neispravnih poveznica i deterministički popravljač poveznica (jedna PHP datoteka, WordPress 6.5+, PHP 7.4+). Svaki odlazni zahtjev ide na poveznicu u vašem vlastitom sadržaju; jedini neobavezni poziv treće strane jest pretraživanje u Wayback Machineu koje pokrećete ručno. Bez telemetrije, bez SaaS-a. Inačica 1.33.1 popravlja SSRF propust u istodobnom provjeravatelju i grešku brisanja obrnutih kosih crta pri prepisivanju sadržaja. Mijenja stvarni sadržaj objava: pravite sigurnosne kopije.
