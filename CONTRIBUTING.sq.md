# Kontribut te Trade-Free Link Guardian

Faleminderit që po mendoni një kontribut. Disa gjëra të dobishme për t'i ditur përpara se të filloni.

## Struktura me një skedar të vetëm — e qëllimshme, jo e rastësishme

I gjithë kodi i shtojcës qëndron në një skedar të vetëm PHP, `trade-free-link-guardian.php`. Kjo nuk është zgjedhje e çastit, është filozofia e projektit: „without borders" — pa hap ndërtimi, pa varësi të jashtme për t'u instaluar, funksional vetëm duke kopjuar një skedar të vetëm. Është pjesë e një portofoli më të gjerë aplikacionesh single-file të ndërtuara mbi të njëjtin parim.

Nëse vini me përvojë moderne zhvillimi WordPress (namespace-e, autoloading, skedarë të veçantë për klasë), struktura mund të duket e pazakontë. Është e qëllimshme, jo një borxh teknik për t'u zgjidhur me një refaktorim të madh. Një kontribut që propozon ndarjen e skedarit në disa nuk do të pranohet vetëm për këtë arsye — por një kontribut që përmirëson diçka *brenda* kësaj strukture (një funksion i ri, një korrigjim, një test shtesë) është i mirëpritur.

## Orientim i shpejtë në skedar

Në fillim të skedarit ka një përmbajtje („TABLE OF CONTENTS") — çdo klasë ka një tekst të saktë kërkimi (për shembull `SECTION: TFLG_Checker`) që mund ta kërkoni (Ctrl+F / Cmd+F) në çdo redaktues për të arritur drejtpërdrejt aty. Preferohet në vend të numrave të rreshtave, që do të vjetroheshin me çdo ndryshim.

Trembëdhjetë klasat, shkurt:
- `TFLG_Util` — funksione ndihmëse pa gjendje, të përdorura kudo
- `TFLG_DB` — skema dhe të gjitha pyetjet e drejtpërdrejta drejt bazës së të dhënave
- `TFLG_Scanner` — nxjerr lidhje nga përmbajtja
- `TFLG_Checker` — bën kërkesën HTTP që vendos nëse një lidhje është e gjallë
- `TFLG_Fixer` — gjashtë korrigjimet deterministe, zbatim/anulim
- `TFLG_List_Table` — tabela e ekranit Links (vetëm admin)
- `TFLG_Admin` — HTML-ja e çdo faqeje admin, menyja, CSS/JS
- `TFLG_Ajax` — çdo pikë fundore `wp_ajax_`
- `TFLG_Network_Admin` — pamja në nivel rrjeti, vetëm multisite
- `TFLG_Editor_Check` — paralajmërimi gjatë ruajtjes së një postimi
- `TFLG_404_Monitor` — regjistri pasiv i gabimeve 404
- `TFLG_Cron` — skanimi i programuar opsional
- `TFLG_Plugin` — aktivizim, çaktivizim, çinstalim, konstruktori që lidh gjithçka

## Testimi — i detyrueshëm, jo opsional

Çdo funksion i ri ose korrigjim duhet shoqëruar me teste. Testet ekzistuese nuk ekzekutohen përmes PHPUnit klasik të instaluar si varësi — janë skripte PHP autonome që nxjerrin kodin real nga skedari kryesor (duke numëruar kllapa, jo duke supozuar tekst) dhe e ekzekutojnë të izoluar, me stub-e minimale për funksionet e nevojshme të WordPress. Për logjikën JavaScript, testet reale ekzekutohen me Node.js — ato që prekin manipulimin e DOM (për shembull renditja në Book View) përdorin `jsdom` për një mjedis real DOM, jo të simuluar sipërfaqësisht.

Një test që vetëm konfirmon çfarë pritni të ndodhë nuk ndihmon shumë. Testet më të dobishme në këtë projekt janë ato që verifikojnë saktësisht rastin kufitar të lehtë për t'u gabuar — për shembull, që një funksion paraparjeje nuk shkruan kurrë në bazën e të dhënave, ose që një tabelë përmbajtjeje mbetet e sinkronizuar me përmbajtjen reale pas një riorganizimi.

## Siguria — verifikim i drejtpërdrejtë, jo supozim

Çdo pyetje e re SQL duhet të përdorë `$wpdb->prepare()` me parametra realë, jo interpolim vargjesh. Çdo veprim që ndryshon gjendjen (AJAX, formular) duhet të verifikojë si aftësinë (`current_user_can`) ashtu edhe një nonce. Çdo përmbajtje e shfaqur që mund të vijë nga një burim më pak i besueshëm se një administrator — titulli i një faqeje të jashtme, një header HTTP i dërguar nga një vizitor — duhet të escape-ohet gjatë shfaqjes, jo vetëm të pastrohet gjatë hyrjes.

## Pa telemetri, pa përjashtime

Asgjë në këtë shtojcë nuk dërgon të dhëna te shërbime të jashtme pa veprimin e qartë të përdoruesit. Një kontribut që shton çfarëdo forme raportimi automatik te një server i jashtëm, sado me qëllim të mirë, nuk do të pranohet.

## Si e dërgoni një kontribut

Projekti do të publikohet në WordPress.org, duke përdorur rrjedhën standarde SVN të platformës. Për kontributet e kodit, më e thjeshta është ta përshkruani qartë ndryshimin e propozuar dhe arsyen e tij, bashkë me testet përkatëse, drejtpërdrejt autorit (shihni të dhënat e kontaktit në kokën e shtojcës ose në readme.txt).
