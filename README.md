<p align="center">
  <a href="https://discord.gg/KfvrjXYbah"><img src="https://img.shields.io/badge/Discord-OION%20Labs-5865F2?style=for-the-badge&logo=discord&logoColor=white" alt="Discord: OION Labs" height="56"></a>
  <br>
  <b><a href="https://discord.gg/KfvrjXYbah">discord.gg/KfvrjXYbah</a></b>
  <br>
  support, install guide, announcements · supporto, guida d'installazione, annunci
</p>

# atom-cms-client-for-olympus-ui — AtomCMS client page for Olympus-UI

The files of [AtomCMS](https://github.com/atom-projects/atom-cms) (MIT, © ObjectRetros) changed to host the [Olympus-UI](https://github.com/myaresdev/Olympus-UI) client. This repository holds only those files, at the paths they have in AtomCMS; everything else is stock AtomCMS. Olympus-UI does not depend on this CMS: the client talks only to the emulator and the asset server.

I file di [AtomCMS](https://github.com/atom-projects/atom-cms) (MIT, © ObjectRetros) modificati per ospitare il client [Olympus-UI](https://github.com/myaresdev/Olympus-UI). Questo repository contiene solo quei file, nei percorsi che hanno in AtomCMS; tutto il resto è AtomCMS stock. Olympus-UI non dipende da questo CMS: il client comunica solo con l'emulatore e con l'asset server.

Client: [Olympus-UI](https://github.com/myaresdev/Olympus-UI) · Renderer: [Olympus-renderer](https://github.com/myaresdev/Olympus-renderer) · Server side: [Olympus-UI-plugin](https://github.com/myaresdev/Olympus-UI-plugin) (Arcturus Morningstar 3.5.5)

---

## 🇬🇧

### Files

- `resources/themes/atom/views/client/nitro.blade.php`, `resources/themes/dusk/views/client/nitro.blade.php`: client page. The four buttons above the iframe (home, reload, fullscreen, users online) and the 15 s poller on `api.online-count` are removed: Olympus-UI draws those controls itself. The iframe carries `allow="microphone; fullscreen"`.
- `app/Http/Middleware/SecurityHeaders.php`: `Permissions-Policy` with `microphone=(self)`. Without this header and the iframe `allow` attribute the browser blocks voice messages and fullscreen on phones.
- `app/Http/Controllers/Client/NitroReceptionImagesController.php`: lists the images of `public/nitro-assets/images/reception` (png, gif, webp, jpg) as a JSON array for the gallery of the hotel view editor. Fallback only: with Olympus-UI-plugin the list comes from the emulator over the game socket. A real `manifest.json` in the folder wins over the route.
- `tests/Feature/Client/NitroReceptionImagesTest.php`: test of the controller.

### Installation

- Copy `app/`, `resources/` and `tests/` over an AtomCMS installation. The files are based on AtomCMS `f77e2b6`: on another version compare `SecurityHeaders.php` and the two views before overwriting them.
- Add the route to `routes/web.php`:

```php
use App\Http\Controllers\Client\NitroReceptionImagesController;

Route::get('/nitro-assets/images/reception/manifest.json', NitroReceptionImagesController::class)->name('nitro-reception-images');
```

- The client is served from the folder in `setting('nitro_path')` and opened in the iframe with `?sso=<ticket>`: it is the only contact point between the CMS and the client.
- Login, registration, housekeeping, articles and shop are stock AtomCMS. Olympus-UI reaches the housekeeping through `housekeeping.externalUrl` in `renderer-config.json`; empty = button hidden.

### Other CMSs

- None of these files is required to run Olympus-UI: a CMS for Arcturus Morningstar that opens a Nitro client can host it unchanged. Verified on AtomCMS only.
- What the CMS has to do: serve the client build (`dist/`) and `nitro-assets` as static files, write the login ticket to `users.auth_ticket` and open `<client>/index.html?sso=<ticket>`. Configuration, game socket and setup come from the emulator ([Olympus-UI-plugin](https://github.com/myaresdev/Olympus-UI-plugin)).
- Buttons above the client: cosmetic. A client page with its own home, reload, fullscreen or users-online controls shows them on top of the ones Olympus-UI draws.
- Microphone and fullscreen: the only change that affects a feature. `allow="microphone; fullscreen"` on the iframe is needed when the client is served from another origin than the page; a `Permissions-Policy` header that denies `microphone` (stock AtomCMS: `microphone=()`) blocks voice messages in any case. Everything else works without either.
- `manifest.json` route: not needed with the plugin, which sends the list of hotel view images over the game socket.
- To check on another CMS: whether the client page uses an `<iframe>` and on which origin the client is served; the `Permissions-Policy` header of the client page (`curl -I <url>`).
- `disconnect` message: `public/assets/js/atom.js` (stock AtomCMS) listens to the `Nitro_LegacyExternalInterface` messages of the client and shows the «disconnected» overlay. Optional: a page that does not listen ignores them.

---

## 🇮🇹

### File

- `resources/themes/atom/views/client/nitro.blade.php`, `resources/themes/dusk/views/client/nitro.blade.php`: pagina del client. Rimossi i quattro bottoni sopra l'iframe (home, ricarica, fullscreen, utenti online) e il poller su `api.online-count` ogni 15 s: Olympus-UI disegna da sé quei controlli. L'iframe ha `allow="microphone; fullscreen"`.
- `app/Http/Middleware/SecurityHeaders.php`: `Permissions-Policy` con `microphone=(self)`. Senza questo header e senza l'attributo `allow` dell'iframe il browser blocca messaggi vocali e fullscreen su telefono.
- `app/Http/Controllers/Client/NitroReceptionImagesController.php`: elenca le immagini di `public/nitro-assets/images/reception` (png, gif, webp, jpg) come array JSON per la galleria dell'editor della hotel view. Solo ripiego: con Olympus-UI-plugin l'elenco arriva dall'emulatore via socket di gioco. Un `manifest.json` reale nella cartella prevale sulla rotta.
- `tests/Feature/Client/NitroReceptionImagesTest.php`: test del controller.

### Installazione

- Copiare `app/`, `resources/` e `tests/` sopra un'installazione di AtomCMS. I file sono basati su AtomCMS `f77e2b6`: su un'altra versione confrontare `SecurityHeaders.php` e le due viste prima di sovrascriverli.
- Aggiungere la rotta a `routes/web.php`:

```php
use App\Http\Controllers\Client\NitroReceptionImagesController;

Route::get('/nitro-assets/images/reception/manifest.json', NitroReceptionImagesController::class)->name('nitro-reception-images');
```

- Il client è servito dalla cartella in `setting('nitro_path')` e aperto nell'iframe con `?sso=<ticket>`: è l'unico punto di contatto fra CMS e client.
- Login, registrazione, housekeeping, articoli e shop sono AtomCMS stock. Olympus-UI raggiunge l'housekeeping tramite `housekeeping.externalUrl` in `renderer-config.json`; se vuoto il bottone non compare.

### Altri CMS

- Nessuno di questi file è necessario per far funzionare Olympus-UI: un CMS per Arcturus Morningstar che apre un client Nitro può ospitarlo senza modifiche. Verificato solo su AtomCMS.
- Cosa deve fare il CMS: servire la build del client (`dist/`) e `nitro-assets` come file statici, scrivere il ticket di accesso in `users.auth_ticket` e aprire `<client>/index.html?sso=<ticket>`. Configurazione, socket di gioco e setup arrivano dall'emulatore ([Olympus-UI-plugin](https://github.com/myaresdev/Olympus-UI-plugin)).
- Bottoni sopra il client: solo estetica. Una pagina client con comandi propri (home, ricarica, fullscreen, utenti online) li mostra sopra quelli disegnati da Olympus-UI.
- Microfono e fullscreen: l'unica modifica che tocca una funzione. `allow="microphone; fullscreen"` sull'iframe serve quando il client è servito da un'origine diversa da quella della pagina; un header `Permissions-Policy` che vieta `microphone` (AtomCMS stock: `microphone=()`) blocca i messaggi vocali in ogni caso. Tutto il resto funziona anche senza.
- Rotta `manifest.json`: non serve con il plugin, che invia l'elenco delle immagini della hotel view sul socket di gioco.
- Da controllare su un altro CMS: se la pagina del client usa un `<iframe>` e da quale origine è servito il client; l'header `Permissions-Policy` della pagina del client (`curl -I <url>`).
- Messaggio `disconnect`: `public/assets/js/atom.js` (AtomCMS stock) ascolta i messaggi `Nitro_LegacyExternalInterface` del client e mostra il riquadro «disconnected». Facoltativo: una pagina che non li ascolta li ignora.
