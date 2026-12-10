# POS API

Laravel API for the POS Flutter app. Auth uses Sanctum tokens.

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE and ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan serve --host=0.0.0.0
```

## Rules
- Send `Accept: application/json` on every request.
- Protected routes need `Authorization: Bearer <token>`.
- Roles: `admin`, `manager`, `cashier`.
- Errors: 401 no/bad token, 403 wrong role or inactive account, 422 validation.

## Endpoints
| Method | URL | Who | Body |
|---|---|---|---|
| POST | /api/login | public | email, password |
| POST | /api/register | public | name, email, password (creates cashier) |
| POST | /api/logout | any | |
| GET | /api/user | any | |
| GET | /api/products | any | |
| POST | /api/products | admin, manager | name, category, price, stock |
| PUT | /api/products/{id} | admin, manager | name, category, price, stock |
| DELETE | /api/products/{id} | admin, manager | |
| POST | /api/orders | any | items[{product_id, quantity}], cash_received |
| GET | /api/orders | any (cashier sees own) | |
| GET | /api/orders/{id} | any (cashier sees own) | |
| GET | /api/dashboard | admin, manager | |
| GET | /api/staff | admin | |
| POST | /api/staff | admin | name, email, password, role |
| PATCH | /api/staff/{id}/toggle | admin | |

## Notes for Flutter
- Ids are numbers, not strings like `'p1'`.
- `login` and `register` return `{ token, user }`; save the token.
- Checkout total and stock are calculated on the server.
- Android emulator uses `http://10.0.2.2:8000`; a real phone uses your PC's IP.