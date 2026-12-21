# AdminISOL

## System requirements

### Server software requirements

You will need the following installed packages:

* [Git](https://git-scm.com/)
* [Composer](https://getcomposer.org/)

Verify also if the following PHP extensions are installed and enabled in your PHP installation:

* CType (`ext-ctype`)
* cURL (`ext-curl`)
* DOM (`ext-dom`)
* FileInfo (`ext-fileinfo`)
* GD (`ext-gd`)
* iconv  (`ext-iconv`)
* MBString (`ext-mbstring`)
* MySQL (`ext-mysql`)
* OpenSSL (`ext-openssl`)
* PDO (`ext-pdo`)
* SimpleXML (`ext-simplexml`)
* Tokenizer (`ext-tokenizer`)
* XMLReader (`ext-xmlreader`)
* XMLWriter (`ext-xmlwriter`)
* ZIP (`ext-zip`)

### 3rd-party services requirements

You will also need integrations with the following services/platforms:

* [BugSnag](https://www.bugsnag.com) API

## Source code

Get full source code from
[AppData Git repository](https://development.bls01-development.net/daniloquispe/appdata).

This is a private repository, so you will need a user account in Bilingual Git instance. Contact IT department to assign
your Git user account.

Download to document root directory in web server (i.e. `/var/www/` or `/var/www/html/` for Apache in Ubuntu or Debian).
Check your HTTP server documentation to locate correct directory.

After downloading, enter to the directory with full source code and run one of these command:

**Development or staging environment:**

```shell
composer install
```

**Production environment:**

```shell
composer install --optimize-autoloader --no-dev
``` 

This will download and install [Laravel](https://laravel.com) engine and all necessary PHP libraries (dependencies).

## Initialize environment

You will need an `.env` file in project's root directory. If installation process doesn't create this `.env` file
automatically, you can use the `.env.example` file as a template to create your own `.env` file:

```shell
cp .env.example .env
```

Once you have a `.env` file, you will need a key stored in this file. Verify in `.env` file if `APP_KEY` key exists and
has a value (the encrypted key for your application). If not, you can generate a new app key by running this command:

```shell
php artisan key:generate
```

Now, modify the following keys in your `.env` file:

```dotenv
APP_NAME=AdminISOL
APP_URL=https://your.application.url

# Integration with BugSnag
BUGSNAG_API_KEY=<your-api-key>
```

Plus, depending on your installation environment, set these additional keys:

**Development or staging environment:**

```dotenv
APP_ENV=local
APP_DEBUG=true
```

**Production environment:**

```dotenv
APP_ENV=production
APP_DEBUG=false
```

## Configuration cache

In **production environment**, you will need to generate cache files for configuration, routes and views:

```shell
# Configuration cache
php artisan config:cache

# Routes cache
php artisan route:cache

# Blade views cache
php artisan view:cache

## Heroicons
php artisan icons:cache
```

If you update a route, view or configuration options, you must re-run the correct command from above list.

In **non-production environments**, this step is optional.

## Database

Create a new database in [MariaDB](https://mariadb.com/).

You should also create a user in MariaDB to access the recently-created database (using `root` user is **not**
recommended).

Now, locate and update the following lines in `.env` file:

```dotenv
DB_HOST=<your-server-IP-or-URL>
DB_PORT=<your-server-port>
DB_DATABASE=<your-database-name>
DB_USERNAME=<your-database-username>
DB_PASSWORD=<your-database-password>
```

Then, execute this command to generate all necessary tables in database:

```shell
# Generate job queue tables
php artisan queue:table

# Generate and populate AdminISOL tables
php artisan migrate  --seed
```

## Automatic renewal notifications

Renewal alerts are generated and sent synchronously by Laravel's scheduler. No queue worker is required. Configure the
schedule time and IANA timezone in `.env`; both values are required, and the task is not registered if either is missing:

```dotenv
RENEWALS_SCHEDULE_TIME=08:00
RENEWALS_SCHEDULE_TIMEZONE=America/Lima
```

Configure the SMTP transport using the credentials supplied by your hosting provider. Do not commit credentials:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=<smtp-host>
MAIL_PORT=<smtp-port>
MAIL_USERNAME=<smtp-username>
MAIL_PASSWORD=<smtp-password>
MAIL_FROM_ADDRESS=<sender-address>
MAIL_FROM_NAME=AdminISOL
```

After changing environment configuration in production, refresh Laravel's configuration cache with `php artisan config:cache`.

The scheduler's `withoutOverlapping` protection needs a persistent cache store that supports locks. The configured
`CACHE_STORE` may use `database` (apply the included `cache` and `cache_locks` migrations) or `file` with writable storage;
do not use the non-persistent `array` store for scheduled runs.

In cPanel, create a cron job that runs Laravel's scheduler every minute. Replace the project and PHP paths with the values
provided by your hosting account:

```shell
* * * * * cd /home/<cpanel-user>/<project-path> && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

The scheduled command generates eligible renewal alerts and then sends pending notifications through SMTP in the same
process. Before enabling it, audit existing `renewables.amount` values: this implementation stores new amounts in cents but
does not convert historical rows whose unit has not been verified. Perform any historical data migration only after that
audit.

## Useful links

* [Deploying Laravel applications](https://laravel.com/docs/10.x/deployment)
* [Environment configuration](https://laravel.com/docs/10.x/configuration)
