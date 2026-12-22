# Stockflow | Inventory management API

[Open Stockflow](https://stockflow-vikhadr.onrender.com/) · [Try the interactive tour](https://stockflow-vikhadr.onrender.com/#demo) · [Sign in](https://stockflow-vikhadr.onrender.com/login) · [Create an account](https://stockflow-vikhadr.onrender.com/register)

Stockflow helps a team track products, customer orders and the people responsible for delivery or installation. For example, you can add a TV to the catalog, attach a photo from your phone, create an order for a customer and assign an installation team.

The **public tour** uses sample data and needs no login. A **new account** starts with an empty workspace. Each account sees its own inventory. If the API has been idle, the first sign-in can take longer while the server starts.

## How the live app works

| Component | Source | Hosting |
| --- | --- | --- |
| Web interface | [Vue frontend · main](https://github.com/SawThomasMMK/Inventory-Management-Web-App) | [Render static site](https://stockflow-vikhadr.onrender.com/) |
| REST API | [Laravel backend · render-hosting](https://github.com/VIKHADR1/Inventory-Management-Web-App/tree/render-hosting) | [Render web service](https://inventory-vikhadr.onrender.com/up) |
| Storage | PostgreSQL | Neon |

The browser loads the frontend directly from Render and requests `/up` in the background to wake Laravel. The app sends inventory requests to `https://inventory-vikhadr.onrender.com/api/v1`. Only Laravel connects to the database.

## Run the API locally

Use **PHP 8.4**, Composer 2 and PDO SQLite for the setup below. The locked dependencies require PHP 8.4. The deployed branch includes the Docker build and product photo support.

Run these commands from the directory where you keep your projects. Both repositories have the same GitHub name, so the examples give them distinct local directories.

```sh
git clone --branch render-hosting https://github.com/VIKHADR1/Inventory-Management-Web-App.git stockflow-api
cd stockflow-api
composer install
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
php artisan key:generate
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
```

In `.env`, replace the default MySQL setting with the following values. Leave `DB_DATABASE` and `DB_URL` unset so Laravel uses `database/database.sqlite`.

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
```

```sh
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Check [local API health](http://127.0.0.1:8000/up). In another terminal, follow the [frontend setup](https://github.com/SawThomasMMK/Inventory-Management-Web-App#run-the-frontend-locally). The Vue app runs on port 5173. The Node scripts in this Laravel repository build its own web assets.

### Optional local sample data

Run `php artisan db:seed` against a development database. Sign in locally as `test@example.com` with `password123`. The seeder also creates a separate workspace for `admin@example.com`. Each workspace includes products, customers, employees, teams, orders and history.

**Keep the sample accounts local.** The seeder uses predictable credentials. When upgrading an older database, verify ownership before assigning existing records and their related rows. Records without an owner remain hidden from signed-in users.

## API reference

All paths below are relative to `/api/v1`. Send `Accept: application/json` and use `Content-Type: application/json` for JSON bodies. Registration and login return an `access_token`. Send it as `Authorization: Bearer <access_token>` on protected requests.

| Method | Path | Purpose |
| --- | --- | --- |
| POST | `/auth/register` | Create an account with name, email, password and password confirmation |
| POST | `/auth/login` | Exchange email and password for a Sanctum token |
| GET | `/auth/me` | Read the signed-in user |
| POST | `/auth/logout` | Revoke the current token |
| GET | `/dashboard/stats` | Read sales, order status, top products and recent activity |
| GET, POST | `/products`, `/customers`, `/orders`, `/employees`, `/service-teams` | List records or create one |
| GET, PUT, PATCH, DELETE | `/{resource}/{id}` | Read, update or delete a record from one of those five resources |
| GET, POST | `/history` | List activity or record a service event |
| GET | `/history/{id}` | Read a history entry |

### Create a product

Set `STOCKFLOW_TOKEN` in your shell to a local access token. This example uses Bash.

```sh
curl -X POST http://127.0.0.1:8000/api/v1/products \
  -H "Authorization: Bearer $STOCKFLOW_TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"Desk lamp","quantity":12,"price":34.95}'
```

A successful request returns HTTP 201. The optional `image_url` accepts an HTTP or HTTPS URL up to 255 characters or a base64 JPEG data URL up to 65,535 bytes with neither dimension above 384 pixels. Send `null` to remove the photo. The thumbnail is stored with the product and survives service restarts.

See [API routes](routes/api.php), [request validation](app/Http/Requests) and [response resources](app/Http/Resources) for the exact contracts.

## Tests

```sh
php artisan test
```

The suite uses in-memory SQLite. It covers account isolation, authentication, product photos, orders, dashboard statistics and history.

## Deploy the backend

Render builds the [Dockerfile](https://github.com/VIKHADR1/Inventory-Management-Web-App/blob/render-hosting/Dockerfile) from `render-hosting`. The image runs PHP 8.4 with Apache and PDO PostgreSQL. Configure the following variables in the web service.

| Variable | Production setting |
| --- | --- |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` |
| `APP_URL` | Public HTTPS origin of the Laravel service |
| `APP_KEY` | Generate once with `php artisan key:generate --show` and retain across deploys |
| `DB_CONNECTION`, `DB_SSLMODE` | `pgsql`, `require` |
| `DB_URL` | Direct Neon PostgreSQL connection string used by startup migrations |
| `LOG_CHANNEL`, `QUEUE_CONNECTION`, `SESSION_SECURE_COOKIE` | `stderr`, `sync`, `true` |

Keep the app key and database credentials in the service environment. Review migrations before deploying. Startup runs `php artisan migrate --force` before Apache listens on port 80. Check the deployed commit, [health endpoint](https://inventory-vikhadr.onrender.com/up) and an authenticated request after each release.

The original combined URL also serves a Vue build pinned by `UI_REV` in the Dockerfile. The standalone frontend deploys independently. Update the pin when the combined site needs the same frontend release.

## License

MIT, as declared in [composer.json](composer.json).
