# Trade-Free Link Guardian

[English](README.md) · [Română](README.ro.md) · [Français](README.fr.md) · [Italiano](README.it.md) · [Español](README.es.md) · [Português](README.pt.md) · [Deutsch](README.de.md) · [Magyar](README.hu.md) · [Українська](README.uk.md) · [Romani čhib](README.rmy.md) · [Türkçe](README.tr.md) · [Qırımtatarca](README.crh.md) · [Русский](README.ru.md) · [Српски](README.sr.md) · [Slovenčina](README.sk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Ελληνικά](README.el.md) · [ייִדיש](README.yi.md) · [Čeština](README.cs.md) · [Polski](README.pl.md) · [Հայերեն](README.hy.md) · [Русиньскый язык](README.rue.md) · [Shqip](README.sq.md) · [Македонски](README.mk.md) · [Esperanto](README.eo.md) · **Latina**

**Versio:** 2.3.3 · **Ultima renovatio:** 2026-11-22

**Status:** applicatio interretialis — stabilis; additamentum WordPress (1.34.0) — experimentale (nondum in vero WordPress ab examinatore independenti probatum). **Sine nexu:** applicatio interretialis omnino sine nexu operatur; additamentum in servitore tuo operatur et interrete eget tantum ad nexus externos probandos (et, si id activaveris, ad inquisitionem Wayback).

Linguae interfaciei: **Română, English, Français, Italiano, Español, Português (PT), Deutsch, Magyar**

