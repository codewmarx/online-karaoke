# CLAUDE.md

This file provides guidance to Claude Code when working with code in this repository.

## Project Overview

KaraVibe is a PHP-based real-time online karaoke web app. Users create or join rooms with a 6-digit code, queue songs, and sing together with synchronized lyrics and playback.

## Tech Stack

- **Backend:** PHP 8.3, Composer (PSR-4 autoloading)
- **Database/API:** Supabase (REST API only — no direct DB connection)
- **Frontend:** Vanilla JS (ES Modules, no bundler), Tailwind CSS (CDN)
- **Local Dev:** Laragon (`http://localhost/online-karaoke`)
- **Environment:** `.env` via `vlucas/phpdotenv`

## Architecture

### Routing

`index.php` + `.htaccess` handles all routing:
- `/` → `pages/home/index.php` (landing page)
- `/room/[CODE]` → `app/Controllers/RoomController.php` → `pages/room/compose.php`

### Directory Structure

```
index.php                        Entry point, bootstraps routing
.htaccess                        URL rewrite rules

config/
  bootstrap.php                  Session start, Composer autoload, dotenv load
  app.php                        App constants (BASE_PATH), $serverFlash for JS
  supabase.php                   supabaseRequest() helper function
  auth.php                       requireIdentity() — session-based identity check
  response.php                   jsonResponse() and handleError() helpers
  validator.php                  requireString(), requireBoolean(), validateRoomCode(), etc.
  error-handler.php              Global error handler

helpers/
  rate-limit.php                 enforceRoomCreationCooldown(), markRoomCreated()
  room-code.php                  generateRoomCode()

app/
  Controllers/RoomController.php Handles /room/[CODE] routing, loads room page
  Services/RoomService.php       Business logic — getRoomInfo(), etc.
  Repositories/RoomRepository.php Supabase data access layer for rooms

api/
  rooms/create-room.php          POST — create a room
  rooms/room-info.php            GET  — fetch room by code

pages/
  home/
    index.php                    Home page composition
    partials/                    NavBar, Hero, Features, HowItWorks,
                                 UseCases, Testimonials, CTA, Footer
  room/
    index.php                    Room page entry
    compose.php                  Room page composition
    sections/                    header, player, queue, chats,
                                 participants, mobile-tabs

components/
  modals/                        CreateRoomModal.php, JoinRoomModal.php,
                                 EnterUsernameModal.php

layouts/
  RootLayout.php                 Main HTML shell (head, body wrapper)
  FullscreenLayout.php           Fullscreen layout for room page
  partials/
    head.php                     Page-specific <head> (title, scripts)
    head.base.php                Shared base <head> (meta, Tailwind CDN)
    notification.php             Global notification container

assets/
  js/
    home.js                      Home page entry — imports bootstrap, inits modals
    config/app.js                Exposes $serverFlash from PHP to JS
    services/rooms.js            JS API client — createRoom(), joinRoom(), etc.
    services/error-handler.js    Parses API error responses
    components/
      modal.js                   Modal open/close orchestration + init
      core/
        bootstrap.js             Flash message handling on page load
        navigation.js            goToRoom() — redirect helper
      create-room/               create-room.js, validation.js, ui.js
      join-room/                 join-room.js, validation.js, ui.js
      enter-username/            enter-username.js, validation.js, ui.js, containerState.js
      cooldown/
        cooldown-storage.js      localStorage cooldown persistence (COOLDOWN_KEYS)
      room-header/
        room-header.js           Room header UI logic
      ui/
        button-state.js          setButtonState(btn, 'idle'|'creating'|'cooldown', opts)
        cooldown.js              startCooldown(remaining, onTick, onDone)
        flash.js                 flash.set() / flash.get() — cross-page flash messages
        notification.js          notify.error() / notify.success() — toast notifications
      utils/
        input-format.js          enforceUpperCaseMaxLength()
        reset-form.js            Form field reset helpers
      snow-animation.js          Decorative snow effect
```

## PHP Conventions

