# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · **Qırımtatarca** · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Sürüm:** 2.3.3 · **Soñki yañartma:** 22 Qasım 2026

**Vaziyet:** web ilovesi — qararlı; WordPress eklentisi (1.34.0) — tecribeli (tâ ki mustaqil bir sınayıcı tarafından hakiyqiy WordPress'te çalıştırılmadı). **Oflayn:** web ilovesi tamamen oflayn çalışa; eklenti serverinizde çalışa ve internetke yalıñız taşqı bağlantılarnı teşkermek içün (ve açsañız, Wayback soruvı içün) muhtac ola.

Yüzey tilleri: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Eki çeşit:** WordPress eklentisi (`trade-free-link-guardian.php` fayli) ve brauzerde, oflayn, WordPress olmadan çalışqan **bir fayllı web ilovesi** (`index.html`): **[Canlı](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — web ilovesi](screenshot.en.png)

## Web ilovesi (`index.html`)

HTML, Markdown, metin, bir WXR ihracatı yaki bir sayt haritası yapıştırasıñız yaki yükleysiñiz ve munı alasıñız: çıqarılğan ve sınıflandırılğan bağlantılar, oflayn tapılğan meseleler (http, kozetüv parametrleri, www/www'suz, tekrarlanğanlar, yañlış yazılğan adreslerı), keri alınabilgen deterministik tüzetüvler, tüzetilgen vesiqa, CSV ihracatı (formula enjeksiyasından qorçalanğan) ve JSON, ayrıca basılabilgen bir rapor. Romence ve İngilizce; klaviatura qısqa yolları. Hiç bir ağ soruvı yapmay; kozetüv, çerez yaki hesap yoq. Taşqı bağlantılarnıñ cevap bergenini teşkermey (brauzer buña ışanıçlı surette izin bermey) — bunıñ içün eklentini qullanıñız.

![Trade-Free Link Guardian — afişa](.wordpress-org/banner-1544x500.png)

Yazılarda, saifelerde, menülerde ve vidjetlerde ölü bağlantılarnı tapqan ve tüzetilebilgen er şeyni deterministik surette tüzetken bir WordPress eklentisi — serverinizde çalışa, SaaS hesabı ve telemetriya yoq.

## Bu nedir

Yerli bir bağlantı teşkerici. İçki bağlantılar yapı cihetinden (malümat bazası ve fayl sistemi), taşqı oları ise serveriñizniñ bağlantınıñ maqsadına doğrudan yibergen bir HTTP soruvı ile teşkerile. Eklenti bir PHP faylıdır (`trade-free-link-guardian.php`); yığuv adımı ve paketke kirgen bağımlılıq yoq — "sıñırsız" / trade-free felsefesi.

## İmkânlar (kodda teşkerilgen)

- Taramaq: yazılar, saifeler ve saylanğan açıq mazmun türleri, klassik ve blok menüler, vidjetler, istege köre resimler; er ikisi HTML'den ve blok sıfatlarından çıqarıv.
- Teşkerüv: HEAD, GET `Range: bytes=0-0` yedegi ile; yönelterüvler adım-adım ardından barıla (en çoq 5), daimiy (301/308) ve vaqtlı oları ayırt etile; bir vaqıtta teşkerüvler (kendiliginden 20); biricik bir URL er taramada yalıñız bir kere teşkerile.
- Özü yapılğan tüzetüvler (er biri Eşlemelerden açılıp qapatıla): `http`→`https`, `www.` deñiştirüv, daimiy yönelterüvniñ soñki maqsadqa qadar ardından barılması, adı deñiştirilgen slug (`_wp_old_slug`), diger deterministik qalıplar.
- Qol bilen tüzetüvler: URL deñiştirüv, bağlantını çıqarmaq (metin/resim saqlana), çöp sandığından keri tiklemek, añlatma, közden qaçırmaq.
- Keri almaq imkânlı tüzetüv jurnalı (istisna: bağlantını çıqarmaq özü keri alınmay); er hangi şeyni deñiştirmegen bir "teklif raporı".
- 404 közetici ve yerli 301/302/410 yönelterüv qaideleri (tam yol uyğunlığı).
- Haber e-postalı WP-Cron cedveli (qapalı/künlik/afta sayın); redaktorda, ölü olğanı malüm bağlantılar içün bir ihtar.
- CSV ihracatı (formula enjeksiyasından qorçalanğan), basılabilgen uyğunlıq raporı, çoq sayt.
- İstege köre, kendiliginden qapalı: mazmun "süşüvini" tapuv, Wayback Machine soruvı, archive.today ve Memento bağlantıları.
- **Simulyatsiya ve keri alınabilgen jurnal (2.0.0, web ilovesi):** "Simulyatsiya et" bir tüzetüv toplamını tatbiq etmezden evel vesiqa-vesiqa neni deñiştirgenini tam köstere; soñra "Farqlarnı köster" deñişikni satır-satır tize, bir vesiqanıñ bütün tüzetüvlerini yaki er bir yazını keri alabilirsiñiz ve jurnal JSON olaraq ihraç etile. "Tekrar tahlil et" endi tasdıq soray (keri almaq tarihını sile).
- **Qapsam:** deñişiklikler web ilovesine ait (endirilgen fayllar, canlı sayt degil); WordPress eklentisi hakiyqiy WordPress'te deñiştirilmedi ve sınalmadı, şu sebepten malümat bazasındaki yazılar içün keri alınabilgen jurnal, kategoriya saylı rapor, yönelterüv zincirleri ve soft-404 tapuvı eklenti işi olıp qala.

## Qullanıcı rehberi

1. Papkanı `wp-content/plugins/` içine köçüriñiz (yaki arxivni **Plugins → Add New → Upload** ile quruñız) ve açıñız.
2. **Link Guardian → Settings**: mazmun türlerini ve qaysı özü yapılğan tüzetüvlerge izin berilgenini saylañız.
3. **Link Guardian → Dashboard → Scan now**.
4. **Links** bölümünde "Broken" ile süzüñiz; er satırda: Tekrar teşker, Özü tüzet, URL'ni tüzet, Bağlantını çıqar, Közden qaçır.
5. Toplu tüzetüvlerden evel teklif raporını qullanıñız; soñra **Fix log**'dan keri alabilirsiñiz.
6. İlk toplu tüzetüvlerden evel malümat bazasınıñ yedegini alıñız.

## Uyğunlıq, cedvel ve e-posta raporı (eklenti)

- **Beyan etilgen uyğunlıq:** WordPress 6.5+ ve PHP 7.4+ (`Requires at least`, `Requires PHP` serlevalar). `Tested up to: 7.1` serlevası bakıcınıñ beyanıdır, **teşkerilmesi kerek**: eklenti kod tahlili ve `php -l` (PHP 8.3.6) ile teşkerildi, er WordPress/PHP birleşmesinde çalıştırılmadı. Keñ yayılğan yalıñız-PHP 8 yapılarğa (`match`, `?->`, enum'lar, `readonly`, atributlar) yapılğan tez izlemede hiç biri tapılmadı; bu PHP 7.4 uyğunlığını destekley amma isbatlamay. make.wordpress.org'ğa köre WordPress 7.0 cedveli çıqış tarihi olaraq 20 Mayıs 2026'nı köstere ve WordPress 7.1, 2 Eylül 2026'ğa qadar çıqqan edi (7.1.1 cedvel yazısı); şunıñ içün `Tested up to: 7.1` çıqqan bir versiyanı köstere; eklenti yine de onda çalıştırılmadı (2 Qasım 2026'da teşkerildi).
- **Cedvel (WP-Cron):** Settings → "Schedule & notifications": Qapalı / Künlik / Aftalıq (kendiliginden Aftalıq). Bir `tflg_cron_tick` ögesi (ilk çalışuv saqlağandan soñ takriben 1 saat), geçiş bitkenge qadar bir daqqalıq soñraki ögeli kiçik parçalar, üst-üste kelgen tiklerge qarşı bir qulf ve ayrıca sağlıq tarihı içün künlik `tflg_daily_snapshot`. WP-Cron yalıñız sayt ziyaret alğanda çalışa: sakin saytlarda yaki `DISABLE_WP_CRON` ile `wp-cron.php` / `wp cron event run --due-now` komandasını serverniñ cedvelcisinden başlatıñız.
- **E-posta raporı:** kendiliginden açıq; **cedvelli** taramadan soñ, bozuq bağlantılar artqan olsa, yañı/jemi sanlarnı ve tizmege bağlantını ihtiva etken bir sade metinli e-posta (`wp_mail()`) sazlanğan adresine yaki idareci e-postasına yiberile. Qol bilen taramalarda yiberilmey; eklenti 1.34.0'dan berli bozuq URL'lerniñ en çoq 10'unı da tize (soñra "... ve yene N"); haber metni mustaqil bir PHP betigi ile sınaldı, amma `wp_mail()`, WP-Cron ve malümat bazası soruvı hakiyqiy WordPress'te **çalıştırılmadı**.
- **WordPress.org katalogı:** `readme.txt` wordpress.org formatındadır (serlevalar, yuqarıdaki üç mevzuğa ve taşqı hizmetlerge ait FAQ, deñişiklik jurnalı) ve `.wordpress-org/` işaretçiklerni ve afişalarnı ihtiva ete. **Yiberilmedi ve neşir etilmedi**; yiberilmezden evel: `Contributors: alexio` deñerinıñ hakiyqiy bir wordpress.org qullanıcı adı olğanını teşkeriñiz, `Tested up to` deñerini tasdıqlañız ve Plugin Check aletini hakiyqiy bir quruluşta çalıştırıñız.


## Mahremiyet ve ağ

- Çıqışta yalıñız HTTP soruvları: (1) öz mazmunıñızdaki bağlantılarnıñ teşkerilmesi (saifeniñ en çoq 1 MiB'ını endirgen istege köre süşüvni tapuv da ile); (2) istege köre, yalıñız eşleme açıq olsa "Arxivlengen versiyanı tap" tuşuna basqanıñızda `archive.org/wayback/available?url=...`. archive.today / Memento / Buy Me a Coffee bağlantıları, basılğanda brauzeriñiz tarafından açılğan sade bağlantılardır.
- Özü yañartuv, analitika, lisenziya yaki "evge telefon" çağırıvları yoq.
- **User-Agent:** kendiliginden eklenti bir Chrome brauzeri User-Agent'ını yibere (deñiştirilebilgen eşleme), özünü tanıştırğan bir degil; maqsadlar saytıñıznıñ adını bu serlevadan bilmeyler. Settings'te `TradeFreeLinkGuardian/x.y (+site)` şeklinde dürüst bir tanesini qoyabilirsiñiz.
- **404 közetici**, 404'ke yetişken ziyaretçilerniñ soruvlarında çalışa ve kendiliginden soralğan yolnı, Referer serlevasını (bar olsa) ve bir bot/insan işaretini saqlay; IP adreslerini saqlamay. 60 künden soñ siline ve Settings'ten qapatılabile. AB'den ziyaretçileriñiz olsa, mahremiyet siyasetiñizde körsetiñiz.
- Kökten çıqarmaq (Plugins'ten silmek), o yaratqan cedvellerni, eşlemelerni ve vaqtlı malümatnı sile.

## Sıñırlar ve ihtarlar

- Eklenti **hakiyqiy mazmunnı deñiştire** (`post_content`, vidjetler, menüler). Yedek alıñız. Bağlantını çıqarmaq özü keri alınmay; klassik menü ögesi içün çıqarmaq **ögeni daimiy surette sile**.
- "Daimiy yönelterüv" tüzetüvi, bağlantını üçünci taraf saytnıñ yönelterüvi aparğan yerge qayta yaza; o sayt başqasına keçse, bağlantıñız yañı maqsadnı ardından bara. Bu tehlükeni istemesañiz, imkânnı qapatıñız.
- 403 çoq vaqıt bot toqtatuvını añlata, ölü bağlantını degil.
- 1.33.1'den evelki versiyalar, tüzetüvler ile deñiştirilgen yazılarnıñ mazmunından keri qıyşıq çizgilerni silebilir edi; tesir körgen yazılar içün WordPress Revizyalarını (Revisions) qullanıñız.
- Yalıñız kod tahlili ve `php -l` ile sınaldı; bu teşkerüv çerçevesinde WordPress quruluşında çalıştırılmadı.
- Yüzey 8 tilni ihtiva ete (RO, EN, FR, IT, ES, PT, DE, HU), saylayıcıdan saylana (kendiliginden brauzer tilini ardından bara, aksi alde İngilizce; trade-free ilkesine köre saylav saqlanmay).

## Yerli çalıştırmaq

Yığuv yoq. İnkişaf içün: `wp-content/plugins/trade-free-link-guardian/` + yerli bir WordPress nusqası. Baqıñız [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). `.wordpress-org/` papkası WordPress.org katalogı içün işaretçiklerni ve afişalarnı ihtiva ete.

## Tarih / Deñişiklik jurnalı

### 2.0.1 — 2026-10-27
- Yalıñız vesiqalaştırma (eklenti 1.33.1'de qala, tokunılmadı): beyan etilgen uyğunlıq, WP-Cron cedveli, e-posta raporı ve taşqı hizmetler `README` ve `readme.txt` içinde; "Vaziyet" ve "Oflayn" satırları; `CHANGELOG.md`. Evelce: v2.0.0.

### 1.36.4 — 2026-10-23
- Yerli host tapuvı: `localhostile.com` yaki `10.example.com` endi yerli sayılmay (ve "https degil, http" ihtarından da qaçmay); `localhost`, IP adresleri ve `*.local/.internal/.lan` yerli qala.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: tokunuv maqsadları ve eñ az metin büyükligi

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 600.000 tekrarlav, clickjacking'ge qarşı qorçalav.

### 1.36.0 — 2026-10-22
- Web aleti endi hakiqiy oflayn çalışa: hakiyqiy service worker (evel keş, arqada tekrar tasdıqlav), PWA manifesti ve işaretçikler; https ile berilgende quruluvı mümkün. Fayl yine de file:// üzerinden öz başına çalışa.
- Açıqlıq etiketi tüzetildi: demo nümunesi endi yalan taşqı host olıp körünmey (egress endi boş); serviceWorker beyan etildi ve 8 yüzey tili tizildi.

### 1.34.0 — 2026-10-14
- Yedek ve malümat etiketlemesi (fff-kit).

### web 1.33.5 — 12 Küz 2026
- Versiya ve soñki yañartuv tarihı ilovede kösterile (altlıq); eklenti 1.33.1'de qala, tokunılmadı.

### web 1.33.4 — 11 Küz 2026
- Web ilovesi: `htp:/bad` kibi (bir qıyşıq çizgili) yañlış şemalar endi yañlış yazılğan URL olaraq işaretlene; yañı teşkerüvler: `http:example.com` (qıyşıq çizgisiz, `http://example.com`'ğa tüzetüv ile) ve 0–65535 aralığından tış bir port.
- Betikniñ CSP hulasası tekrar esaplandı; eklenti 1.33.1'de qala, tokunılmadı.

### web 1.33.3 — 11 Küz 2026
- Web ilovesi: klaviatura qısqa yolları (metin qutusında Ctrl+Enter yapıştırılğan metinni tahlil ete; "/" diqqatnı netice süzgiçine köçüre), yüzeyde bir ima ile (Romence ve İngilizce); `prefers-reduced-motion` tercihine uya.
- Tüzetildi: başlıqta kösterilgen versiya, ihraçlardaki (JSON'da `version`) ve README'deki versiya endi bir-birine uyğun (1.33.3-web); eklenti 1.33.1'de qala, tokunılmadı.

### web 1.33.2 — 11 Küz 2026
- Web ilovesi: yañı tüzetüv "Yañlış şemanı tüzet" (http// → http://, http:/, http;//, htps://, http:///, çifte şema); "http//bad" bağlantısı endi şemağa tüzetile, amma TLD yoqlığı sebebinden işaretli qala.
- Betikniñ CSP hulasası tekrar esaplandı; web ilovesi versiyası 1.33.2 (eklenti 1.33.1'de qala, tokunılmadı).

## Lisenziya

MIT (baqıñız `LICENSE`).

## Müellif

Alexio — Alexandru-Ionuț Chiuță · bağlantı: alexio@trom.tf · https://trom.tf/

## İngilizce hulasa

Öz serverde saqlanğan bir WordPress bozuq bağlantı teşkericisi ve deterministik bağlantı tüzetici (bir PHP fayli, WordPress 6.5+, PHP 7.4+). Er çıqışta soruv öz mazmunıñızdaki bir bağlantığa bara; yegane istege köre üçünci taraf çağırışı, qol bilen başlatqan bir Wayback Machine soruvıdır. Telemetriya yoq, SaaS yoq. 1.33.1 versiyası, bir vaqıtta çalışqan teşkerici içindeki bir SSRF boşluğını ve mazmunnı qayta yazuvdaki qıyşıq çizgi silüv hatasını tüzete. Hakiyqiy yazı mazmunını tüzete: yedek alıñız.
