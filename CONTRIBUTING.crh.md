# Trade-Free Link Guardian'ğa hisse qoşuv

Hisse qoşmağa baqqanıñız içün rahmet. Başlamazdan evel bilmek faydalı bir qaç şey.

## Bir dosyeli yapı — qasıtlı, tasadüfiy degil

Plugin'niñ cümle kodı bir PHP dosyesinde, `trade-free-link-guardian.php` içinde. Bu bir andaki saylav degil, proyektniñ felsefesidir: „without borders" — build adımı yoq, qurulacaq tışqı bağlılıq yoq, yalıñız bir dosyeni köçürip çalışa. Bu, aynı prinsip üzerine qurulğan single-file ilâvelerniñ daha keniş portfeliniñ bir parçasıdır.

Eger zemaneviy WordPress yapıcılığı tecribesi ile kelseñiz (namespace'ler, autoloading, er sınıf içün ayrı dosyeler), yapı adetsiz körüne bile. O qasıtlıdır, büyük refaktor ile tüzetilecek teknik borç degil. Dosyeni birneçege bölmege teklif etken bir hisse yalıñız bu sebepten qabul etilmey — amma bu yapınıñ *içinde* bir şeyni yahşılatqan hisse (yañı funktsiya, tüzetme, qoşumça sınav) hoş keldi.

## Dosyede tez yönelüv

Dosyeniñ başında bir mündericeler cedveli bar („TABLE OF CONTENTS") — er sınıfnıñ ara bilgen tam bir metni bar (meselâ `SECTION: TFLG_Checker`), onı er hangi redaktorda (Ctrl+F / Cmd+F) arap doğrudan oraya barmaq mümkün. Satır nomerlerine nisbeten tercih etilgen, çünki olar er özgerişte eskirler.

On üç sınıf, qısqaca:
- `TFLG_Util` — er yerde qullanılğan, alsız yardımcı funktsiyalar
- `TFLG_DB` — şema ve malümat bazasına doğrudan cümle soruvlar
- `TFLG_Scanner` — mündericeden bağlantılarnı çıqara
- `TFLG_Checker` — bağlantınıñ tirilik halını qarar etken HTTP soruvını yapa
- `TFLG_Fixer` — altı belgili tüzetme, tatbiq etüv/bozuv
- `TFLG_List_Table` — Links ekranınıñ cedveli (yalıñız admin)
- `TFLG_Admin` — er admin saifesiniñ HTML'i, menü, CSS/JS
- `TFLG_Ajax` — er `wp_ajax_` ahır noqtası
- `TFLG_Network_Admin` — tarmaq derecesindeki körüniş, yalıñız multisite
- `TFLG_Editor_Check` — yazını saqlağanda ihtar
- `TFLG_404_Monitor` — passiv 404 hata jurnalı
- `TFLG_Cron` — ihtiyariy rejalaştırılğan tarama
- `TFLG_Plugin` — aktivatsiya, öçürüv, silüv, er şeyni bağlağan konstruktor

## Sınav — mecburiy, ihtiyariy degil

Er yañı funktsiya yaki tüzetme sınavlar ile bile kelmeli. Bar olğan sınavlar bağlılıq olaraq qurulğan adetiy PHPUnit vasıtasile çalışmay — olar baş dosyeden aqiqiy kodnı (metin farazları ile degil, ağzalarnı sayıp) çıqarğan ve onı kerekli WordPress funktsiyaları içün eñ az stub'lar ile ayrı çalıştırğan müstaqil PHP skriptleridir. JavaScript mantığı içün aqiqiy sınavlar Node.js ile çalışa — DOM manipulyatsiyasına tuqunğanlar (meselâ Book View'daki tizüv) yüzeyiy taqlit degil, aqiqiy DOM muhiti içün `jsdom` qullana.

Yalıñız evelden beklengen şeyni tasdıqlağan sınav bir çoq yardım etmey. Bu proyektniñ eñ faydalı sınavları añlaşılması qolay yañlış olğan sıñır alını tekşergenlerdir — meselâ, ögdenlemek funktsiyasınıñ malümat bazasına asla yazmağanını, yaki mündericeler cedvelniñ yañıdan tizilgenden soñ aqiqiy münderice ile sinhron qalğanını.

## Emniyet — doğrudan tekşerüv, farazlıq degil

Er yañı SQL soruvı `$wpdb->prepare()` ni aqiqiy parametrler ile qullanmalı, satır interpolyatsiyası ile degil. Alnı özgertken er areket (AJAX, forma) hem qabiliyetni (`current_user_can`), hem nonce'nı tekşermeli. Adminden az ışanılğan çeşmeden kele bilgen er körsetilgen münderice — tışqı saifeniñ başlığı, ziyaretçi yibergen HTTP başlığı — kirüvde yalıñız temizlenmey, körsetilgende escape etilmeli.

## Telemetriya yoq, istisnalar yoq

Bu plugin'den er hangi şey qullanıcınıñ açıq areketisiz tışqı hızmetlerge malümat yibermey. Tışqı serverge er türlü avtomatik rapor qoşqan hisse, ne qadar yahşı niyetli olsa da, qabul etilmey.

## Hisseni nasıl yibermek

Proyekt WordPress.org'da, platformanıñ standart SVN aqımı ile neşir etilecek. Kod hisseleri içün eñ oñaylısı, teklif etilgen özgerişni ve onıñ sebebini aydın añlatıp, kerekli sınavlar ile bile, doğrudan müellifke yibermektir (alâqa malümatı plugin başlığında yaki readme.txt içinde).
