<?php

/*
|--------------------------------------------------------------------------
| Activities shown on the home page and on /tfa/{number}
|--------------------------------------------------------------------------
| Each entry describes what that TFA added to the Laravel POS and where to
| see it. Edit the text here if your own TFA5 or TFA6 covered something else.
*/

return [

    5 => [
        'number' => 5,
        'theme' => 'pages',
        'art' => 'pages',
        'title' => 'Rebuilt in Laravel',
        'tagline' => 'The POS moves from CodeIgniter to Laravel.',
        'summary' => 'TFA5 rebuilt the point-of-sale app in Laravel with Blade layouts: a landing page, an about page, and pages for customer and user accounts.',
        'features' => [
            ['label' => 'Landing page', 'text' => 'Choose an activity to open.', 'route' => 'home', 'icon' => 'layout'],
            ['label' => 'About page', 'text' => 'What the POS is and who built it.', 'route' => 'about', 'icon' => 'layout'],
            ['label' => 'Customer Accounts', 'text' => 'The customer list page.', 'route' => 'customers.index', 'icon' => 'list'],
            ['label' => 'User Accounts', 'text' => 'The user list page.', 'route' => 'users.index', 'icon' => 'list'],
        ],
        'code' => [
            ['file' => 'resources/views/layouts/app.blade.php', 'code' => <<<'BLADE'
<body>
    @include('layouts.navigation')

    <main>
        {{ $slot }}
    </main>
</body>
BLADE],
        ],
    ],

    6 => [
        'number' => 6,
        'theme' => 'data',
        'art' => 'data',
        'title' => 'Records in MySQL',
        'tagline' => 'Customers and users are stored in a real database.',
        'summary' => 'Records live in MySQL. Migrations define the tables, Eloquent models read them, and seeders fill in sample data.',
        'features' => [
            ['label' => 'Customer Accounts', 'text' => 'Read from the customers table with Eloquent.', 'route' => 'customers.index', 'icon' => 'database'],
            ['label' => 'User Accounts', 'text' => 'Read from the users table with Eloquent.', 'route' => 'users.index', 'icon' => 'database'],
        ],
        'code' => [
            ['file' => 'database/migrations/2026_12_01_000000_create_customers_table.php', 'code' => <<<'PHP'
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('full_name', 100);
    $table->string('email', 100);
    $table->string('phone', 20)->nullable();
    $table->timestamps();
});
PHP],
        ],
    ],

    7 => [
        'number' => 7,
        'theme' => 'form',
        'art' => 'avatar',
        'title' => 'Making it editable',
        'tagline' => 'Forms that check before they save, and profile pictures.',
        'summary' => 'TFA7 added forms to create and edit customers and users. Laravel validates every submission and brings back your input with clear errors. Users get a profile picture that is cropped into a thumbnail and stored on the public disk.',
        'features' => [
            ['label' => 'New customer', 'text' => 'Full name required; email required and valid.', 'route' => 'customers.create', 'icon' => 'plus'],
            ['label' => 'New user', 'text' => 'Username required and unique; full name required.', 'route' => 'users.create', 'icon' => 'plus'],
            ['label' => 'Edit a customer', 'text' => 'The form opens pre-filled with the saved record.', 'route' => 'customers.edit', 'params' => ['customer' => 1], 'icon' => 'pencil'],
            ['label' => 'Upload a profile picture', 'text' => 'JPG, PNG or WebP up to 2 MB, cropped to 200 × 200.', 'route' => 'users.edit', 'params' => ['user' => 4], 'icon' => 'image'],
        ],
        'outcomes' => [
            ['text' => 'Build and validate Laravel forms for creating new records.', 'where' => 'StoreCustomerRequest, StoreUserRequest'],
            ['text' => 'Redisplay a form with validation errors and the user’s old input.', 'where' => '$errors + old() in customers/_form, users/_form'],
            ['text' => 'Implement an edit and update workflow for existing records.', 'where' => 'edit() and update() in both controllers'],
            ['text' => 'Accept, validate, prepare and store an uploaded image using the Storage facade.', 'where' => "AvatarService → Storage::disk('public')"],
        ],
        'requirements' => [
            ['text' => 'Create Customer form (/customers/create): full_name required, email required and valid.', 'evidence' => 'StoreCustomerRequest', 'route' => 'customers.create'],
            ['text' => 'Create User form (/users/create): username required and unique, full_name required.', 'evidence' => 'StoreUserRequest', 'route' => 'users.create'],
            ['text' => 'Edit pages pre-fill the existing record and update it on submit.', 'evidence' => 'customers.edit / users.edit → update()', 'route' => 'customers.edit', 'params' => ['customer' => 1]],
            ['text' => 'avatar column added by a migration; the image is validated (≤ 2 MB), turned into a thumbnail with Intervention Image, stored with Storage::disk(\'public\'), and only its path is saved.', 'evidence' => '2026_12_01_000100_add_avatar_to_users_table, AvatarService', 'route' => 'users.edit', 'params' => ['user' => 4]],
            ['text' => 'User Accounts shows each avatar, or a placeholder when there is none.', 'evidence' => 'User::avatarUrl()', 'route' => 'users.index'],
        ],
        'code' => [
            ['file' => 'app/Http/Requests/UpdateUserRequest.php', 'code' => <<<'PHP'
return [
    'username'  => ['required', 'string', 'min:3', 'max:50', 'alpha_dash',
                    Rule::unique('users', 'username')->ignore($this->route('user'))],
    'full_name' => ['required', 'string', 'max:100'],
    'avatar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
];
PHP],
            ['file' => 'app/Services/AvatarService.php', 'code' => <<<'PHP'
$image = ImageManager::usingDriver(Driver::class)   // Intervention Image (GD)
    ->decodePath($file->getRealPath())
    ->cover(200, 200);                                // centred square thumbnail

$path = 'avatars/'.Str::uuid().'.jpg';

Storage::disk('public')->put($path, (string) $image->encode(new JpegEncoder(quality: 85)));

return $path;                                   // only the path goes in users.avatar
PHP],
        ],
    ],

];
