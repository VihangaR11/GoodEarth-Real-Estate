<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GoodEarthAuthenticationWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_hashes_password_and_logs_user_in(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test Seller',
            'email' => 'seller@example.com',
            'password' => 'StrongTestPass123',
            'password_confirmation' => 'StrongTestPass123',
        ]);
        $response->assertRedirect(route('dashboard'));
        $user = User::where('email', 'seller@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertNotEquals('StrongTestPass123', $user->password);
        $this->assertTrue(Hash::check('StrongTestPass123', $user->password));
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email'=>'seller@example.com']);
        $this->post(route('register'), [
            'name'=>'Another Seller', 'email'=>'seller@example.com',
            'password'=>'StrongTestPass123', 'password_confirmation'=>'StrongTestPass123',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_and_logout_protect_session(): void
    {
        $user = User::factory()->create(['password' => Hash::make('ValidPass123')]);
        $this->post(route('login'), ['email' => $user->email, 'password' => 'WrongPass'])
            ->assertSessionHasErrors('email');
        $this->post(route('login'), ['email' => $user->email, 'password' => 'ValidPass123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_wishlist_can_be_saved_once_and_removed(): void
    {
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $property = $owner->properties()->create([
            'title'=>'Colombo Apartment', 'category'=>'apartment', 'listing_type'=>'sale',
            'description'=>'Lovely apartment', 'location'=>'Colombo', 'price'=>35000000,
            'contact_number'=>'0771234567', 'listing_date'=>now()->toDateString(),
        ]);
        $this->actingAs($user)->post(route('wishlist.store',$property))->assertRedirect();
        $this->actingAs($user)->post(route('wishlist.store',$property))->assertRedirect();
        $this->assertEquals(1, $user->favoriteProperties()->count());
        $this->actingAs($user)->get(route('wishlist.index'))->assertOk()->assertSee('Colombo Apartment');
        $this->actingAs($user)->delete(route('wishlist.destroy',$property))->assertRedirect();
        $this->assertEquals(0, $user->favoriteProperties()->count());
    }
}
