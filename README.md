# JobBridge

JobBridge is a recruitment workspace with published job discovery, candidate profiles, CV versions, applications, a recruitment pipeline and interview records.

## Setup

Use PHP 8.3, Composer, Node.js 22 or later, and MySQL.

1. Run `composer install` and copy `.env.example` to `.env`.
2. Configure MySQL in `.env`, then run `php artisan key:generate` and `php artisan migrate`.
3. Run `npm ci` and `npm run build`.
4. Start `php artisan serve` and open the displayed address.

For frontend development, run `npm run dev` alongside the PHP server.

## Workflows

Create a company and publish a job. Add a candidate and CV version, then submit an application from Discover. The recruitment board records stage changes and supports interview scheduling and feedback. Duplicate applications are rejected.

This alpha uses a shared local workspace. Account roles, file uploads, notifications, company verification and several other requirements remain incomplete. Legacy job tracker tables are retained when upgrading.

## Verification

Run `php artisan test` and `npm run build`. The recruitment workflow has been exercised on SQLite. MySQL acceptance verification remains outstanding.

## License

MIT, by Kevin Hakizimana.
