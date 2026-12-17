<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_navbar_shows_login_and_signup_links_when_guest(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('Sign Up')
            ->assertSee('logo-sejahtera.png?v=2');

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('Sign Up')
            ->assertSee('logo-sejahtera.png?v=2');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('Sign Up')
            ->assertSee('logo-sejahtera.png?v=2');
    }

    public function test_login_page_has_no_category_selector_and_shows_signup_tab(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Kategori Login')
            ->assertSee('Login')
            ->assertSee('Sign Up')
            ->assertSee('logo-sejahtera.png?v=2');

        $this->get(route('signup'))
            ->assertOk()
            ->assertSee('Sign Up Customer')
            ->assertSee('logo-sejahtera.png?v=2');
    }

    public function test_customer_signup_persists_to_database_and_redirects_to_home(): void
    {
        $response = $this->post(route('signup.post'), [
            'name' => 'Siti Aisyah',
            'email' => 'siti.test@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'name' => 'Siti Aisyah',
            'email' => 'siti.test@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_login_auto_redirects_customer_admin_and_owner_without_category_input(): void
    {
        $customer = User::create([
            'name' => 'Andi Test',
            'email' => 'andi.test@example.com',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'secret123',
        ]);

        $this->post(route('login.post'), [
            'email' => $customer->email,
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($customer);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee($customer->name)
            ->assertDontSee('(Customer)');

        $this->post(route('logout'))->assertRedirect(route('home'));

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin.test@example.com',
            'role' => User::ROLE_ADMIN,
            'password' => 'secret123',
        ]);

        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Page Admin')
            ->assertSee('logo-sejahtera.png?v=2');

        $this->get(route('owner.dashboard'))->assertForbidden();
        $this->post(route('logout'))->assertRedirect(route('home'));

        $owner = User::create([
            'name' => 'Owner Test',
            'email' => 'owner.test@example.com',
            'role' => User::ROLE_OWNER,
            'password' => 'secret123',
        ]);

        $this->post(route('login.post'), [
            'email' => $owner->email,
            'password' => 'secret123',
        ])->assertRedirect(route('owner.dashboard'));

        $this->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Page Owner')
            ->assertSee('logo-sejahtera.png?v=2');

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_login_rejects_wrong_password(): void
    {
        $customer = User::create([
            'name' => 'Budi Test',
            'email' => 'budi.test@example.com',
            'role' => User::ROLE_CUSTOMER,
            'password' => 'secret123',
        ]);

        $this->post(route('login.post'), [
            'email' => $customer->email,
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
          ->assertSessionHasErrors('login');

        $this->assertGuest();
    }
}
