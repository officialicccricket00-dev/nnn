# 🧵 Lamlibaas Kids — Full-Stack v2

## Stack
| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 · PHP 8.2 · MySQL |
| Auth | Laravel Sanctum (Bearer tokens) |
| Roles | Spatie Laravel Permission |
| Frontend | React 18 · Vite 5 |
| Styling | Tailwind CSS 3 |
| Animations | GSAP 3 + Framer Motion 11 |
| State | Zustand 5 |
| Data | TanStack Query v5 |
| Forms | React Hook Form |
| Charts | Recharts |
| Payments | JazzCash · EasyPaisa · COD · Bank Transfer |

---

## Quick Start

### Backend
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# Edit .env — set DB_*, then:
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
# → http://localhost:8000
```
Admin: `admin@lamlibaas.com` / `Admin@1234`

### Frontend
```bash
cd frontend
npm install
cp .env.example .env
# .env: VITE_API_URL=http://localhost:8000/api/v1
npm run dev
# → http://localhost:5173
```

---

## Deploy

### Backend → Railway
```bash
cd backend
git init && git add . && git commit -m "init"
# Push to GitHub → connect on railway.app
# Add env vars from .env.example
```

### Frontend → Netlify
```bash
cd frontend
# Update netlify.toml proxy URL to your Railway domain
npm run build
# Drag dist/ to netlify.com or connect GitHub
```

---

## Coupons (pre-seeded)
| Code | Discount | Min Order |
|------|----------|-----------|
| LAMLI10 | 10% off | None |
| WELCOME15 | 15% off | None |
| FLAT200 | Rs 200 off | Rs 1,000 |
| EID2025 | 20% off | Rs 3,000 |
