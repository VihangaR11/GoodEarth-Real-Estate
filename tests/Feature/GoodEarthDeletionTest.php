<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GoodEarthDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function createProperty(
        User $owner,
        string $title,
        string $imagePath
    ): Property {
        $id = DB::table('properties')->insertGetId([
            'user_id' => $owner->id,
            'title' => $title,
            'category' => 'house',
            'listing_type' => 'sale',
            'description' => 'Testing database integrity.',
            'location' => 'Colombo',
            'price' => 12500000,
            'contact_number' => '0771234567',
            'property_image' => $imagePath,
            'listing_date' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $property = Property::findOrFail($id);

        $property->images()->create([
            'image_path' => $imagePath,
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        Storage::disk('public')->put(
            $imagePath,
            'Sample test image content'
        );

        return $property;
    }

    public function test_deleting_property_cleans_up_related_data(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->createProperty(
            $owner,
            'Property to Delete',
            'properties/delete-test.jpg'
        );

        // Another user has saved this advertisement.
        DB::table('wishlists')->insert([
            'user_id' => $other->id,
            'property_id' => $property->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($owner)
            ->delete(route('properties.destroy', $property))
            ->assertRedirect(route('properties.mine'));

        $this->assertDatabaseMissing('properties', [
            'id' => $property->id,
        ]);

        $this->assertDatabaseMissing('property_images', [
            'property_id' => $property->id,
        ]);

        $this->assertDatabaseMissing('wishlists', [
            'property_id' => $property->id,
        ]);

        Storage::disk('public')
            ->assertMissing('properties/delete-test.jpg');
    }

    public function test_deleting_one_property_keeps_other_properties(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $other = User::factory()->create();

        $first = $this->createProperty(
            $owner,
            'Delete This House',
            'properties/first.jpg'
        );

        $second = $this->createProperty(
            $other,
            'Keep This House',
            'properties/second.jpg'
        );

        $this->actingAs($owner)
            ->delete(route('properties.destroy', $first))
            ->assertRedirect(route('properties.mine'));

        $this->assertDatabaseMissing('properties', [
            'id' => $first->id,
        ]);

        $this->assertDatabaseHas('properties', [
            'id' => $second->id,
        ]);

        $this->assertDatabaseHas('property_images', [
            'property_id' => $second->id,
        ]);

        Storage::disk('public')
            ->assertMissing('properties/first.jpg');

        Storage::disk('public')
            ->assertExists('properties/second.jpg');
    }

    public function test_non_owner_cannot_delete_property(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->createProperty(
            $owner,
            'Protected Property',
            'properties/protected.jpg'
        );

        $this->actingAs($other)
            ->delete(route('properties.destroy', $property))
            ->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
        ]);

        Storage::disk('public')
            ->assertExists('properties/protected.jpg');
    }
}