> **Duae variantes:** additamentum WordPress (fasciculus `trade-free-link-guardian.php`) et **applicatio interretialis in uno fasciculo** (`index.html`) quae in navigatro, sine nexu, sine WordPress operatur: **[In vivo](https://chiuta.github.io/Trade-Free-Link-Guardian/)**.

![Trade-Free Link Guardian — applicatio interretialis](screenshot.en.png)

## Applicatio interretialis (`index.html`)

HTML, Markdown, textum, exportationem WXR vel tabulam situs inseris aut imponis et accipis: nexus extractos et classificatos, problemata sine nexu detecta (http, parametra vestigandi, www/sine www, duplicata, inscriptiones deformatas), correctiones deterministicas cum facultate retractandi, documentum correctum, exportationem CSV (cum tutela contra iniectionem formularum) et JSON, necnon relationem imprimibilem. Lingua Romanica et Anglica; compendia claviaturae. Nullas petitiones retis facit et vestigationem, crustula, rationes non habet. Num nexus externi respondeant non probat (navigatrum hoc certo non permittit) — ad id additamento utere.

![Trade-Free Link Guardian — vexillum](.wordpress-org/banner-1544x500.png)

Additamentum WordPress quod nexus mortuos in articulis, paginis, tabulis electionum et instrumentis invenit et quidquid reparari potest deterministice reparat — in servitore tuo operatur, sine ratione SaaS et sine telemetria.

## Quid sit

Probator nexuum localis. Nexus interni structurae ratione probantur (basis datorum et systema fasciculorum), externi per petitionem HTTP quam servitor tuus directe ad destinationem nexus mittit. Additamentum est unus fasciculus PHP (`trade-free-link-guardian.php`), sine gradu aedificandi et sine dependentiis inclusis — philosophia "sine finibus" / trade-free.

## Facultates (in codice probatae)

- Perscrutatio: articuli, paginae et genera contentus publici electa, tabulae electionum classicae et in frusta divisae, instrumenta, optione imagines; extractio et ex HTML et ex attributis frustorum.
- Probatio: HEAD cum subsidio GET `Range: bytes=0-0`; redirectiones gradatim sequuntur (max. 5), perpetuas (301/308) a temporariis distinguendo; probationes simultaneae (praedefinite 20); URL unicus semel tantum per perscrutationem probatur.
- Correctiones automaticae (singulae in Optionibus activari/dezactivari possunt): `http`→`https`, mutatio `www.`, redirectio perpetua ad ultimam destinationem secuta, slug renominatum (`_wp_old_slug`), alia exempla deterministica.
- Correctiones manuales: substitutio URL, remotio nexus (textus/imago manet), restitutio ex cista, nota, neglectio.
- Acta correctionum cum retractatione (exceptio: remotio nexus non automatice retractatur); "relatio propositionum" quae nihil mutat.
- Monitor 404 et regulae redirectionis locales 301/302/410 (congruentia exacta viae).
- Ordinatio temporis per WP-Cron (inactiva/cotidiana/hebdomadalis) cum epistula electronica nuntiante; monitum in editore de nexibus iam mortuis cognitis.
- Exportatio CSV (cum tutela contra iniectionem formularum), relatio conformitatis imprimibilis, multisite.
- Optionalia, praedefinite inactiva: detectio "derivationis" contentus, inquisitio in Wayback Machine, nexus ad archive.today et Memento.
- **Simulatio et diarium reversibile (2.0.0, applicatio interretialis):** "Simula" ostendit, documentum post documentum, quid exacte series correctionum mutatura sit antequam eam applices; postea "Ostende differentias" mutationem versum per versum enumerat, omnes correctiones unius documenti vel singula acta retractare potes, et diarium ut JSON exportatur. "Rursus analysa" nunc confirmationem petit (historiam retractandi delet).
- **Ambitus:** mutationes ad applicationem interretialem pertinent (fasciculi deportati, non situs vivus); additamentum WordPress neque mutatum neque in vero WordPress probatum est, itaque diarium reversibile in articulis basis datorum, relatio per categorias, catenae redirectionum et detectio soft-404 opus additamenti manent.

## Instructiones usus

1. Fasciculum in `wp-content/plugins/` exscribe (aut tabulinum instrue per **Plugins → Add New → Upload**) et activa.
2. **Link Guardian → Settings**: elige genera contentus et quae correctiones automaticae permittantur.
3. **Link Guardian → Dashboard → Scan now**.
4. In **Links**, per "Broken" filtra; in singulis versibus: Re-check, Auto-fix, Edit URL, Remove link, Ignore.
5. Ante correctiones multiplices, relatione propositionum utere; postea ex **Fix log** retractare potes.
6. Basis datorum exemplar tutum fac ante primas correctiones multiplices.

## Compatibilitas, ordinatio temporis et relatio per epistulam electronicam (additamentum)

- **Compatibilitas declarata:** WordPress 6.5+ et PHP 7.4+ (capita `Requires at least`, `Requires PHP`). Caput `Tested up to: 7.1` declaratio curatoris est, **verificanda**: additamentum analysi codicis et `php -l` (PHP 8.3.6) probatum est, non in omni compositione WordPress/PHP exsecutum. Quaestio celeris constructionum PHP 8 tantum communium (`match`, `?->`, enum, `readonly`, attributa) nullam invenit, quod compatibilitatem cum PHP 7.4 adiuvat sed non demonstrat. Secundum make.wordpress.org, tabula temporum WordPress 7.0 diem 20 Maii 2026 ut diem editionis nominat, et WordPress 7.1 iam ante diem 2 Septembris 2026 editum erat (nuntius tabulae 7.1.1), itaque `Tested up to: 7.1` versionem editam nominat; additamentum tamen in ea nondum exsecutum est (probatum die 2 Novembris 2026).
- **Ordinatio temporis (WP-Cron):** Settings → "Schedule & notifications": Off / Daily / Weekly (praedefinite Weekly). Unus eventus `tflg_cron_tick` (prima exsecutio ≈ una hora post conservationem), partes parvae cum eventu sequenti post unam minutam donec transitus finiatur, obex contra ictus superpositos, praeterea `tflg_daily_snapshot` cotidianus pro historia valetudinis. WP-Cron tantum operatur cum situs visitatores accipit: in situbus quietis vel cum `DISABLE_WP_CRON`, `wp-cron.php` / `wp cron event run --due-now` ex ordinatore servitoris incipe.
- **Relatio per epistulam electronicam:** praedefinite activa; post perscrutationem **ordinatam**, si nexus fracti creverunt, una epistula electronica textus simplicis (`wp_mail()`) cum numeris novis/totis et nexu ad indicem ad inscriptionem configuratam vel ad inscriptionem administratoris mittitur. Non mittitur pro perscrutationibus manualibus; ab additamento 1.34.0 etiam usque ad 10 ex URL fractis enumerat (deinde "... et N alii"); textus nuntii scripto PHP separato probatus est, sed `wp_mail()`, WP-Cron et quaestio basis datorum in vero WordPress **non** exsecuta sunt.
- **Index WordPress.org:** `readme.txt` in forma wordpress.org est (capita, FAQ cum tribus argumentis supra et servitiis externis, acta mutationum) et `.wordpress-org/` icones et vexilla continet. **Non submissum nec publicatum**; ante submissionem: verifica `Contributors: alexio` verum nomen usoris wordpress.org esse, `Tested up to` verifica et instrumentum Plugin Check in vera instructione exsequere.


## Secretum et rete

- Solae petitiones HTTP exeuntes: (1) probatio nexuum in contentu tuo proprio (inclusa derivatione optionali, quae maxime 1 MiB paginae deportat); (2) optione, `archive.org/wayback/available?url=...` cum "Find archived version" premis, tantum si optio activa est. Nexus ad archive.today / Memento / Buy Me a Coffee nexus simplices sunt quos navigatrum tuum ad ictum aperit.
- Nullae sui renovationes, analyses, licentiae vel vocationes "phone-home" sunt.
- **User-Agent:** praedefinite additamentum User-Agent navigatri Chrome mittit (optio mutabilis), non eum qui ipsum agnoscat; destinationes nomen situs tui ex capite non cognoscunt. In Optionibus honestum, formae `TradeFreeLinkGuardian/x.y (+site)`, constituere potes.
- **Monitor 404** in petitionibus visitatorum qui ad 404 perveniunt operatur et, praedefinite, viam petitam, caput Referer (si adest) et indicem bot/homo servat; inscriptiones IP non servat. Post 60 dies delentur et in Optionibus dezactivari potest. Si visitatores in UE habes, id in consilio secreti tui commemora.
- Desinstallatio (deletio ex Plugins) tabulas, optiones et transientia quae creavit removet.

## Fines et monita

- Additamentum **contentum verum mutat** (`post_content`, instrumenta, tabulae electionum). Exemplaria tuta fac. Remotio nexus non automatice retractatur; pro elemento tabulae classicae remotio **elementum in perpetuum delet**.
- Correctio "redirectio perpetua" nexum ad id quo redirectio situs tertii ducit rescribit; si ille situs ab alio occupatus est, nexus tuus novam destinationem sequitur. Optionem dezactiva si hoc periculum non vis.
- 403 saepe significat impedimentum automatorum, non nexum mortuum.
- Versiones ante 1.33.1 lineas obliquas inversas ex contentu articulorum per correctiones mutatorum delere poterant; pro articulis affectis Revisionibus WordPress utere.
- Solum per analysin codicis et `php -l` probatum; in instructione WordPress in hac recognitione exsecutum non est.
- Interfacies 8 linguas habet (RO, EN, FR, IT, ES, PT, DE, HU), ex electore eligendas (praedefinitum linguam navigatri sequitur, alioquin Anglicam; electio non servatur, secundum principium trade-free).

## Exsecutio localis

Aedificatio non est. Ad evolutionem: `wp-content/plugins/trade-free-link-guardian/` + instantia WordPress localis. Vide [`CONTRIBUTING.en.md`](CONTRIBUTING.en.md). Fasciculus `.wordpress-org/` icones et vexilla pro indice WordPress.org continet.

## Historia / Acta mutationum

### 2.0.1 — 2026-10-27
- Documentatio tantum (additamentum in 1.33.1 manet, intactum): compatibilitas declarata, ordinatio temporis WP-Cron, relatio per epistulam electronicam et servitia externa in `README` et `readme.txt`; versus "Status" et "Offline"; `CHANGELOG.md`. Antea: v2.0.0.

### 1.36.4 — 2026-10-23
- Detectio hospitis localis: `localhostile.com` vel `10.example.com` non iam ut locales tractantur (et monitum "http, non https" non iam effugiunt); `localhost`, inscriptiones IP et `*.local/.internal/.lan` locales manent.

### 1.36.2 — 2026-10-22
- fff-kit 1.1.4: areae tactus et magnitudo textus minima

### 1.36.1 — 2026-10-22
- fff-kit 1.1.2: PBKDF2 cum 600 000 iterationibus, tutela contra clickjacking.

### 1.36.0 — 2026-10-22
- Instrumentum interretiale nunc vere sine nexu operatur: verus service worker (cache-first cum revalidatione in tergo), manifestum PWA et icones; institui potest cum per https praebetur. Fasciculus adhuc per se ex file:// operatur.
- Titulus perspicuitatis correctus: exemplum demonstrativum non iam ut falsus hospes externus apparet (egress nunc vacuum est); serviceWorker declaratur et 8 linguae interfaciei enumerantur.

### 1.34.0 — 2026-10-14
- Exemplar tutum et notatio datorum (fff-kit).

### web 1.33.5 — 12 Octobris 2026
- Versio et dies ultimae renovationis in applicatione monstrantur (pes paginae); additamentum in 1.33.1 manet, intactum.

### web 1.33.4 — 11 Octobris 2026
- Applicatio interretialis: schemata falsa ut `htp:/bad` (cum una linea obliqua) nunc ut URL deformatus notantur; probationes novae: `http:example.com` (sine lineis obliquis, cum reparatione in `http://example.com`) et porta extra fines 0–65535.
- Cryptogramma CSP scripti denuo computatum est; additamentum in 1.33.1 manet, intactum.

### web 1.33.3 — 11 Octobris 2026
- Applicatio interretialis: compendia claviaturae (Ctrl+Enter in area textus textum insertum analysat; "/" focum ad colum eventuum movet), cum indicio in interfacie (Romanice et Anglice); `prefers-reduced-motion` observat.
- Correctum: versio in capite monstrata, ea in exportationibus (`version` in JSON) et ea in README nunc congruunt (1.33.3-web); additamentum in 1.33.1 manet, intactum.

### web 1.33.2 — 11 Octobris 2026
- Applicatio interretialis: nova correctio "Repara schema deformatum" (http// → http://, http:/, http;//, htps://, http:///, schema duplex); nexus "http//bad" nunc ad schema reparatur, quamvis ut sine TLD notatus maneat.
- Cryptogramma CSP scripti denuo computatum est; versio applicationis interretialis 1.33.2 (additamentum in 1.33.1 manet, intactum).

## Licentia

MIT (vide `LICENSE`).

## Auctor

Alexio — Alexandru-Ionuț Chiuță · contactus: alexio@trom.tf · https://trom.tf/

## Summarium Anglicum

Probator nexuum fractorum WordPress sui hospitii et corrector nexuum deterministicus (unus fasciculus PHP, WordPress 6.5+, PHP 7.4+). Omnis petitio exiens ad nexum in contentu tuo proprio it; sola vocatio tertiae partis optionalis est inquisitio Wayback Machine quam manu incipis. Nulla telemetria, nullum SaaS. Versio 1.33.1 lacunam SSRF in probatore simultaneo et errorem delendi lineas obliquas inversas in contentu rescribendo corrigit. Contentum verum articulorum mutat: exemplaria tuta serva.
