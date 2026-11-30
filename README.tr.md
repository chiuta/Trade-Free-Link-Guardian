# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · **Türkçe** · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · [Latina](README.la.md)

**Sürüm:** 2.3.3 · **Son güncelleme:** 22 Kasım 2026

**Durum:** web uygulaması — kararlı; WordPress eklentisi (1.34.0) — deneysel (henüz bağımsız bir test uzmanı tarafından gerçek bir WordPress'te çalıştırılmadı). **Çevrimdışı:** web uygulaması tamamen çevrimdışı çalışır; eklenti sunucunuzda çalışır ve internete yalnızca harici bağlantıları denetlemek için (ve etkinleştirirseniz Wayback sorgusu için) ihtiyaç duyar.

Arayüz dilleri: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **İki varyant:** WordPress eklentisi (`trade-free-link-guardian.php` dosyası) ve tarayıcıda, çevrimdışı, WordPress olmadan çalışan **tek dosyalı bir web uygulaması** (`index.html`): **[Canlı](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — web uygulaması](screenshot.en.png)

## Web uygulaması (`index.html`)

HTML, Markdown, metin, bir WXR dışa aktarımı veya bir site haritası yapıştırır ya da yüklersiniz; karşılığında şunları alırsınız: ayıklanmış ve sınıflandırılmış bağlantılar, çevrimdışı tespit edilen sorunlar (http, izleme parametreleri, www/www'suz, yinelenenler, hatalı biçimlendirilmiş adresler), geri alınabilen deterministik düzeltmeler, düzeltilmiş belge, CSV dışa aktarımı (formül enjeksiyonuna karşı korumalı) ve JSON, ayrıca yazdırılabilir bir rapor. Romence ve İngilizce; klavye kısayolları. Hiçbir ağ isteği yapmaz; izleme, çerez ya da hesap yoktur. Harici bağlantıların yanıt verip vermediğini denetlemez (tarayıcı buna güvenilir biçimde izin vermez) — bunun için eklentiyi kullanın.

![Trade-Free Link Guardian — afiş](.wordpress-org/banner-1544x500.png)

Yazılarda, sayfalarda, menülerde ve widget'larda ölü bağlantıları bulan ve onarılabilen her şeyi deterministik olarak onaran bir WordPress eklentisi — sunucunuzda çalışır, SaaS hesabı ve telemetri yoktur.

## Nedir

Yerel bir bağlantı denetleyicisi. Dahili bağlantılar yapısal olarak (veritabanı ve dosya sistemi), harici olanlar ise sunucunuzun doğrudan bağlantının hedefine gönderdiği bir HTTP isteğiyle denetlenir. Eklenti tek bir PHP dosyasıdır (`trade-free-link-guardian.php`); derleme adımı ve pakete dahil bağımlılık yoktur — "sınırsız" / trade-free felsefesi.

## Özellikler (kodda doğrulanmış)

- Tarama: yazılar, sayfalar ve seçilen herkese açık içerik türleri, klasik ve blok menüler, widget'lar, isteğe bağlı olarak görseller; hem HTML'den hem de blok niteliklerinden ayıklama.
- Denetleme: HEAD, GET `Range: bytes=0-0` yedeğiyle; yönlendirmeler adım adım izlenir (en fazla 5), kalıcı (301/308) ve geçici olanlar ayırt edilir; eşzamanlı denetimler (varsayılan 20); benzersiz bir URL tarama başına yalnızca bir kez denetlenir.
- Otomatik düzeltmeler (her biri Ayarlar'dan açılıp kapatılabilir): `http`→`https`, `www.` değiştirme, kalıcı yönlendirmenin nihai hedefe kadar izlenmesi, yeniden adlandırılmış slug (`_wp_old_slug`), diğer deterministik kalıplar.
- Elle düzeltmeler: URL değiştirme, bağlantıyı kaldırma (metin/görsel korunur), çöp kutusundan geri yükleme, not, yoksayma.
- Geri alma özellikli düzeltme günlüğü (istisna: bağlantı kaldırma otomatik olarak geri alınmaz); hiçbir şeyi değiştirmeyen bir "öneri raporu".
- 404 izleyici ve yerel 301/302/410 yönlendirme kuralları (tam yol eşleşmesi).
- Bildirim e-postalı WP-Cron zamanlaması (kapalı/günlük/haftalık); editörde, ölü olduğu zaten bilinen bağlantılar için bir uyarı.
- CSV dışa aktarımı (formül enjeksiyonuna karşı korumalı), yazdırılabilir uyumluluk raporu, çoklu site.
- İsteğe bağlı, varsayılan olarak kapalı: içerik "kayması" tespiti, Wayback Machine sorgusu, archive.today ve Memento bağlantıları.
- **Simülasyon ve geri alınabilir günlük (2.0.0, web uygulaması):** "Simüle et", bir düzeltme grubunu uygulamadan önce belge belge tam olarak neyi değiştireceğini gösterir; ardından "Farkları göster" değişikliği satır satır listeler, bir belgenin tüm düzeltmelerini veya her bir girdiyi geri alabilirsiniz ve günlük JSON olarak dışa aktarılır. "Yeniden analiz et" artık onay ister (geri alma geçmişini siler).
- **Kapsam:** değişiklikler web uygulamasını ilgilendirir (indirilmiş dosyalar, canlı bir site değil); WordPress eklentisi gerçek bir WordPress'te değiştirilmedi ve test edilmedi, bu yüzden veritabanındaki yazılar için geri alınabilir günlük, kategori başına rapor, yönlendirme zincirleri ve soft-404 tespiti eklenti işi olarak kalıyor.

## Kullanım kılavuzu

1. Klasörü `wp-content/plugins/` içine kopyalayın (veya arşivi **Eklentiler → Yeni Ekle → Yükle** ile kurun) ve etkinleştirin.
2. **Link Guardian → Ayarlar**: içerik türlerini ve hangi otomatik düzeltmelere izin verileceğini seçin.
3. **Link Guardian → Pano → Şimdi tara**.
4. **Bağlantılar** bölümünde "Bozuk" olarak süzün; her satırda: Yeniden denetle, Otomatik düzelt, URL'yi düzenle, Bağlantıyı kaldır, Yoksay.
5. Toplu düzeltmelerden önce öneri raporunu kullanın; sonrasında **Düzeltme günlüğü**nden geri alabilirsiniz.
6. İlk toplu düzeltmelerden önce veritabanının yedeğini alın.

## Uyumluluk, zamanlama ve e-posta raporu (eklenti)

- **Beyan edilen uyumluluk:** WordPress 6.5+ ve PHP 7.4+ (`Requires at least`, `Requires PHP` başlıkları). `Tested up to: 7.1` başlığı bakımcının bir beyanıdır, **doğrulanması gerekir**: eklenti kod analizi ve `php -l` (PHP 8.3.6) ile kontrol edildi, her WordPress/PHP birleşiminde çalıştırılmadı. Yaygın yalnızca-PHP 8 yapıları (`match`, `?->`, enum'lar, `readonly`, öznitelikler) için yapılan hızlı bir aramada hiçbiri bulunmadı; bu, PHP 7.4 uyumluluğunu destekler ama kanıtlamaz. make.wordpress.org'a göre WordPress 7.0 takvimi yayın tarihi olarak 20 Mayıs 2026'yı gösteriyor ve WordPress 7.1, 2 Eylül 2026'ya kadar yayımlanmıştı (7.1.1 takvim yazısı); dolayısıyla `Tested up to: 7.1` yayımlanmış bir sürümü belirtir; eklenti yine de onda çalıştırılmadı (2 Kas 2026'da kontrol edildi).
- **Zamanlama (WP-Cron):** Ayarlar → "Zamanlama ve bildirimler": Kapalı / Günlük / Haftalık (varsayılan Haftalık). Tek bir `tflg_cron_tick` olayı (ilk çalışma kaydetmeden yaklaşık 1 saat sonra), geçiş tamamlanana dek bir dakikalık takip olayıyla küçük parçalar, çakışan tikleri önleyen bir kilit ve ayrıca sağlık geçmişi için günlük bir `tflg_daily_snapshot`. WP-Cron yalnızca site ziyaret aldığında çalışır: sakin sitelerde veya `DISABLE_WP_CRON` ile `wp-cron.php` / `wp cron event run --due-now` komutunu sunucunun zamanlayıcısından tetikleyin.
- **E-posta raporu:** varsayılan olarak açık; **zamanlanmış** bir taramadan sonra bozuk bağlantılar arttıysa, yeni/toplam sayıları ve listeye bir bağlantıyı içeren tek bir düz metin e-postası (`wp_mail()`) yapılandırılmış adrese veya yönetici e-postasına gönderilir. Elle yapılan taramalarda gönderilmez; eklenti 1.34.0'dan beri bozuk URL'lerin en fazla 10'unu da listeler (ardından "... ve N tane daha"); ileti metni bağımsız bir PHP betiğiyle test edildi, ancak `wp_mail()`, WP-Cron ve veritabanı sorgusu gerçek bir WordPress'te **çalıştırılmadı**.
- **WordPress.org dizini:** `readme.txt` wordpress.org biçimindedir (başlıklar, yukarıdaki üç konuyu ve harici hizmetleri içeren SSS, değişiklik günlüğü) ve `.wordpress-org/` simgeleri ve afişleri içerir. **Gönderilmedi ve yayımlanmadı**; göndermeden önce: `Contributors: alexio` değerinin gerçek bir wordpress.org kullanıcı adı olduğunu kontrol edin, `Tested up to` değerini doğrulayın ve Plugin Check aracını gerçek bir kurulumda çalıştırın.


## Gizlilik ve ağ

- Giden tek HTTP istekleri: (1) kendi içeriğinizdeki bağlantıların denetlenmesi (sayfanın en fazla 1 MiB'ını indiren isteğe bağlı kayma tespiti dahil); (2) isteğe bağlı olarak, yalnızca ayar açıksa "Arşivlenmiş sürümü bul"a tıkladığınızda `archive.org/wayback/available?url=...`. archive.today / Memento / Buy Me a Coffee bağlantıları, tıklandığında tarayıcınız tarafından açılan basit bağlantılardır.
- Kendi kendine güncelleme, analitik, lisans veya "eve telefon" çağrıları yoktur.
- **User-Agent:** varsayılan olarak eklenti bir Chrome tarayıcısı User-Agent'ı gönderir (düzenlenebilir ayar), kendini tanıtan bir tane değil; hedefler sitenizin adını bu başlıktan öğrenmez. Ayarlar'da `TradeFreeLinkGuardian/x.y (+site)` biçiminde dürüst bir tane belirleyebilirsiniz.
- **404 izleyici**, 404'e ulaşan ziyaretçilerin istekleri üzerinde çalışır ve varsayılan olarak istenen yolu, Referer başlığını (varsa) ve bir bot/insan göstergesini saklar; IP adreslerini saklamaz. 60 gün sonra silinir ve Ayarlar'dan kapatılabilir. AB'den ziyaretçileriniz varsa gizlilik politikanızda belirtin.
- Kaldırma (Eklentiler'den silme), oluşturduğu tabloları, seçenekleri ve geçici verileri siler.

## Sınırlar ve uyarılar

- Eklenti **gerçek içeriği değiştirir** (`post_content`, widget'lar, menüler). Yedek alın. Bağlantı kaldırma otomatik olarak geri alınmaz; klasik bir menü öğesi için kaldırma **öğeyi kalıcı olarak siler**.
- "Kalıcı yönlendirme" düzeltmesi, bağlantıyı üçüncü taraf bir sitenin yönlendirmesinin götürdüğü yere yeniden yazar; o site başka birine geçtiyse bağlantınız yeni hedefi izler. Bu riski istemiyorsanız seçeneği devre dışı bırakın.
- 403 çoğu zaman bot engellemesi anlamına gelir, ölü bağlantı değil.
- 1.33.1'den önceki sürümler, düzeltmelerle değiştirilen yazıların içeriğinden ters eğik çizgileri silebilirdi; etkilenen yazılar için WordPress Düzeltmeleri'ni (Revisions) kullanın.
- Yalnızca kod analizi ve `php -l` ile test edildi; bu denetim kapsamında bir WordPress kurulumunda çalıştırılmadı.
- Arayüz 8 dil içerir (RO, EN, FR, IT, ES, PT, DE, HU), bir seçiciden seçilir (varsayılan tarayıcı dilini izler, aksi halde İngilizce; trade-free ilkesi gereği seçim saklanmaz).

## Yerelde çalıştırma

Derleme yoktur. Geliştirme için: `wp-content/plugins/trade-free-link-guardian/` + yerel bir WordPress örneği. Bkz. [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). `.wordpress-org/` klasörü WordPress.org dizini için simgeleri ve afişleri içerir.

## Geçmiş / Değişiklik günlüğü

### 2.0.1 — 2026-10-27
- Yalnızca belgelendirme (eklenti 1.33.1'de kalır, dokunulmadı): beyan edilen uyumluluk, WP-Cron zamanlaması, e-posta raporu ve harici hizmetler `README` ve `readme.txt` içinde; "Durum" ve "Çevrimdışı" satırları; `CHANGELOG.md`. Daha önce: v2.0.0.

### 1.36.4 — 2026-10-23
- Yerel ana makine tespiti: `localhostile.com` veya `10.example.com` artık yerel sayılmaz (ve "https değil, http" uyarısından da kaçmaz); `localhost`, IP adresleri ve `*.local/.internal/.lan` yerel kalır.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: dokunma hedefleri ve asgari metin boyutu

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 600.000 yineleme, clickjacking karşıtı koruma.

### 1.36.0 — 2026-10-22
- Web aracı artık gerçekten çevrimdışı çalışıyor: gerçek service worker (önce önbellek, arka planda yeniden doğrulama), PWA manifestosu ve simgeler; https üzerinden sunulduğunda kurulabilir. Dosya yine de file:// üzerinden tek başına çalışır.
- Şeffaflık etiketi düzeltildi: demo örneği artık sahte bir harici ana makine olarak görünmüyor (egress artık boş); serviceWorker beyan edildi ve 8 arayüz dili listelendi.

### 1.34.0 — 2026-10-14
- Yedekleme ve veri etiketleme (fff-kit).

### web 1.33.5 — 12 Ekim 2026
- Sürüm ve son güncelleme tarihi uygulamada gösterilir (altbilgi); eklenti 1.33.1'de kalır, dokunulmadı.

### web 1.33.4 — 11 Ekim 2026
- Web uygulaması: `htp:/bad` gibi (tek eğik çizgili) hatalı şemalar artık hatalı biçimlendirilmiş URL olarak işaretlenir; yeni denetimler: `http:example.com` (eğik çizgisiz, `http://example.com` olarak onarımla) ve 0–65535 aralığı dışındaki bir port.
- Betiğin CSP özeti yeniden hesaplandı; eklenti 1.33.1'de kalır, dokunulmadı.

### web 1.33.3 — 11 Ekim 2026
- Web uygulaması: klavye kısayolları (metin kutusunda Ctrl+Enter yapıştırılan metni analiz eder; "/" odağı sonuç süzgecine taşır), arayüzde bir ipucuyla (Romence ve İngilizce); `prefers-reduced-motion` tercihine uyar.
- Düzeltildi: başlıkta gösterilen sürüm, dışa aktarımlardaki (JSON'da `version`) ve README'deki sürüm artık eşleşiyor (1.33.3-web); eklenti 1.33.1'de kalır, dokunulmadı.

### web 1.33.2 — 11 Ekim 2026
- Web uygulaması: yeni düzeltme "Hatalı şemayı onar" (http// → http://, http:/, http;//, htps://, http:///, çift şema); "http//bad" bağlantısı artık şemaya onarılıyor, ancak TLD eksikliği nedeniyle işaretli kalıyor.
- Betiğin CSP özeti yeniden hesaplandı; web uygulaması sürümü 1.33.2 (eklenti 1.33.1'de kalır, dokunulmadı).

## Lisans

MIT (bkz. `LICENSE`).

## Yazar

Alexio — Alexandru-Ionuț Chiuță · iletişim: alexio@trom.tf · https://trom.tf/

## İngilizce özet

Kendi sunucunuzda barındırılan bir WordPress bozuk bağlantı denetleyicisi ve deterministik bağlantı düzeltici (tek PHP dosyası, WordPress 6.5+, PHP 7.4+). Her giden istek kendi içeriğinizdeki bir bağlantıya gider; tek isteğe bağlı üçüncü taraf çağrısı, elle tetiklediğiniz bir Wayback Machine sorgusudur. Telemetri yok, SaaS yok. 1.33.1 sürümü, eşzamanlı denetleyicideki bir SSRF açığını ve içerik yeniden yazımındaki bir ters eğik çizgi silme hatasını giderir. Gerçek yazı içeriğini düzenler: yedek alın.
