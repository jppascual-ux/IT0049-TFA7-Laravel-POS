<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * TFA7 steps 2–5: create and edit users, avatar upload and display.
 */
class UserFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_a_valid_user_is_saved(): void
    {
        $this->post('/users', ['username' => 'cashier3', 'full_name' => 'Joan Aquino'])
            ->assertRedirect('/users')
            ->assertSessionHas('status', 'User added.');

        $this->assertDatabaseHas('users', ['username' => 'cashier3', 'full_name' => 'Joan Aquino', 'avatar' => null]);
    }

    public function test_username_and_full_name_are_required(): void
    {
        $this->from('/users/create')
            ->post('/users', ['username' => '', 'full_name' => ''])
            ->assertRedirect('/users/create')
            ->assertSessionHasErrors(['username', 'full_name']);
    }

    public function test_username_must_be_unique(): void
    {
        User::factory()->create(['username' => 'admin']);

        $this->from('/users/create')
            ->post('/users', ['username' => 'admin', 'full_name' => 'Another Admin'])
            ->assertSessionHasErrors(['username' => 'That username is already taken. Choose another one.'])
            ->assertSessionHasInput('full_name', 'Another Admin');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_editing_keeps_your_own_username_valid_but_not_someone_elses(): void
    {
        $user = User::factory()->create(['username' => 'cashier2']);
        User::factory()->create(['username' => 'manager']);

        $this->put("/users/{$user->id}", ['username' => 'cashier2', 'full_name' => 'Mark V.'])
            ->assertSessionHasNoErrors();

        $this->put("/users/{$user->id}", ['username' => 'manager', 'full_name' => 'Mark V.'])
            ->assertSessionHasErrors('username');
    }

    public function test_the_edit_form_is_pre_filled_and_accepts_files(): void
    {
        $user = User::factory()->create(['username' => 'manager', 'full_name' => 'Grace Tan']);

        $this->get("/users/{$user->id}/edit")
            ->assertOk()
            ->assertSee('value="manager"', false)
            ->assertSee('value="Grace Tan"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="avatar"', false);
    }

    public function test_an_avatar_is_resized_stored_on_the_public_disk_and_only_its_path_saved(): void
    {
        $user = User::factory()->create();

        $this->put("/users/{$user->id}", [
            'username' => $user->username,
            'full_name' => $user->full_name,
            'avatar' => UploadedFile::fake()->image('photo.jpg', 1200, 800),
        ])->assertRedirect('/users')->assertSessionHasNoErrors();

        $path = $user->fresh()->avatar;

        $this->assertMatchesRegularExpression('#^avatars/[0-9a-f-]{36}\.jpg$#', $path);
        Storage::disk('public')->assertExists($path);

        [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($path));
        $this->assertSame([200, 200], [$width, $height]);
    }

    public function test_png_avatars_stay_png(): void
    {
        $user = User::factory()->create();

        $this->put("/users/{$user->id}", ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->image('logo.png', 400, 400)]);

        $this->assertStringEndsWith('.png', $user->fresh()->avatar);
    }

    public function test_a_non_image_file_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from("/users/{$user->id}/edit")
            ->put("/users/{$user->id}", ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors(['avatar' => 'The profile picture must be an image.']);

        $this->assertNull($user->fresh()->avatar);
    }

    public function test_an_image_larger_than_2mb_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->put("/users/{$user->id}", ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->image('big.jpg')->size(2049)])
            ->assertSessionHasErrors(['avatar' => 'The profile picture must not be larger than 2 MB.']);
    }

    public function test_replacing_an_avatar_deletes_the_old_file(): void
    {
        $user = User::factory()->create();
        $upload = fn () => $this->put("/users/{$user->id}", ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->image('a.jpg', 300, 300)]);

        $upload();
        $first = $user->fresh()->avatar;
        $upload();
        $second = $user->fresh()->avatar;

        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);
    }

    public function test_saving_without_a_new_file_keeps_the_current_avatar(): void
    {
        $user = User::factory()->create(['avatar' => 'avatars/existing.jpg']);

        $this->put("/users/{$user->id}", ['username' => $user->username, 'full_name' => 'New Name'])->assertSessionHasNoErrors();

        $this->assertSame('avatars/existing.jpg', $user->fresh()->avatar);
    }

    public function test_the_list_shows_avatars_and_the_placeholder(): void
    {
        $user = User::factory()->create();
        $this->put("/users/{$user->id}", ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->image('p.jpg', 300, 300)]);
        User::factory()->create(['avatar' => null]);

        $this->get('/users')
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($user->fresh()->avatar), false)
            ->assertSee('images/avatar-placeholder.svg', false);
    }
}
