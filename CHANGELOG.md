# Jurnal de modificări

Format SemVer (MAJOR.MINOR.PATCH). Versiunea de aici este a aplicației web / depozitului; pluginul WordPress are versiune proprie (1.33.1) în `readme.txt`.

## 2.4.2 — 2026-12-27

- Plugin: Undo/a doua editare modifică real conținutul; Unlink nu mai reserializează articolul
- Web: entități în href, CSV cu „;”, date serializate PHP în WXR
- fff-kit 1.8.5: bara de zoom nu mai acoperă controale; anularea importului și sincronizarea nu mai pierd date.

## 2.4.1 — 2026-12-27

- «Șterge datele aplicației» golește acum și istoricul (instantaneele locale): la ștergerea cu reîncărcare, datele șterse rămâneau în „mașina timpului” (fff-kit 1.8.4). Dacă ai șters datele înainte de această versiune, apasă butonul încă o dată.

## 2.4.0 — 2026-12-26

- Actualizare automată v2: bara „Este disponibilă o versiune nouă” apare în cele 8 limbi ale interfeței, versiunea nouă se caută la deschidere și la revenirea în filă, iar orice republicare a paginii (nu doar schimbarea numărului de versiune) e detectată; pagina se reîncarcă doar după „Actualizează”.

## 2.3.5 — 2026-12-13

- Reparat: pagina aplicației web nu mai pornea. După modificarea textului de licență din scriptul principal, hash-ul lui SHA-256 nu mai fusese recalculat în Content-Security-Policy, așa că browserul bloca tot scriptul aplicației. Hash-ul a fost recalculat (`fixcsp`); verificat în Chrome headless: fără încălcări CSP, fără erori în consolă.
- Plugin 1.34.1 (securitate): jurnalul 404, alimentat de orice vizitator anonim, are acum plafon — cel mult 5000 de căi distincte (filtrul `tflg_404_log_max_rows`) și cel mult 2000 de caractere pe cale. Înainte, cereri către multe adrese inexistente diferite adăugau câte un rând la fiecare cerere, timp de 60 de zile, și puteau umple baza de date a site-ului. Test nou: `tests/log404.test.php` (obiect `$wpdb` fals; nerulat pe un WordPress real).

## 2.3.4 — 2026-11-30

fff-kit 1.8.2 + fff-texturi 1.2.0: bara de distribuire strânsă implicit pe orice ecran; «Buy Me a Coffee» apare după câteva minute de utilizare activă, fără să acopere alte elemente; contrast garantat (WCAG) pentru textul de pe texturile fractale.

## 2.3.3 — 2026-11-20

- fff-kit 1.8.1: când `localStorage`/`sessionStorage` aruncă sau lipsesc (cookie-uri și date de site blocate, WebView fără stocare, `<iframe sandbox>`), kitul pune în loc o stocare în memorie, iar pagina pornește în loc să se oprească; datele nu se păstrează după închiderea paginii
- fff-kit 1.8.1: ghidajul care mărește controalele mici la 44 px măsoară acum și lățimea corpului paginii și a părintelui, deci un rând de butoane nu mai poate ieși din ecran (grupul rămâne neatins când mărirea l-ar depăși)

## 2.3.2 — 2026-11-17

- Compatibilitate cu browsere mai vechi (Chrome/Edge 55+, Firefox 52+, Safari 10.1+/iOS 10.3+): kitul 1.8.0 aduce stratul de compatibilitate (rezerve pentru API-urile care lipsesc în motoarele vechi), iar sintaxa JavaScript mai nouă decât ES2017 a fost înlocuită cu forme echivalente acolo unde exista; expresiile regulate noi și `import()` trec prin rezerve. Fără modificări de funcționalitate intenționate. Verificat cu parser ES2017 și într-un motor vechi simulat, nu pe dispozitive reale.

## 2.3.1 — 2026-11-15

- Nou: butoane de distribuire pe rețele sociale (vertical, pe marginea din stânga; fără scripturi externe, doar linkuri deschise la clic); bara de zoom cu lupă și „potrivire ecran” revine pe marginea din dreapta, centrată pe verticală; corectat afișarea suprapusă la zoom mare (panourile cu înălțimi în vh/vw nu mai ies din ecran).

## 2.3.0 — 2026-11-15

- Nou: accesibilitate pe toate ecranele — butonul „Aa” (mărimea textului, contrast ridicat, fără animații, text lizibil, linkuri subliniate, citire cu voce), săgeata „Înapoi sus” și „Sari la conținut”; fereastra se potrivește mereu ecranului; zoom-ul cu lupă și „potrivire ecran” stau acum pe marginea din stânga (fff-kit 1.6.0).

