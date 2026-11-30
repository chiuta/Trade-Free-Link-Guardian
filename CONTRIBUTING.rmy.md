# Te kontribuines ko Trade-Free Link Guardian

Najis tuke kaj gindines jekh kontribucija. Nesave lucrurja so si lačhe te džanes angleder te startines.

## Struktura le jekhutne file-oskiri — kerdi dumneja, na sar jekh kazo

Sa o kod le plugin-oskoro si ando jekh PHP file, `trade-free-link-guardian.php`. Kava na si jekh alavipe katar o momento, si i filozofija le proektosqi: „without borders” — bi build step, bi avrutne dependensiji te instalines, funkcionil samo te kopiines jekh file. Si jekh kotor katar jekh majbari portofolio le single-file aplikacijenqo kerde pe o ista principo.

Te aves le modernone WordPress developmentoskere eksperiencaja (namespace-urja, autoloading, alăg file-urja pe klasa), i struktura šaj te dikhel sar na-normalno. Si kerdi dumneja, na sar jekh technikano dugo so te sasterel pes ke jekh bari refactorizacija. Jekh kontribucija so proponil te phagel o file ande majbut na primil pes samo vaś kava — ali jekh kontribucija so šukarel vareso *ande* kaja struktura (jekh nevi funkcija, jekh sastaripe, jekh majbut test) si lačhi te avel.

## Sigurno orijentacija ando file

Ko starto le file-osko si jekh cuprins („TABLE OF CONTENTS”) — sako klasa si lel jekh čačo text vaś rodipe (sar `SECTION: TFLG_Checker`) so šaj te rodes les (Ctrl+F / Cmd+F) ando sa editor te džas direkto odoj. Si majlačho ando than le rigengere numerurjenqo, so phuranjon pes ko sa paruvipe.

E deš thaj trin klasi, ando ṭhiko:
- `TFLG_Util` — pomoćne funkcije bi state, isteminde sa kaj
- `TFLG_DB` — e schema thaj sa e direkte puchipa ko database
- `TFLG_Scanner` — ankalel linkurja katar o content
- `TFLG_Checker` — kerel o HTTP request so hotarisarel te si jekh link džuvdo
- `TFLG_Fixer` — e šov deterministe sastaripa, aplikisaripe/anulisaripe
- `TFLG_List_Table` — o tabelo le Links ekranosko (samo admin)
- `TFLG_Admin` — o HTML sako admin paginako, o meniu, CSS/JS
- `TFLG_Ajax` — sako `wp_ajax_` endpoint
- `TFLG_Network_Admin` — o view ko rețea nivelo, samo multisite
- `TFLG_Editor_Check` — o avertismento kana pišines jekh post
- `TFLG_404_Monitor` — o pasivo log le 404 greširenqo
- `TFLG_Cron` — o opcionalo planuime scanning
- `TFLG_Plugin` — aktivacija, dezaktivacija, dezinstalacija, o constructor so phandel sa

## Testisaripe — obligatorio, na opcionalo

Sako nevi funkcija vaj sastaripe trebul te avel le testurjenca. E testurja so si ankhi na kerel buti prik o klasikano PHPUnit instaluime sar dependensija — si korkore PHP scripturja so ankalen o čačo kod katar o bari file (le numaripe le acoladenqo, na le assumptions pe text) thaj kerel les izolato, le ṭhikne stub-urjenca vaś e WordPress funkcije so trebuj. Vaś e JavaScript logika, e čačipnaske testurja kerel buti le Node.js — kodola so ćiden pes le DOM manipulacijasa (sar o sortiripe ando Book View) isteminen `jsdom` vaś jekh čačo DOM mediu, na simulime ko pe sa.

Jekh test so samo konfirmil so ašteptines kaj ka kerel pes na ažutil but. E majlačhe testurja ando kava proekto si kodola so kontrolin čačes o kazo so si lokhe te mislines le greša — sar kaj jekh preview funkcija ni kana na pišinel ando database, vaj kaj jekh tabelo le contentosko ačhel sinkronuime le čačipnaske contentosa pala jekh nevo order.

## Sigurnost — direkto kontrolo, na assumptija

Sako nevo SQL puchipe trebul te isteminel `$wpdb->prepare()` le čačipnaske parametrurjenca, na string interpolacija. Sako akcija so paruvel o state (AJAX, formular) trebul te kontrolin vi e kapacitato (`current_user_can`) vi jekh nonce. Sako content so sikavel pes so šaj te avel katar jekh izvor maj tele pačivalo sar jekh administratoro — o titlo jekh avrutne paginako, jekh HTTP header bičhado katar jekh visitor — trebul te avel escapuime kana sikavel pes, na samo curățime ko input.

## Bi telemetrija, bi exceptiji

Khanči ando kava plugin na bičhalel data ko avrutne servisi bi ekspresno akcija le istemalnikoseski. Jekh kontribucija so thol sa forma automatikano raportisaripe ko jekh avrutno server, sar šukar kaj si o kamipe, na primil pes.

## Sar bičhales jekh kontribucija

O proekto ka avel publikuime ko WordPress.org, le standardo SVN flux le platformako. Vaś e kod kontribucije, o majsigo si te sikaves sikavdes o paruvipe so proponines thaj lesko motivo, jekhe le korespondente testurjenca, ko autoro direkto (dikh e kontakto data ando header le plugin-oskoro vaj ando readme.txt).
