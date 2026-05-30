# CLAUDE.md

This file defines the operating rules for Claude Code in this repository.  
It is an execution guide, not documentation.

---

## 1. Project Context

KaraVibe is a PHP-based real-time online karaoke web application.

Users:
- create or join rooms via 6-character codes
- queue songs and interact in shared sessions
- experience synchronized playback and room-based interactions

### Tech Stack
- Backend: PHP 8.3 (PSR-4 autoloading via Composer)
- Database/API: Supabase (REST API only, no direct DB access)
- Frontend: Vanilla JS (ES Modules, no bundler)
- Styling: Tailwind CSS (CDN)
- Local Dev: Laragon
- Environment: `.env` via `vlucas/phpdotenv`

---

## 2. Architecture Rules

### 2.1 Routing
- `/` → `pages/home/index.php`
- `/room/[CODE]` → `app/Controllers/RoomController.php` → `pages/room/compose.php`

---

### 2.2 Layered Architecture (Strict)

All backend logic must follow:

Controller → Service → Repository → Supabase

#### Controllers
- Located in `app/Controllers/`
- Handle routing + page composition only
- Must NOT contain business logic or API calls

#### Services
- Located in `app/Services/`
- Handle business logic and orchestration

#### Repositories
- Located in `app/Repositories/`
- Handle Supabase REST API interactions only

---

### 2.3 Directory Structure (Enforced)


api/<domain>/<feature>.php API endpoints grouped by domain

app/
Controllers/
Services/
Repositories/

pages/<section>/ Page composition only

assets/js/components/<feature>/ Feature-based frontend modules
assets/js/services/ API clients only
components/modals/ PHP-rendered UI components


---

## 3. Feature Creation Rules (CRITICAL)

All new features MUST follow existing structure.  
Do not invent new architectural patterns.

### 3.1 Feature Definition

A feature is any user interaction flow such as:
- create room
- join room
- enter username
- room chat
- player controls

Each feature must include:
- backend API (if required)
- service layer (if logic is reusable)
- frontend JS module
- UI helpers (if needed)

---

### 3.2 Backend API Rules

Path format:

api/<domain>/<feature>.php


Example:
- api/rooms/create-room.php
- api/rooms/room-info.php

Rules:
- Always group by domain first
- One endpoint = one responsibility
- Must follow lifecycle:
  bootstrap → auth → validation → logic → response
- Never place API files outside domain folders

---

### 3.3 Frontend Feature Structure

Path:

assets/js/components/<feature>/


Required structure:
- `<feature>.js` → orchestration (events + flow)
- `validation.js` → pure validation logic
- `ui.js` → DOM manipulation only

Rules:
- No fetch() inside feature modules
- All API calls must go through `assets/js/services/`

---

### 3.4 Shared Frontend Services

Path:

assets/js/services/


Rules:
- Only layer allowed to communicate with backend APIs
- Must expose reusable functions (e.g. createRoom, joinRoom)
- Feature modules must NEVER call fetch directly

---

### 3.5 UI Component Placement

#### Layout Infrastructure

Path:
layouts/partials/

Purpose:
Shared layout-level UI used across pages.

Examples:
- head.php
- head.base.php
- notification.php

#### Reusable PHP Components

Path:
components/

Purpose:
Reusable UI components independent of page layouts.

Examples:
- modals/
- future cards, badges, banners

#### Frontend UI Utilities

Path:
assets/js/components/ui/

Purpose:
Reusable UI behavior and state management.

Examples:
- notification.js
- flash.js
- button-state.js
- cooldown.js

Rules:
- No API communication
- No business logic
- Framework-agnostic utilities only

---

### 3.6 Golden Rule for Features

Before creating anything:
1. Check existing features first
2. Mirror existing implementation patterns
3. Extend instead of duplicating
4. Never introduce new structure inside a feature

---

## 4. Frontend System (JavaScript)

### 4.1 ES Modules Only
- Native ES module system
- No bundlers (no Vite/Webpack)

---

### 4.2 Strict Separation

Feature modules must NOT:
- call fetch directly
- handle API logic
- manage global state

They CAN:
- handle UI events
- call service functions
- manage local UI state

---

### 4.3 UI Utilities

Shared utilities exist in:

assets/js/components/ui/


Includes:
- button-state.js
- cooldown.js
- notification.js
- flash.js

---

### 4.4 UX Patterns

- Flash messages = cross-page events
- Notifications = in-page feedback
- Cooldowns persist via localStorage
- Button state is explicit (idle / loading / cooldown)

---

## 5. Hard Constraints

These rules override all others:

- Never introduce new folder structures
- Never bypass Service layer for API calls
- Never place business logic inside controllers or pages
- Never create duplicate implementations of features
- Supabase is the only data source (REST API only)
- Always follow existing feature patterns before creating new ones

---

## 6. Environment

Local development:
- Laragon
- PHP 8.3
- `.env` required

Required variables:

SUPABASE_URL=
SUPABASE_ANON_KEY=
SUPABASE_SERVICE_KEY=
APP_ENV=local


---

## Final Rule

This file is the single source of architectural behavior for Claude Code.  
If a rule is unclear, follow existing code patterns in the repository rather than inventing new ones.