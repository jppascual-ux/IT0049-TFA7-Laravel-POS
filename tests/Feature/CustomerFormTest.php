<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TFA7 steps 1 and 3: create and edit customers with validation.
 */
class CustomerFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_create_form_loads(): void
    {
        $this->get('/customers/create')->assertOk()->assertSee('New customer');
    }

    public function test_a_valid_customer_is_saved(): void
    {
        $this->post('/customers', ['full_name' => 'Juan Dela Cruz', 'email' => 'juan@email.com', 'phone' => '0917 123 4567'])
            ->assertRedirect('/customers')
            ->assertSessionHas('status', 'Customer added.');

        $this->assertDatabaseHas('customers', ['full_name' => 'Juan Dela Cruz', 'email' => 'juan@email.com']);
    }

    public function test_full_name_and_email_are_required(): void
    {
        $this->from('/customers/create')
            ->post('/customers', ['full_name' => '', 'email' => ''])
            ->assertRedirect('/customers/create')
            ->assertSessionHasErrors(['full_name', 'email']);

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_an_invalid_email_is_rejected_and_old_input_is_kept(): void
    {
        $this->from('/customers/create')
            ->post('/customers', ['full_name' => 'Juan Dela Cruz', 'email' => 'juan.delacruz'])
            ->assertRedirect('/customers/create')
            ->assertSessionHasErrors('email')
            ->assertSessionHasInput('full_name', 'Juan Dela Cruz');

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_the_redisplayed_form_shows_the_error_and_old_input(): void
    {
        $this->followingRedirects()
            ->from('/customers/create')
            ->post('/customers', ['full_name' => 'Juan Dela Cruz', 'email' => 'juan.delacruz'])
            ->assertOk()
            ->assertSee('value="Juan Dela Cruz"', false)
            ->assertSee('value="juan.delacruz"', false)
            ->assertSee('The email field must be a valid email address.');
    }

    public function test_the_edit_form_is_pre_filled(): void
    {
        $customer = Customer::factory()->create(['full_name' => 'Ana Cruz', 'email' => 'ana@email.com']);

        $this->get("/customers/{$customer->id}/edit")
            ->assertOk()
            ->assertSee('value="Ana Cruz"', false)
            ->assertSee('value="ana@email.com"', false);
    }

    public function test_update_saves_changes(): void
    {
        $customer = Customer::factory()->create();

        $this->put("/customers/{$customer->id}", ['full_name' => 'Ana Cruz-Lim', 'email' => 'ana.lim@email.com', 'phone' => null])
            ->assertRedirect('/customers')
            ->assertSessionHas('status', 'Changes saved.');

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'full_name' => 'Ana Cruz-Lim', 'email' => 'ana.lim@email.com']);
    }

    public function test_update_rejects_invalid_input(): void
    {
        $customer = Customer::factory()->create(['full_name' => 'Ana Cruz']);

        $this->from("/customers/{$customer->id}/edit")
            ->put("/customers/{$customer->id}", ['full_name' => '', 'email' => 'nope'])
            ->assertRedirect("/customers/{$customer->id}/edit")
            ->assertSessionHasErrors(['full_name', 'email']);

        $this->assertSame('Ana Cruz', $customer->fresh()->full_name);
    }
}
