# Plugging things into REM Invest

## 1. The public website

The landing page and the contact page are built. The website and the portal share one Laravel app but not their files.

| Part | Path |
|---|---|
| Routes | `routes/site.php` |
| Controllers | `app/Http/Controllers/Site/` |
| Contact form logic | `app/Services/ContactService.php` |
| Views | `resources/views/site/`, `resources/views/components/site/` |
| Styles | `public/css/site.css`, `public/css/geologica.css` |
| Scripts | `public/js/site.js` |
| Images and logo | `public/images/site/` |
| Contacts, prices, numbers | `config/rem.php` |
| Text | the `site` section in `lang/mk/app.php` and `lang/en/app.php` |

### Adding a page that now says "coming soon"

1. Make `resources/views/site/services.blade.php`, wrapped in `<x-site.layout title="...">`.
2. In `routes/site.php`, take it out of the `soon` list and give it its own route with the same name (`site.services`).
3. Put every text in both language files, then run `php artisan lang:check`.

### Before it goes live

- Replace the sample listings, confirm the numbers in `config/rem.php` with REM, and set `CONTACT_EMAIL` in `.env`.
- Replace the window pictures with 2x exports from Figma (same file names in `public/images/site/`).
- Change `public/robots.txt` (it currently hides everything from search engines).
- Contact messages are also saved in the `contact_messages` table.

### Addresses already taken by the portal

`/login` `/logout` `/password` `/invitation/…` `/lang/…` `/overview` `/invest` `/investments` `/projects`
`/analytics` `/profile` `/admin/…`

For public property listings use something else, for example `/properties`.

### The palette

`public/css/tokens.css` already holds the designers' five colours:

| Token | Value |
|---|---|
| `--brown` | #423425 |
| `--navy` | #0F1D3E |
| `--slate` | #536C7A |
| `--sky` | #B9CBD4 |
| `--ivory` | #E5DFD6 |

- A change there restyles **the website and the portal**.
- A colour only the website needs goes in `site.css`, scoped to it:
  ```css
  body.site { --accent: #a0815c; }
  ```
  Give the body `class="site"` and prefix website classes with `site-`, so no class name means two things.

### Fonts

Lora and Commissioner are self-hosted. If the designers use others, add the `.woff2` files (with their licences)
to `public/fonts/` and declare them in a `site-fonts.css`.

## 2. A property editor with Filament (later)

The portal reads the `projects` and `categories` tables, so an editor only has to write to them.

1. `composer require filament/filament` (check the version that supports Laravel 12 on filamentphp.com).
2. `php artisan filament:install --panels`
3. **Change the panel path**: `/admin` is already used. In the panel provider set `->path('manage')`.
4. Let only active admins in. On `App\Models\User`:
   ```php
   class User extends Authenticatable implements \Filament\Models\Contracts\FilamentUser
   {
       public function canAccessPanel(\Filament\Panel $panel): bool
       {
           return $this->isAdmin() && $this->is_active;
       }
   }
   ```
5. `php artisan make:filament-resource Project`. Watch out for:
   - `invested` and `target_value` are **cents**: divide by 100 when showing, multiply when saving.
   - `target_return` is stored, not calculated: fill it from the two amounts on save.
   - `image` needs three files (`x.jpg`, `x-card.jpg`, `x-thumb.jpg`): resize on upload, as `tools/photo.php` does.
   - Project texts exist twice (`*_en`, `*_mk`).
   - Do not delete a project that has investments; mark it `completed`.
6. Log changes through `App\Services\AuditService`.
7. Then point "Add property" in the navigation (`app/View/Components/Layout.php`) to the Filament page.
