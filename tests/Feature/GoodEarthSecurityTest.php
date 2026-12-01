<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GoodEarthSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function makeProperty(User $owner): Property
    {
        $id = DB::table('properties')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Security Test House',
            'category' => 'house',
            'listing_type' => 'sale',
            'description' => 'Test property for security checks.',
            'location' => 'Colombo',
            'price' => 15000000,
            'contact_number' => '0771234567',
            'listing_date' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Property::findOrFail($id);
    }

    private function makeImage(Property $property)
    {
        return $property->images()->create([
            'image_path' => 'properties/security-test.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_create_property(): void
    {
        $this->get(route('properties.create'))
            ->assertRedirect(route('login'));
    }

    public function test_other_user_cannot_open_edit_page(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->makeProperty($owner);

        $this->actingAs($other)
            ->get(route('properties.edit', $property))
            ->assertForbidden();
    }

    public function test_other_user_cannot_update_property(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->makeProperty($owner);

        $this->actingAs($other)
            ->put(route('properties.update', $property), [
                'title' => 'Unauthorized Modification',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Security Test House',
        ]);
    }

    public function test_other_user_cannot_delete_property(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->makeProperty($owner);

        $this->actingAs($other)
            ->delete(route('properties.destroy', $property))
            ->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
        ]);
    }

    public function test_other_user_cannot_change_primary_photo(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->makeProperty($owner);
        $image = $this->makeImage($property);

        $this->actingAs($other)
            ->patch(
                route('properties.images.primary', [
                    $property, $image
                ])
            )
            ->assertForbidden();
    }

    public function test_other_user_cannot_delete_photo(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->makeProperty($owner);
        $image = $this->makeImage($property);

        $this->actingAs($other)
            ->delete(
                route('properties.images.destroy', [
                    $property, $image
                ])
            )
            ->assertForbidden();

        $this->assertDatabaseHas('property_images', [
            'id' => $image->id,
        ]);
    }
}