## 2.2.8 — 2026-11-15

- Nou: texturi fractale hiper-detaliate (fff-texturi 1.1.2) — fundalul și suprafețele mari (carduri, panouri, antete, butoane; filele și dialogurile ascunse la încărcare, când se deschid) primesc un material generat local (WebGL2, fără rețea și fără imagini), care se repetă fără cusătură; culorile aplicației rămân ale ei. Se oprește din dialogul „Transparență” sau cu `?notex=1`.

## 2.2.1 — 2026-11-02 (reîmprospătare kit)

- Nou (kit): **Sincronizare între dispozitive** (`FFF.sync`) — în dialogul «Transparență» (clic pe versiune → Copie de siguranță): conectezi două dispozitive direct (WebRTC, cod/QR, fără server și fără cont) și își schimbă datele aplicației; cea mai recentă valoare câștigă, secretele (chei API, parole) nu se trimit, ștergerile nu se propagă. Aplicarea trece prin importul kitului (confirmare, chei permise, rollback).
- Nou (kit): **Istoric local — «mașina timpului»** (`FFF.history`) — instantanee automate ale datelor (IndexedDB, fără secrete), diferență față de starea curentă și restaurare reversibilă; «Șterge datele aplicației» șterge și istoricul.
- Module adăugate: `qr`, `p2p`, `sync`, `history` (+~140 KB). Versiunea aplicației nu se schimbă.

## 2.2.1 — 2026-11-02

Actualizare surse (verificate la 2026-11-02). Fără schimbări de cod.

- README (en, ro): WordPress 7.1 era deja lansat la 2 septembrie 2026 (make.wordpress.org, programul 7.1.1), deci `Tested up to: 7.1` indică o versiune lansată; pluginul tot nu a fost rulat pe ea.
- Verificat: endpointul Wayback `archive.org/wayback/available` este documentat în continuare (archive.org/help/wayback_api.php).

## 2.2.0 — 2026-11-01

- Corectat: adaptorul «Trimite la…» nu mai aruncă eroare când kitul FFF lipsește (gardian pe fiecare bloc; găsit de testul «fără kit» din CI).

Nou: «Trimite la…» (fff-kit, modulul FFF.bridge) — după orice export de fișier (GPX, ICS, CSV, Markdown) apare butonul «Trimite la…» către aplicațiile compatibile, iar importul de fișiere al aplicației primește plicuri .fff.json trimise de ele, cu confirmare înainte de import. Fără rețea, fără telemetrie.

## 2.1.0 — 2026-10-27

Anterior: v2.0.1. Aplicația web nu s-a schimbat funcțional (doar versiunea); se schimbă pluginul WordPress: 1.33.1 → 1.34.0.

- Plugin 1.34.0: e-mailul de notificare după o scanare programată listează acum până la 10 dintre URL-urile stricate (apoi „... and N more”), înainte de linkul către lista completă. Din fiecare URL se elimină caracterele de control (inclusiv CR/LF) și URL-urile mai lungi de 200 de caractere se scurtează. Fără URL-uri de listat, mesajul rămâne ca înainte. Nicio setare, tabelă sau opțiune nouă.
- `readme.txt` (format wordpress.org): `Stable tag` 1.34.0, intrări noi în Changelog și Upgrade Notice. Test structural nou `tests/readme-txt.test.mjs` (antete, `Stable tag` = `Version` din plugin, descriere scurtă ≤ 150, secțiuni, nota de upgrade ≤ 300). NU înlocuiește validatorul oficial de pe wordpress.org.
- Teste noi: `tests/mail.test.php` (8 verificări ale textului mesajului, rulat cu `php`, fără WordPress) și `tests/readme-txt.test.mjs`. `php -l` fără erori. Existente: `simulate-journal` 44 ok, `localhost` trecut.
- Neimplementat / netestat: `wp_mail()`, WP-Cron și interogarea din baza de date NU au rulat pe un WordPress real; `Tested up to: 7.1` rămâne declarație neconfirmată; Plugin Check, existența utilizatorului wordpress.org `alexio` și publicarea pe WordPress.org rămân ale proprietarului.

## 2.0.1 — 2026-10-27

Anterior: v2.0.0. Doar texte; codul pluginului și al aplicației nu s-au schimbat.

- `readme.txt` (format wordpress.org): FAQ nou — versiuni WordPress/PHP compatibile (declarate, `Tested up to` de verificat), programare WP-Cron, raport pe e-mail, servicii externe.
- README (EN/RO): secțiunea „Compatibilitate, programare și raport pe e-mail”, linii „Stare” și „Offline”.
- Nu s-a publicat nimic pe WordPress.org.
