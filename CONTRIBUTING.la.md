# Conferre ad Trade-Free Link Guardian

Gratias ago quod contributionem consideras. Aliqua utilia scitu antequam incipias.

## Structura fasciculi unici — consulta, non fortuita

Totus codex plugini in uno fasciculo PHP, `trade-free-link-guardian.php`, manet. Hoc non est electio momentanea, sed philosophia incepti: «without borders» — sine gradu aedificationis, sine dependentiis externis installandis, operans solo uno fasciculo copiato. Pars est portfolii latioris applicationum single-file eodem principio constructarum.

Si cum experientia evolutionis WordPress hodiernae venis (spatia nominum, autoloading, fasciculi separati per classem), structura insolita videri potest. Intentionalis est, non debitum technicum per magnam refactionem solvendum. Contributio quae fasciculum in plures dividere proponit hac sola de causa non accipietur — sed contributio quae aliquid *intra* hanc structuram meliorat (novam functionem, correctionem, probationem additam) grata est.

## Orientatio celeris in fasciculo

In initio fasciculi index est («TABLE OF CONTENTS») — quaeque classis textum quaestionis exactum habet (exempli gratia `SECTION: TFLG_Checker`) quem in quovis editore quaerere potes (Ctrl+F / Cmd+F) ut recta eo pervenias. Praefertur numeris linearum, qui omni mutatione obsolescerent.

Tredecim classes, breviter:
- `TFLG_Util` — functiones auxiliares sine statu, ubique adhibitae
- `TFLG_DB` — schema et omnes interrogationes rectae ad basim datorum
- `TFLG_Scanner` — nexus ex contento extrahit
- `TFLG_Checker` — petitionem HTTP facit quae decernit num nexus vivus sit
- `TFLG_Fixer` — sex correctiones determinatae, applicatio/revocatio
- `TFLG_List_Table` — tabula scraeni Links (solum admin)
- `TFLG_Admin` — HTML cuiusque paginae admin, menu, CSS/JS
- `TFLG_Ajax` — omne punctum finale `wp_ajax_`
- `TFLG_Network_Admin` — species ad gradum retis, solum multisite
- `TFLG_Editor_Check` — monitio in salvatione commentarii
- `TFLG_404_Monitor` — diarium passivum errorum 404
- `TFLG_Cron` — scrutinium programmatum optionale
- `TFLG_Plugin` — activatio, desactivatio, deinstallatio, constructor omnia coniungens

## Probatio — obligatoria, non optionalis

Omnis nova functio vel correctio probationibus comitanda est. Probationes exstantes non per PHPUnit classicum ut dependentia installatum currunt — sunt scripta PHP autonoma quae codicem verum ex fasciculo principali extrahunt (per numerationem brachiorum, non praesuppositiones textus) et eum seorsim currunt, cum stub minimis pro functionibus WordPress necessariis. Pro logica JavaScript, probationes verae cum Node.js currunt — quae manipulationem DOM tangunt (exempli gratia ordinatio in Book View) `jsdom` utuntur pro ambitu DOM vero, non superficialiter simulato.

Probatio quae tantum confirmat id quod iam exspectas eventurum parum iuvat. Probationes utilissimae in hoc incepto sunt quae casum limitem facile erroneum exacte verificant — exempli gratia, functionem praevisionis numquam in basim datorum scribere, vel tabulam contentorum cum contento vero post reordinationem synchronizatam manere.

## Securitas — verificatio recta, non praesuppositio

Omnis nova interrogatio SQL `$wpdb->prepare()` cum parametris veris uti debet, non interpolatione catenarum. Omnis actio quae statum mutat (AJAX, formula) tam capacitatem (`current_user_can`) quam nonce verificare debet. Omne contentum ostensum quod ex fonte minus fido quam administratore venire potest — titulus paginae externae, caput HTTP a visitatore missum — in ostensione escapari debet, non solum in introitu purgari.

## Sine telemetria, sine exceptionibus

Nihil in hoc plugino data ad officia externa mittit sine actione expressa usoris. Contributio quae ullam formam relationis automaticae ad servatorem externum addit, quamvis bono animo, non accipietur.

## Quomodo contributionem mittas

Inceptum in WordPress.org publicandum est, fluxu SVN norma suggestus utens. Pro contributionibus codicis, simplicissimum est mutationem propositam et eius causam clare describere, cum probationibus congruentibus, ad auctorem recta (vide notitias contactus in capite plugini vel in readme.txt).
