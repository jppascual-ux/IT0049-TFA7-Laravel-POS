# IT0049 – TFA7: Making It Editable
### Forms, Validation, and File Upload in Laravel (POS)

| | |
|---|---|
| **Course** | IT0049 – Web System Technologies |
| **Activity** | Technical Formative Assessment 7 |
| **Student** | Jose Luis P. Pascual |
| **Section** | TX33 |
| **Professor** | Mar Eli Sagsagat |
| **Live demo** | https://your-tfa7-subdomain.infinityfreeapp.com |
| **Repository** | https://github.com/jppascual-ux/IT0049-TFA7-Laravel-POS |

The point-of-sale app in **Laravel 13**, continuing from TFA6. TFA7 adds:

- Forms to **create and edit** customer and user accounts.
- **Validation** that redisplays the form with errors and your old input.
- **Profile pictures:**
  - Validated as an image of 2 MB or less.
  - Cropped into a 200 × 200 thumbnail with **Intervention Image**.
  - Stored with **`Storage::disk('public')`**.
  - Saved in the `avatar` column as a **path only**.

The home page lets you choose which activity to open (TFA5–TFA7).

![Home page](docs/screenshots/home-desktop.png)

---

## Contents

1. [What TFA7 adds](#1-what-tfa7-adds)
2. [Screenshots](#2-screenshots)
3. [Requirements](#3-requirements)
4. [Run it on your computer](#4-run-it-on-your-computer)
5. [Test it](#5-test-it)
6. [Push to GitHub](#6-push-to-github)
7. [Deploy to InfinityFree](#7-deploy-to-infinityfree)
8. [How it works](#8-how-it-works)
9. [Routes](#9-routes)
10. [Project structure](#10-project-structure)
11. [Activity checklist](#11-activity-checklist)
12. [Troubleshooting](#12-troubleshooting)
13. [References](#13-references)

---

## 1. What TFA7 adds

| Laboratory step | What was done |
|---|---|
| 1. Create Customer form `/customers/create` | `full_name` required, `email` required and valid (`StoreCustomerRequest`). Phone is optional. |
| 2. Create User form `/users/create` | `username` required and **unique**, `full_name` required (`StoreUserRequest`). |
| 3. Edit pages | `/customers/{id}/edit` and `/users/{id}/edit` open **pre-filled** and **update** on submit. On edit, keeping your own username is allowed; taking someone else's is not. |
| 4. Avatar upload | See the steps below this table. |
| 5. Avatars on User Accounts | Each user's thumbnail is shown, or a **placeholder** (`public/images/avatar-placeholder.svg`) when there is none. |

**How step 4 (avatar upload) works:**
1. A migration (`add_avatar_to_users_table`) adds the `avatar` column.
2. The edit form has a file input: `enctype="multipart/form-data"`, with a live preview and drag and drop.
3. The file is validated as `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (2 MB).
4. `AvatarService` uses Intervention Image to `cover(200, 200)` a centred square.
5. It stores the result with `Storage::disk('public')->put('avatars/<uuid>.jpg', …)`.
6. **Only the path** goes into `users.avatar`.
7. Replacing a picture deletes the old file.

When validation fails, Laravel redirects back automatically. The forms show each message under
its field (`$errors`) and refill every box with what you typed (`old()`).

## 2. Screenshots

### Validation: errors shown, old input kept
| New customer: invalid email | New user: username taken, name missing |
|---|---|
| ![Customer errors](docs/screenshots/customer-errors-desktop.png) | ![User errors](docs/screenshots/user-errors-desktop.png) |

| Phone | Saved (toast) | Edit customer (pre-filled) |
|---|---|---|
| ![Customer errors phone](docs/screenshots/customer-errors-mobile.png) | ![Customer added](docs/screenshots/customer-added-desktop.png) | ![Edit customer](docs/screenshots/customer-edit-desktop.png) |

### Avatar upload
| Edit user: photo chosen, live preview | Wrong file type rejected |
|---|---|
| ![Edit user preview](docs/screenshots/user-edit-preview-desktop.png) | ![Avatar error](docs/screenshots/user-avatar-error-desktop.png) |

### User Accounts: thumbnails and placeholders
| Desktop | Phone | After saving |
|---|---|---|
| ![Users](docs/screenshots/users-desktop.png) | ![Users phone](docs/screenshots/users-mobile.png) | ![Saved](docs/screenshots/user-saved-toast-mobile.png) |

### More
| TFA7 page | Customer Accounts | Phone menu | Home (phone) |
|---|---|---|---|
| ![TFA7](docs/screenshots/tfa7-desktop.png) | ![Customers](docs/screenshots/customers-desktop.png) | ![Menu](docs/screenshots/menu-mobile.png) | ![Home phone](docs/screenshots/home-mobile.png) |

## 3. Requirements

| Tool | Version | Where |
|---|---|---|
| PHP | **8.3 or newer**, with `gd`, `pdo_mysql`, `mbstring`, `fileinfo`, `intl` | XAMPP 8.3: https://www.apachefriends.org |
| Composer | 2.x | https://getcomposer.org/download |
| Node.js | 20 or newer (LTS) | https://nodejs.org |
| MySQL / MariaDB | any recent | included in XAMPP |

All free. `gd` is what Intervention Image uses to make the thumbnails. In XAMPP, make sure
`extension=gd` is not commented out in `php.ini`.

## 4. Run it on your computer

1. **Get the code:**
   ```bash
   git clone https://github.com/jppascual-ux/IT0049-TFA7-Laravel-POS.git
   cd IT0049-TFA7-Laravel-POS
   ```
2. **Install the packages and build the CSS/JS:**
   ```bash
   composer install
   npm install
   npm run build
   ```
3. **Create the settings file:**
   ```bash
   copy .env.example .env        # Windows (use "cp" on macOS/Linux)
   php artisan key:generate
   ```
   `.env.example` is set for XAMPP: database `pos_tfa7`, user `root`, no password.
4. **Create the database:**
   1. Start **Apache** and **MySQL** in XAMPP.
   2. In http://localhost/phpmyadmin create a database named `pos_tfa7`
      (collation `utf8mb4_unicode_ci`).
   3. Then run:
      ```bash
      php artisan migrate --seed
      ```
      Or import `database/sql/pos_tfa7.sql` in phpMyAdmin instead.
5. **Make uploaded pictures reachable from the browser** (one time):
   ```bash
   php artisan storage:link
   ```
   This links `public/storage` to `storage/app/public`, where `Storage::disk('public')` saves
   files.
6. **Run it:**
   ```bash
   php artisan serve
   ```
   Open http://localhost:8000.

## 5. Test it

### Automated
```bash
php artisan test
```
Expected: **24 passed**.

| Test file | What it proves |
|---|---|
| `tests/Feature/CustomerFormTest.php` | Valid customers are saved. Full name and email are required. A bad email is rejected. The redisplayed form shows the error **and the old input**. Edit is pre-filled. Update saves, and invalid updates are rejected. |
| `tests/Feature/UserFormTest.php` | Username and full name are required, and the username must be unique (keeping your own is fine on edit). The edit form accepts files. A JPG becomes a **200 × 200** file on the **public disk** with only its **path** in the database. PNGs stay PNG. Non-images and files over 2 MB are rejected. Replacing deletes the old file. No file keeps the current avatar. The list shows thumbnails and placeholders. |
| `tests/Feature/PagesTest.php` | Every page loads. Unknown records return 404. |

### By hand
| # | Do this | Expected |
|---|---|---|
| 1 | **New customer** → save with everything empty | "The full name field is required." and "The email field is required." |
| 2 | Name `Juan Dela Cruz`, email `juan.delacruz` → **Add customer** | Email error, and **Juan Dela Cruz** is still in the box |
| 3 | Fix the email → **Add customer** | "Customer added." and the customer appears in the list |
| 4 | **Edit** any customer | The form opens pre-filled. Change the phone → **Save changes** → "Changes saved." |
| 5 | **New user** with username `admin` | "That username is already taken. Choose another one." |
| 6 | **Edit** a user and keep the same username → **Save changes** | Saves without a "taken" error |
| 7 | **Edit** a user → choose a `.gif` or `.pdf` → **Save changes** | "The profile picture must be a JPG, PNG or WebP image." / "…must be an image." |
| 8 | Choose a photo over 2 MB | "The profile picture must not be larger than 2 MB." |
| 9 | Choose a normal JPG/PNG | The preview changes at once. After saving, **User Accounts** shows the round thumbnail |
| 10 | In phpMyAdmin, look at `users.avatar` | Only a path like `avatars/9b1e….jpg`; the file is in `storage/app/public/avatars/` |

## 6. Push to GitHub

1. On GitHub: **+ → New repository** → name `IT0049-TFA7-Laravel-POS` → **Public** → leave
   README, `.gitignore` and license **unticked** → **Create repository**.
2. In the project folder (VS Code → Terminal):
   ```bash
   git init
   git add .
   git status        # .env, vendor/, node_modules/ and public/storage must NOT be listed
   git commit -m "TFA7: create/edit forms, validation, avatar upload with Storage and Intervention Image"
   git branch -M main
   git remote add origin https://github.com/jppascual-ux/IT0049-TFA7-Laravel-POS.git
   git push -u origin main
   ```
   If Git says `remote origin already exists`, run
   `git remote set-url origin https://github.com/jppascual-ux/IT0049-TFA7-Laravel-POS.git` and
   push again.
3. When the site is live, replace `your-tfa7-subdomain` at the top of this README, then run
   `git add README.md`, `git commit -m "Add live demo link"` and `git push`.

## 7. Deploy to InfinityFree

InfinityFree has no command line, so upload the copy that is **already installed**: the
**InfinityFree package** (`IT0049-TFA7-InfinityFree-upload`). It has `vendor/` and
`public/build/`. The root `.htaccess` sends every request into `public/` and blocks `.env`,
`composer.json` and SQL files.

> **Why there's a `PUBLIC_DISK_IN_PUBLIC` setting.**
> `php artisan storage:link` makes a shortcut (symlink) that InfinityFree can't create. With
> `PUBLIC_DISK_IN_PUBLIC=true`, the same `Storage::disk('public')` saves straight into
> `public/storage/`. The picture URLs stay exactly the same: `/storage/avatars/…`.

### Step 1: Hosting account
1. Register at https://www.infinityfree.com.
2. **Create Account** → free subdomain → wait until **Active**.
3. **Control Panel → PHP Version → PHP 8.3**.

### Step 2: Database
1. **Control Panel → MySQL Databases** → create one (e.g. `pos`).
2. Note the **MySQL Hostname**, **DB Name** and **Username**. The password is your hosting
   account password.
3. **Admin** (phpMyAdmin) → select the database → **Import** → `database/sql/pos_tfa7.sql` →
   **Go**.

### Step 3: Settings
1. Open `.env.infinityfree`. It already has a secure `APP_KEY` and `PUBLIC_DISK_IN_PUBLIC=true`.
2. Fill in every value marked **CHANGE**: `APP_URL` (https, no `/` at the end), `DB_HOST`,
   `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

### Step 4: Upload with FileZilla
1. **FTP Details** in InfinityFree: host `ftpupload.net`, your username and password, port `21`.
2. In FileZilla turn on **Server → Force showing hidden files**.
3. Open `htdocs/` and delete its default files.
4. Upload **everything inside** the package folder into `htdocs/`. That's about 6,900 files;
   retry any **Failed transfers**.
5. Rename `htdocs/.env.infinityfree` to **`.env`**.
6. Set permissions to `755` (right-click → **File permissions** → **Recurse into
   subdirectories** → **Apply to directories only**) on:
   - `htdocs/storage`
   - `htdocs/bootstrap/cache`
   - `htdocs/public/storage` (this is where avatars are written)

```
htdocs/
├── .htaccess        ← sends every request to public/
├── .env             ← renamed from .env.infinityfree
├── app/  bootstrap/  config/  database/  resources/  routes/  storage/  vendor/
└── public/
    ├── index.php, build/ (CSS/JS), images/avatar-placeholder.svg
    └── storage/avatars/   ← uploaded thumbnails (must be writable)
```

### Step 5: Check it
1. Open your site and choose **TFA7**.
2. Add a customer with a bad email → error and old input.
3. Edit a user, upload a photo → the thumbnail shows in **User Accounts**.

## 8. How it works

### Validation (Form Requests)
```php
// app/Http/Requests/StoreCustomerRequest.php
'full_name' => ['required', 'string', 'max:100'],
'email'     => ['required', 'string', 'email', 'max:100'],

// app/Http/Requests/StoreUserRequest.php
'username'  => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
'full_name' => ['required', 'string', 'max:100'],

// app/Http/Requests/UpdateUserRequest.php
'username'  => [..., Rule::unique('users', 'username')->ignore($this->route('user'))],
'avatar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],   // 2 MB
```
If any rule fails, Laravel redirects back before the controller runs, with `$errors` and the
old input in the session.

### Old input and errors in the form
```blade
<x-text-input id="email" name="email" type="email"
              :value="old('email', $customer->email)"
              :invalid="$errors->has('email')" />
<x-input-error :messages="$errors->get('email')" />
```
`old('email', $customer->email)` means: what you just typed if the form came back with errors,
otherwise the saved value (on edit), otherwise empty (on create).

### Preparing and storing the avatar (`app/Services/AvatarService.php`)
```php
$image = ImageManager::usingDriver(Driver::class)   // Intervention Image 4, GD driver
    ->decodePath($file->getRealPath())
    ->cover(200, 200);                                // centred square thumbnail

$path = 'avatars/'.Str::uuid().'.jpg';                // random, unguessable name
Storage::disk('public')->put($path, (string) $image->encode(new JpegEncoder(quality: 85)));

return $path;                                         // saved in users.avatar
```

### Showing it (`app/Models/User.php`)
```php
public function avatarUrl(): string
{
    if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
        return Storage::disk('public')->url($this->avatar);   // /storage/avatars/…
    }

    return asset('images/avatar-placeholder.svg');
}
```

## 9. Routes

Each route is written out by hand in `routes/web.php`. TFA8 later replaces these with
`Route::resource()`.

| Method | URL | Name | Action |
|---|---|---|---|
| GET | `/` | `home` | `ActivityController@index` |
| GET | `/tfa/{number}` | `tfa.show` | `ActivityController@show` |
| GET | `/about` | `about` | view |
| GET | `/customers` | `customers.index` | `CustomerController@index` |
| GET | `/customers/create` | `customers.create` | `CustomerController@create` |
| POST | `/customers` | `customers.store` | `CustomerController@store` |
| GET | `/customers/{customer}/edit` | `customers.edit` | `CustomerController@edit` |
| PUT | `/customers/{customer}` | `customers.update` | `CustomerController@update` |
| GET | `/users` | `users.index` | `UserController@index` |
| GET | `/users/create` | `users.create` | `UserController@create` |
| POST | `/users` | `users.store` | `UserController@store` |
| GET | `/users/{user}/edit` | `users.edit` | `UserController@edit` |
| PUT | `/users/{user}` | `users.update` | `UserController@update` |

## 10. Project structure

```
app/
├── Http/
│   ├── Controllers/CustomerController.php, UserController.php, ActivityController.php
│   └── Requests/StoreCustomerRequest.php, UpdateCustomerRequest.php,
│                StoreUserRequest.php, UpdateUserRequest.php
├── Models/Customer.php, User.php          ← User::avatarUrl()
└── Services/AvatarService.php             ← Intervention Image + Storage::disk('public')
config/
├── activities.php                         ← text of the TFA5–TFA7 pages
└── filesystems.php                        ← public disk (PUBLIC_DISK_IN_PUBLIC option)
database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php          (username, full_name)
│   ├── 2026_12_01_000000_create_customers_table.php
│   └── 2026_12_01_000100_add_avatar_to_users_table.php   ← TFA7
├── seeders/UserSeeder.php, CustomerSeeder.php, DatabaseSeeder.php
├── factories/
└── sql/pos_tfa7.sql                       ← MySQL export
public/images/avatar-placeholder.svg
resources/
├── css/app.css, js/app.js                 ← design, avatar preview / drag and drop
└── views/
    ├── customers/index, create, edit, _form
    ├── users/index, create, edit, _form
    ├── partials/error-summary, search, pagination, art/
    └── layouts/, components/, home, about, tfa/show
routes/web.php
tests/Feature/CustomerFormTest.php, UserFormTest.php, PagesTest.php
docs/screenshots/
.htaccess                                  ← InfinityFree: route requests into public/
```

## 11. Activity checklist

| Requirement | Done | Where |
|---|---|---|
| Create Customer form validates `full_name` (required) and `email` (required, valid) | ✅ | `/customers/create`, `StoreCustomerRequest` |
| Create User form validates `username` (required, unique) and `full_name` (required) | ✅ | `/users/create`, `StoreUserRequest` |
| Edit pages pre-fill and update, for customers and users | ✅ | `edit()` / `update()` |
| `avatar` column added via a migration | ✅ | `2026_12_01_000100_add_avatar_to_users_table.php` |
| File input on the user edit form; image, max 2 MB | ✅ | `users/edit.blade.php`, `UpdateUserRequest` |
| Display-ready thumbnail with an image package | ✅ | Intervention Image `cover(200, 200)` |
| Stored with `Storage::disk('public')`; only the path saved | ✅ | `AvatarService`, `users.avatar` |
| Avatar or placeholder on User Accounts | ✅ | `User::avatarUrl()` |
| GitHub repo with migrations, seeders **and** a database export | ✅ | `database/` |
| Hosted, working version | ✅ | Live demo link at the top |

| Rubric | How it's met |
|---|---|
| Functionality & Requirements (40) | All five steps work, and each is linked from the TFA7 page |
| Code Structure & Organization (25) | Thin controllers; validation in Form Requests; image work in `AvatarService`; shared `_form` views |
| Form Validation & File Handling (20) | Clear field errors, `old()` input kept; file checked by type and size, resized, stored on the public disk, path only in the database |
| Documentation & Submission (15) | This README, screenshots, migrations, seeders, SQL export, 24 tests, live link |

## 12. Troubleshooting

| Problem | Fix |
|---|---|
| "GD PHP extension must be installed" or uploads fail locally | In XAMPP's `php.ini` remove the `;` before `extension=gd`, then restart Apache |
| Uploaded pictures show as broken images locally | Run `php artisan storage:link` |
| Pictures broken on InfinityFree | `PUBLIC_DISK_IN_PUBLIC=true` must be in `.env`, and `public/storage` must be `755` |
| "The profile picture could not be uploaded" | The file is bigger than PHP's own upload limit. Keep it under 2 MB |
| White page or 500 error on InfinityFree | Set `APP_DEBUG=true` in `htdocs/.env` for a moment to read the error, then back to `false` |
| `SQLSTATE[HY000] [2002]` / Access denied | Check the four `DB_` values; on InfinityFree the host is `sqlXXX.infinityfree.com` |
| "419 Page Expired" | The page sat open too long. Reload and submit again |
| No styling | `public/build/` wasn't uploaded, or `APP_URL` is wrong |

## 13. References

- Laravel Documentation — Validation: https://laravel.com/docs/13.x/validation
- Laravel Documentation — File Storage: https://laravel.com/docs/13.x/filesystem
- Intervention Image 4 — Resizing and cropping: https://image.intervention.io/v4
