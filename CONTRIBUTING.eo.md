# Kontribui al Trade-Free Link Guardian

Dankon, ke vi pripensas kontribuon. Jen kelkaj utilaj aferoj por scii antaŭ ol vi komencas.

## La strukturo de unu sola dosiero — intenca, ne hazarda

Ĉiu kodo de la kromprogramo troviĝas en unu sola PHP-dosiero, `trade-free-link-guardian.php`. Tio ne estas hazarda elekto, ĝi estas la filozofio de la projekto: „without borders" — sen konstrua paŝo, sen eksteraj dependecoj instalendaj, funkcianta nur per kopio de unu sola dosiero. Ĝi apartenas al pli larĝa portfolio de unudosieraj aplikaĵoj konstruitaj laŭ la sama principo.

Se vi venas kun sperto pri moderna WordPress-programado (nomspacoj, aŭtomata ŝargado, apartaj dosieroj por ĉiu klaso), la strukturo povas ŝajni nekutima. Ĝi estas intenca, ne teknika ŝuldo solvenda per granda refaktorado. Kontribuo, kiu proponas dividi la dosieron en plurajn, ne estos akceptita nur pro tiu kialo — sed kontribuo, kiu plibonigas ion *ene de* ĉi tiu strukturo (nova funkcio, korekto, plia testo), estas bonvena.

## Rapida orientiĝo en la dosiero

Ĉe la komenco de la dosiero ekzistas enhavtabelo („TABLE OF CONTENTS") — ĉiu klaso havas precizan serĉtekston (ekzemple `SECTION: TFLG_Checker`), kiun vi povas serĉi (Ctrl+F / Cmd+F) en ajna redaktilo por rekte atingi ĝin. Preferinde ol liniaj nombroj, kiuj malaktualiĝus ĉe ajna ŝanĝo.

La dek tri klasoj, resume:
- `TFLG_Util` — senstataj helpaj funkcioj, uzataj ĉie
- `TFLG_DB` — la skemo kaj ĉiuj rektaj demandoj al la datumbazo
- `TFLG_Scanner` — ĉerpas ligilojn el la enhavo
- `TFLG_Checker` — faras la HTTP-peton, kiu decidas ĉu ligilo vivas
- `TFLG_Fixer` — la ses determinismaj korektoj, apliko/malfaro
- `TFLG_List_Table` — la tabelo de la ekrano Links (nur administranto)
- `TFLG_Admin` — la HTML de ĉiu administra paĝo, la menuo, CSS/JS
- `TFLG_Ajax` — ĉiu finpunkto `wp_ajax_`
- `TFLG_Network_Admin` — la vido je reta nivelo, nur multisite
- `TFLG_Editor_Check` — la averto ĉe konservo de afiŝo
- `TFLG_404_Monitor` — la pasiva protokolo de 404-eraroj
- `TFLG_Cron` — la laŭvola planita skanado
- `TFLG_Plugin` — aktivigo, malaktivigo, malinstalo, la konstruilo, kiu ligas ĉion

## Testado — deviga, ne laŭvola

Ĉiu nova funkcio aŭ korekto devas esti akompanata de testoj. La ekzistantaj testoj ne rulas per klasika PHPUnit instalita kiel dependeco — ili estas memstaraj PHP-skriptoj, kiuj ĉerpas la realan kodon el la ĉefa dosiero (per kalkulo de krampoj, ne per supozoj pri teksto) kaj rulas ĝin izole, kun minimumaj stub-oj por la bezonataj WordPress-funkcioj. Por la JavaScript-logiko, la realaj testoj rulas per Node.js — tiuj, kiuj tuŝas DOM-manipuladon (ekzemple la ordigo en Book View), uzas `jsdom` por reala DOM-medio, ne supraĵe simulita.

Testo, kiu nur konfirmas tion, kion vi jam atendas, ne multe helpas. La plej utilaj testoj en ĉi tiu projekto estas tiuj, kiuj kontrolas precize la facile erarigan randan kazon — ekzemple, ke antaŭmontra funkcio neniam skribas en la datumbazon, aŭ ke enhavtabelo restas sinkrona kun la reala enhavo post reordigo.

## Sekureco — rekta kontrolo, ne supozo

Ĉiu nova SQL-demando devas uzi `$wpdb->prepare()` kun realaj parametroj, ne ĉenan interpoladon. Ĉiu ago, kiu ŝanĝas staton (AJAX, formularo), devas kontroli kaj la kapablon (`current_user_can`) kaj nonce-on. Ĉiu montrata enhavo, kiu povus veni el fonto malpli fidinda ol administranto — la titolo de ekstera paĝo, HTTP-kapo sendita de vizitanto — devas esti eskapata dum montrado, ne nur purigata ĉe enigo.

## Neniu telemetrio, neniuj esceptoj

Nenio en ĉi tiu kromprogramo sendas datumojn al eksteraj servoj sen eksplicita ago de la uzanto. Kontribuo, kiu aldonas ajnan formon de aŭtomata raportado al ekstera servilo, kiom ajn bonintence, ne estos akceptita.

## Kiel sendi kontribuon

La projekto estos publikigita en WordPress.org, uzante la norman SVN-laborfluon de la platformo. Por kodaj kontribuoj, plej simple estas priskribi klare la proponitan ŝanĝon kaj ĝian kialon, kune kun la respondaj testoj, rekte al la aŭtoro (vidu la kontaktajn datumojn en la kapo de la kromprogramo aŭ en readme.txt).
