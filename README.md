# JobBridge

JobBridge is a local career workspace for tracking job opportunities through saved, applied, interview, offer and closed stages. Its scope was inferred from the portfolio name because the supplied specification ends before this project.

## Setup

Install PHP 8.3, Composer, Node.js 22 or later, and MySQL.

1. Run `composer install` and copy `.env.example` to `.env`.
2. Configure the MySQL database in `.env`, then run `php artisan key:generate` and `php artisan migrate`.
3. Run `npm ci` and `npm run build`.
4. Run `php artisan serve` and open the displayed local address.

For development, use `npm run dev` alongside the PHP server. The current workspace is shared by all visitors to the application. Keep this alpha on a trusted local machine.

## Features

Create, edit and delete opportunities, search by title or company, track work mode and follow up dates, and view the pipeline by stage.

## Verification

Run `php artisan test` and `npm run build`. The feature tests use SQLite when configured in `phpunit.xml`. MySQL acceptance verification remains necessary.

## License

MIT, by Kevin Hakizimana.
