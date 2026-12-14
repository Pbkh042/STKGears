# STKGears on Vercel with MySQL

The Vercel container runs PHP 8.4 with FrankenPHP. All application data and
shared production sessions use MySQL. Configure a managed MySQL server that
accepts connections from the Vercel deployment before publishing.

## Vercel setup

1. Connect this project to a Git repository in Vercel. Use the repository root
   as the project root and `Dockerfile.vercel` as the Dockerfile.
2. Create a dedicated database and least-privilege application user on a
   managed MySQL provider. Import `sql/stkgear.sql` into that database.
3. Add these Production environment variables in Vercel:
   `APP_ENV=production`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`,
   `DB_SSL_CA_PEM`, and `SESSION_LIFETIME=7200`. Mark credentials and the CA
   certificate as sensitive. The app requires verified TLS for production DB
   connections.
4. Redeploy after saving environment variables. Check `/health`, then verify
   product browsing, account login, order creation and admin order management.

## Local XAMPP

The local defaults use MySQL at `127.0.0.1:3306`, database `stkgear`, and user
`root` without a password. Import `sql/stkgear.sql`, start Apache and MySQL, then
open the project through the local PHP server or Apache.

## Data migration

Production MySQL starts as a separate database. Existing accounts, products,
and orders must be exported from the previous data store and imported into the
matching MySQL tables before switching production traffic.
