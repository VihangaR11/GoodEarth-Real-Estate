<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GoodEarthPropertyTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $changes = []): array
    {
        return array_merge([
            'title' => 'Family House in Kottawa',
            'category' => 'house',
            'listing_type' => 'sale',
            'description' => 'Spacious family property with parking.',
            'location' => 'Kottawa, Colombo',
            'price' => '32500000',
            'contact_number' => '0771234567',
        ], $changes);
    }

    private function propertyFor(User $owner, array $changes = []): Property
    {
        return $owner->properties()->create(array_merge(
            $this->payload(),
            ['listing_date' => now()->toDateString()],
            $changes
        ));
    }

    public function test_guests_are_redirected_from_protected_property_pages(): void
    {
        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
        $this->get(route('properties.mine'))->assertRedirect(route('login'));
    }

    public function test_registered_user_can_publish_property_with_images(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post(route('properties.store'),
            $this->payload(['images' => [UploadedFile::fake()->image('house.jpg')]])
        );
        $property = Property::firstOrFail();
        $response->assertRedirect(route('properties.show', $property));
        $this->assertEquals($user->id, $property->user_id);
        $this->assertEquals(1, $property->images()->count());
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_all_users_can_browse_but_my_listings_only_contains_owners_properties(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $property = $this->propertyFor($owner);
        $this->actingAs($other)->get(route('properties.index'))
            ->assertOk()->assertSee('Family House in Kottawa');
        $this->actingAs($other)->get(route('properties.mine'))
            ->assertOk()->assertDontSee('Family House in Kottawa');
        $this->actingAs($owner)->get(route('properties.mine'))
            ->assertOk()->assertSee($property->title);
    }

    public function test_owner_can_edit_property_but_other_users_cannot(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $property = $this->propertyFor($owner);
        $this->actingAs($other)->get(route('properties.edit', $property))->assertForbidden();
        $this->actingAs($other)->put(route('properties.update', $property),
            $this->payload(['title' => 'Stolen Listing']))->assertForbidden();
        $this->assertEquals('Family House in Kottawa', $property->fresh()->title);
        $this->actingAs($owner)->put(route('properties.update', $property),
            $this->payload(['title' => 'Updated Family House']))
            ->assertRedirect(route('properties.show', $property));
        $this->assertEquals('Updated Family House', $property->fresh()->title);
    }

    public function test_only_owner_can_delete_property(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $property = $this->propertyFor($owner);
        $this->actingAs($other)->delete(route('properties.destroy', $property))->assertForbidden();
        $this->assertDatabaseHas('properties', ['id' => $property->id]);
        $this->actingAs($owner)->delete(route('properties.destroy', $property))
            ->assertRedirect(route('properties.mine'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_search_category_and_price_filters(): void
    {
        $user = User::factory()->create();
        $this->propertyFor($user, ['title' => 'Colombo Apartment', 'category' => 'apartment', 'price' => '25000000', 'location' => 'Colombo']);
        $this->propertyFor($user, ['title' => 'Galle Land', 'category' => 'land', 'price' => '3000000', 'location' => 'Galle']);
        $this->actingAs($user)->get(route('properties.index', [
            'search' => 'Colombo', 'category' => 'apartment', 'min_price' => 20000000, 'max_price' => 30000000,
        ]))->assertOk()->assertSee('Colombo Apartment')->assertDontSee('Galle Land');
    }

    public function test_pagination_displays_nine_properties_per_page(): void
    {
        $user = User::factory()->create();
        for ($i = 1; $i <= 10; $i++) {
            $this->propertyFor($user, ['title' => 'Property '. $i]);
        }
        $this->actingAs($user)->get(route('properties.index'))
            ->assertOk()->assertViewHas('properties', fn ($items) => $items->count() === 9 && $items->total() === 10);
    }

    public function test_required_fields_are_validated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('properties.store'), [])
            ->assertSessionHasErrors(['title','category','description','location','price','contact_number','images']);
    }
}