### Every PHP file starts with:
```php
<?php
declare(strict_types=1);
```

### Autoloading
PSR-4 via Composer. Namespaces map to directories:
- `App\Controllers` → `app/Controllers/`
- `App\Services` → `app/Services/`
- `App\Repositories` → `app/Repositories/`

Non-autoloaded files (config, helpers) use `require_once` with `BASE_PATH` constant:
```php
require_once BASE_PATH . '/config/supabase.php';
require_once BASE_PATH . '/helpers/rate-limit.php';
```

### API Endpoint Pattern
Every API file in `api/` follows this order:
1. `declare(strict_types=1)`
2. `require_once` config and helper files
3. `header('Content-Type: application/json')`
4. `requireIdentity()` if auth required
5. Method check → `handleError('METHOD_NOT_ALLOWED')`
6. Parse and validate input via validator helpers
7. Business logic / Supabase call
8. `jsonResponse(true, $statusCode, ['data' => $result])`

### Supabase Calls
Always via `supabaseRequest($method, $endpoint, $body)` from `config/supabase.php`:
```php
$response = supabaseRequest('POST', '/rest/v1/rooms', [...]);
if ($response['status'] >= 400) {
    handleError('DUPLICATE_ROOM_CODE');
}
```

### Error Handling
Use `handleError(string $errorCode)` — never echo raw errors. Error codes are defined centrally in `config/error-handler.php`.

### Response Format
```php
jsonResponse(bool $success, int $status, array $payload);
// e.g. jsonResponse(true, 201, ['data' => $room]);
// e.g. jsonResponse(false, 422, ['message' => '...']);
```

## JavaScript Conventions

### ES Modules — no bundler
All JS uses native ES module `import`/`export`. No Webpack, Vite, or build step.

### Feature Module Structure
Each modal feature (create-room, join-room, enter-username) is split into:
- `[feature].js` — main orchestration, event listeners, async flow
- `validation.js` — pure validation logic, returns `{ valid, errors }`
- `ui.js` — DOM manipulation, showErrors(), clearErrors()

### JS API Calls
All fetch calls go through `assets/js/services/rooms.js`. Never fetch directly from feature components.

### Button State Pattern
```js
setButtonState(btn, 'idle');
setButtonState(btn, 'creating');
setButtonState(btn, 'cooldown', { remaining: seconds });
```

### Cooldown Pattern
Cooldowns persist across page refreshes via `cooldown-storage.js` (localStorage):
```js
persistCooldown(COOLDOWN_KEYS.CREATE_ROOM, retryAfter);
const remaining = getRemainingCooldown(COOLDOWN_KEYS.CREATE_ROOM);
clearCooldown(COOLDOWN_KEYS.CREATE_ROOM);
```

### Flash Messages
Cross-page flash (e.g. after redirect):
```js
flash.set('room_created', 'Room created successfully!');
// On next page load, bootstrap.js reads and displays it
```

### Notifications (same-page toasts)
```js
notify.error('Something went wrong.');
notify.success('Room created!');
```

## Environment Setup

```bash
# Local development
http://localhost/online-karaoke

# .env required keys (see .env.example)
SUPABASE_URL=
SUPABASE_ANON_KEY=
SUPABASE_SERVICE_KEY=
APP_ENV=local
```

No build step required. PHP files are served directly via Laragon/Apache.

## Key Things to Know

- **Identity is session-based**, not full auth. `requireIdentity()` checks for a session username, not a logged-in account.
- **Supabase is the only data store.** All DB operations go through the REST API, never a direct PDO connection.
- **No JS framework.** Everything is vanilla JS with ES modules. Don't suggest React/Vue patterns.
- **No bundler.** Don't suggest importing npm packages directly — CDN or manual inclusion only.
- **Tailwind via CDN.** No `tailwind.config.js`. Custom values (accent color, muted, surface) are defined in a `<style>` or config block in the layout head.
- **Rate limiting is server-side** (`helpers/rate-limit.php`) with a client-side cooldown mirror (`cooldown-storage.js`) for UX.