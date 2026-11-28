# ForgeCMS Laravel starter

This overlay targets a fresh Laravel 12 or 13 project. Configure PHP, Composer, the DOM extension and the database driver required by your Laravel version. The browser studio and the exported Laravel application run separately.

## Install on Ubuntu

1. Create a fresh application with Composer and extract this ZIP into its root. Run `composer require livewire/livewire:^4.4.9` in the project root and add `App\Providers\ForgeUiServiceProvider::class` to the array in bootstrap/providers.php. Set APP_NAME and DB_CONNECTION in .env. Configure database credentials when using MySQL or PostgreSQL. For SQLite, create database/database.sqlite.
2. In routes/web.php replace the default welcome route with `require __DIR__.'/forge.php';`. The web middleware group provides session and CSRF protection for admin writes.
3. On a fresh project set a unique APP_KEY using `php artisan key:generate`. Back it up securely. Existing encrypted data depends on its key.
4. Set FORGE_ADMIN_USER. Generate a strong password hash in `php artisan tinker` with `Illuminate\Support\Facades\Hash::make('replace-with-your-unique-password')`. Set FORGE_ADMIN_PASSWORD_HASH to the resulting hash in single quotes in .env.
5. Run `php artisan migrate` and `php artisan db:seed --class=ForgeSeeder`. The seed file contains the original public page content in plaintext. Move it to secure offline storage after successful seeding. Record collections start empty. Tables explicitly selected under Publish live tables show their latest 100 records on the corresponding public page. Record changes invalidate its ETag in the same database transaction.
6. Open / for published pages and /forge-admin for the private content editor. In local development use `php artisan serve`. Filter pages, select a record collection, and create, edit or delete its records.

## Development tools

With Composer, PHP and Node.js installed, run `sh scripts/setup-forge-dev.sh` in your development copy. This installs Laravel Boost as a dev dependency, runs its interactive MCP installer, installs the TypeScript build tools and builds the admin client. Select your preferred editor during Boost setup. MCP runs locally through Artisan. Keep production installs free of dev dependencies. Run `node scripts/build-forge.mjs` after changing TypeScript or enabling code protection; keep the generated public/forge-build and private storage/app/forge-client.json together. The export includes a working prebuilt admin filter.

## Template mapping

Review forge-manifest.json for the profile, original filenames and selected collections. Each selected table or form generates a validated, encrypted record collection with private CRUD screens. Edit collection definitions in storage/app/forge-resources.json before adding records. Clear or rebuild Laravel configuration after changing the schema. Stable field keys link stored values to labels. Imported public forms and scripts are inert. Wire trusted components to authenticated, authorized endpoints when implementing sales, stock, listing publication or case workflows. A client-rendered SPA may need exported HTML snapshots.

## Admin UI

The admin directory uses Livewire 4 and original Blade components under resources/views/components/forge. It pages through the database or the compiled route manifest in batches of 25. The admin serves its own prefixed Tailwind v4 utilities and CSP-compatible Livewire client. Public templates keep their own CSS and JavaScript.

The compiled CSS is included. After changing an admin component, run `npm ci --prefix resources/forge-ui` and `npm run build --prefix resources/forge-ui` in the Laravel source tree. When deploying to the Hostinger split layout, copy the rebuilt public/forge-build/admin-ui.css into the sibling public_html/forge-build directory.

## Code protection

The optional module mangles identifiers and removes source maps from the generated client and produces separate protected copies of imported JavaScript during the development build. Inspect the original path mapping in the manifest. Original and transformed imported scripts stay outside public/. Imported scripts are standalone build inputs; frameworks with module graphs, JSX, or bundler-specific imports need their original build pipeline. Browser-delivered code can be inspected and copied. Keep proprietary business rules, keys and credentials server-side.

## Production and cache

Serve HTTPS with the document root set to Laravel's public/ directory, APP_ENV=production, APP_DEBUG=false and SESSION_SECURE_COOKIE=true. Set trusted proxy configuration for your actual TLS terminator if needed. Deploy with `composer install --no-dev --optimize-autoloader` and `php artisan optimize`. For multiple app instances use shared session and rate-limit cache stores. Laravel's APP_KEY protects page HTML and record payloads at rest. Slugs, titles, descriptions and other routing metadata remain readable. The local studio uses this browser's IndexedDB. Use device-level protection for local projects and downloaded archives.

Published pages use revision-based ETags. An unchanged page can return HTTP 304 without loading or decrypting its HTML. Content-addressed media may be cached for one year. Admin responses are private and no-store. Large HTML requires sufficient browser memory and free storage. For very large pages, size the PHP memory limit, database packet/column limits, proxy body limit and PHP post_max_size for both seed and admin edits. Ciphertext is larger than its input. The hosted studio import processes files locally and requires no server upload setting.

## Other modules

Pages, SEO metadata, navigation edits and the basic admin editor are included. Live chat, blog workflows, visual builders, mega-menu management and ad delivery remain module configuration and implementation briefs. Find each project's choices in MODULES.md.

Workspace database preference: mysql.
