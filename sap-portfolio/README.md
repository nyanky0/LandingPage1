# 🚀 Yuda Hernawan — SAP Technical Consultant Portfolio

A **Laravel 13** landing page marketing **Yuda Hernawan** as a result-oriented SAP Business One Technical Consultant.

Built with a **Windows 11–inspired UI** (Fluent Design / Mica / Acrylic glass), a **Nissan Skyline Bayside Blue** palette, full light/dark/system theme support, and rich scroll animations.

---

## ✨ Features

- **Windows 11 UI language** — acrylic glass panels, Mica blurred backgrounds, fluent rounded corners, fluent motion
- **Nissan Skyline Bayside Blue** palette (`#024FA1`) tuned for both light & dark themes
- **Theme switcher** — Light / Dark with `system` as the default (respects `prefers-color-scheme`), persisted in `localStorage`
- **Fancy skill animator** — orbiting tech badges around an SAP B1 core, shimmering gradient progress bars, animated proficiency rings
- **Typing effect** in the hero (rotating SAP roles)
- **Particle network** canvas background, cursor spotlight, floating mica blobs
- **Scroll reveal** animations via IntersectionObserver, animated stat counters, glow-hover cards
- **Timeline** experience section from the CV (7 SAP B1 client projects)
- **Smooth scrolling** with scroll-progress bar and offset-aware anchors
- `prefers-reduced-motion` support

## 🧱 Tech Stack

| Layer | Tech |
|---|---|
| Backend | Laravel 13 (PHP 8.4) |
| Frontend | Vite 8, Tailwind CSS 4, vanilla JS (zero heavy deps) |
| Styling | Custom CSS with `@theme` (Tailwind v4 CSS-first config) |
| Database | SQLite (optional — page is fully static content) |
| Container | Docker + docker-compose (nginx + php-fpm) |
| Deploy | Vercel (via `vercel-php` serverless runtime) |

---

## 🚢 Local Development

```bash
# 1. Install dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Run dev servers (Vite hot reload + Laravel)
composer run dev
# → http://localhost:8000
```

## 🐳 Run with Docker (recommended)

```bash
docker compose up -d --build
# → http://localhost:8080
```

Or build & run the image directly:

```bash
docker build -t sap-portfolio .
docker run -d -p 8080:80 sap-portfolio
# → http://localhost:8080
```

The image uses a multi-stage build:
1. **Node stage** — compiles Vite assets
2. **PHP stage** — PHP 8.4-fpm-alpine + nginx, Composer deps, route & view cache

## ☁️ Deploy to Vercel

The project ships with a `vercel.json` configured for the **`vercel-php`** community runtime.

```bash
# 1. Install Vercel CLI (once)
npm i -g vercel

# 2. Push this repository to GitHub, then import it in Vercel

# 3. Or deploy directly from CLI
vercel --prod
```

Environment variables are pre-set in `vercel.json`; override them in the Vercel dashboard if needed.
The serverless entry point (`api/index.php`) forces in-memory cache/session drivers and `/tmp` compiled views because Vercel's filesystem is read-only.

> **Note:** Vercel does not run Docker containers on its standard plan. The `Dockerfile` is for self-hosting / VPS deployments; Vercel uses the `api/index.php` serverless bootstrap instead. If you prefer container hosting, push the image to a registry and deploy to Railway, Render, Fly.io, or any VPS.

## 📁 Project Structure

```
├── api/index.php              # Vercel serverless Laravel entry
├── docker/
│   └── nginx.conf             # Nginx site config (Laravel + static build)
├── Dockerfile                 # Multi-stage container (Node → PHP + nginx)
├── docker-compose.yml         # App service w/ named volume + healthcheck
├── vercel.json                # Vercel functions/routes/env
└── resources/
    ├── css/app.css            # Tailwind v4 theme + Windows 11 Fluent CSS
    ├── js/app.js              # All animations & theme logic
    └── views/home.blade.php   # Single-page landing markup
```

## 🎨 Theming

Theme classes are applied to `<html>` (`light` / `dark`). Default is **system**:

- `localStorage.theme` absent → follows OS `prefers-color-scheme`
- Clicking the Windows-11 switch toggles light/dark and persists the choice
- OS theme changes while browsing (system mode) re-sync automatically

All brand colors live as CSS custom properties in the `@theme` block:

```css
--color-bayside-600: #024FA1; /* iconic Nissan Skyline Bayside Blue */
```
