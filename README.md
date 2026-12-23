# مواصلات — Mawaslat (demo)

A working ride-hailing demo: rider screen, driver screen and an admin dashboard, in Arabic and English.

- **Rider**: pick pickup/drop on a map, see a fixed price before booking (surge capped at 1.5x), request, follow the car, rate.
- **Driver**: new requests, accept or decline with no penalty, start/finish the trip, wallet with the net fare after the commission.
- **Admin**: rides, drivers, commission, booking fees, cancellations and a 7-day chart.

Money model: 10% commission (VAT included) + 2 EGP booking fee on the rider, with a 50 EGP daily commission cap per driver.

Stack: Laravel 13, Blade, SQLite, Leaflet + OpenStreetMap. No sign-up: demo riders and drivers are seeded.

```bash
composer install
php artisan migrate --seed
php artisan serve
```

Demo data resets when the container restarts; use **إعادة بيانات الديمو** in the dashboard.
