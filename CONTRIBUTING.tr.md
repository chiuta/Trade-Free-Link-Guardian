# Trade-Free Link Guardian'a katkıda bulunmak

Bir katkıyı göz önüne aldığınız için teşekkürler. Başlamadan önce bilmeniz gereken birkaç yararlı şey var.

## Tek dosya yapısı — kasıtlıdır, tesadüf değil

Eklentinin tüm kodu tek bir PHP dosyasında, `trade-free-link-guardian.php` içinde durur. Bu anlık bir seçim değil, projenin felsefesidir: „without borders” — derleme adımı yok, kurulacak harici bağımlılık yok, tek bir dosyayı kopyalamak yeterli. Aynı ilke üzerine kurulmuş, tek dosyalı uygulamalardan oluşan daha geniş bir portföyün parçasıdır.

Modern WordPress geliştirme deneyimiyle geliyorsanız (ad alanları, otomatik yükleme, sınıf başına ayrı dosyalar), yapı alışılmadık görünebilir. Kasıtlıdır; büyük bir yeniden düzenlemeyle giderilecek bir teknik borç değildir. Dosyayı birkaç dosyaya bölmeyi öneren bir katkı yalnızca bu gerekçeyle kabul edilmeyecektir — ancak bu yapının *içinde* bir şeyi iyileştiren (yeni bir işlev, bir düzeltme, ek bir test) katkı memnuniyetle karşılanır.

## Dosyada hızlı yön bulma

Dosyanın başında bir içindekiler bölümü („TABLE OF CONTENTS”) vardır — her sınıfın tam bir arama metni vardır (örneğin `SECTION: TFLG_Checker`); bunu herhangi bir düzenleyicide (Ctrl+F / Cmd+F) aratarak doğrudan oraya gidebilirsiniz. Her değişiklikte eskiyecek satır numaraları yerine bu tercih edilir.

On üç sınıf, kısaca:
- `TFLG_Util` — her yerde kullanılan, durumsuz yardımcı işlevler
- `TFLG_DB` — şema ve veritabanına yönelik tüm doğrudan sorgular
- `TFLG_Scanner` — içerikten bağlantıları çıkarır
- `TFLG_Checker` — bir bağlantının canlı olup olmadığına karar veren HTTP isteğini yapar
- `TFLG_Fixer` — altı belirlenimci düzeltme, uygulama/geri alma
- `TFLG_List_Table` — Links ekranının tablosu (yalnızca yönetici)
- `TFLG_Admin` — her yönetici sayfasının HTML'si, menü, CSS/JS
- `TFLG_Ajax` — her `wp_ajax_` uç noktası
- `TFLG_Network_Admin` — ağ düzeyinde görünüm, yalnızca multisite
- `TFLG_Editor_Check` — bir yazı kaydedilirken gösterilen uyarı
- `TFLG_404_Monitor` — edilgen 404 hata günlüğü
- `TFLG_Cron` — isteğe bağlı zamanlanmış tarama
- `TFLG_Plugin` — etkinleştirme, devre dışı bırakma, kaldırma, her şeyi birbirine bağlayan kurucu

## Test — zorunlu, isteğe bağlı değil

Her yeni işlev veya düzeltme testlerle birlikte gelmelidir. Mevcut testler, bağımlılık olarak kurulan klasik PHPUnit ile çalışmaz — gerçek kodu ana dosyadan (metin varsayımlarıyla değil, küme parantezi sayarak) çıkaran ve gerekli WordPress işlevleri için asgari taklitlerle (stub) yalıtılmış olarak çalıştıran bağımsız PHP betikleridir. JavaScript mantığı için gerçek testler Node.js ile çalışır — DOM işlemeye dokunanlar (örneğin Book View içindeki sıralama) yüzeysel olarak taklit edilmiş değil, gerçek bir DOM ortamı için `jsdom` kullanır.

Yalnızca zaten beklediğiniz şeyin olduğunu doğrulayan bir test pek yardımcı olmaz. Bu projedeki en yararlı testler, kolayca yanlış yapılabilen sınır durumunu tam olarak denetleyenlerdir — örneğin bir önizleme işlevinin veritabanına asla yazmadığı veya bir içindekiler tablosunun yeniden sıralamadan sonra gerçek içerikle eşitlenmiş kaldığı.

## Güvenlik — doğrudan doğrulama, varsayım değil

Her yeni SQL sorgusu, dizge enterpolasyonu değil, gerçek parametrelerle `$wpdb->prepare()` kullanmalıdır. Durumu değiştiren her eylem (AJAX, form) hem yetkiyi (`current_user_can`) hem de bir nonce'u denetlemelidir. Bir yöneticiden daha az güvenilir bir kaynaktan gelebilecek her görüntülenen içerik — harici bir sayfanın başlığı, bir ziyaretçinin gönderdiği bir HTTP başlığı — yalnızca girişte temizlenmekle kalmayıp görüntülenirken de kaçışlanmalıdır (escape).

## Telemetri yok, istisna yok

Bu eklentideki hiçbir şey, kullanıcının açık eylemi olmadan harici hizmetlere veri göndermez. Harici bir sunucuya herhangi bir otomatik raporlama biçimi ekleyen bir katkı, ne kadar iyi niyetli olursa olsun, kabul edilmeyecektir.

## Katkı nasıl gönderilir

Projenin, platformun standart SVN akışı kullanılarak WordPress.org'da yayımlanması planlanıyor. Kod katkıları için en kolayı, önerilen değişikliği ve gerekçesini, ilgili testlerle birlikte doğrudan yazara açıkça anlatmaktır (iletişim bilgileri için eklentinin başlığına veya readme.txt dosyasına bakın).
