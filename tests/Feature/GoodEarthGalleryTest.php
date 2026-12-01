<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GoodEarthGalleryTest extends TestCase
{
    use RefreshDatabase;

    private function createProperty(User $owner): Property
    {
        return $owner->properties()->create([
            'title' => 'Modern House in Kottawa',
            'category' => 'house',
            'listing_type' => 'sale',
            'description' => 'Modern family property for testing.',
            'location' => 'Kottawa, Colombo',
            'price' => 32500000,
            'contact_number' => '0771234567',
            'listing_date' => now()->toDateString(),
        ]);
    }

    private function addImage(
        Property $property,
        string $path,
        bool $primary = false
    ) {
        return $property->images()->create([
            'image_path' => $path,
            'is_primary' => $primary,
            'sort_order' => $property->images()->count(),
        ]);
    }

    public function test_owner_can_select_primary_photo(): void
    {
        $owner = User::factory()->create();
        $property = $this->createProperty($owner);

        $first = $this->addImage(
            $property, 'properties/front.jpg', true
        );

        $second = $this->addImage(
            $property, 'properties/living.jpg'
        );

        $property->update([
            'property_image' => $first->image_path,
        ]);

        $this->actingAs($owner)
            ->patch(route('properties.images.primary', [
                $property, $second
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'property_image' => 'properties/living.jpg',
        ]);

        $this->assertDatabaseHas('property_images', [
            'id' => $second->id,
            'is_primary' => 1,
        ]);

        $this->assertDatabaseHas('property_images', [
            'id' => $first->id,
            'is_primary' => 0,
        ]);
    }

    public function test_other_user_cannot_change_primary_photo(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->createProperty($owner);

        $image = $this->addImage(
            $property, 'properties/front.jpg', true
        );

        $property->update([
            'property_image' => $image->image_path,
        ]);

        $this->actingAs($other)
            ->patch(route('properties.images.primary', [
                $property, $image
            ]))
            ->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'property_image' => 'properties/front.jpg',
        ]);
    }

    public function test_owner_can_remove_gallery_photo(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $property = $this->createProperty($owner);

        $first = $this->addImage(
            $property, 'properties/front.jpg', true
        );

        $second = $this->addImage(
            $property, 'properties/kitchen.jpg'
        );

        $property->update([
            'property_image' => $first->image_path,
        ]);

        Storage::disk('public')
            ->put($second->image_path, 'test image');

        $this->actingAs($owner)
            ->delete(route('properties.images.destroy', [
                $property, $second
            ]))
            ->assertRedirect();

        $this->assertDatabaseMissing('property_images', [
            'id' => $second->id,
        ]);

        Storage::disk('public')
            ->assertMissing('properties/kitchen.jpg');
    }

    public function test_deleting_primary_photo_selects_replacement(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $property = $this->createProperty($owner);

        $first = $this->addImage(
            $property, 'properties/front.jpg', true
        );

        $second = $this->addImage(
            $property, 'properties/bedroom.jpg'
        );

        $property->update([
            'property_image' => $first->image_path,
        ]);

        Storage::disk('public')
            ->put($first->image_path, 'test image');

        $this->actingAs($owner)
            ->delete(route('properties.images.destroy', [
                $property, $first
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'property_image' => $second->image_path,
        ]);

        $this->assertDatabaseHas('property_images', [
            'id' => $second->id,
            'is_primary' => 1,
        ]);

        Storage::disk('public')
            ->assertMissing('properties/front.jpg');
    }

    public function test_final_photo_cannot_be_deleted(): void
    {
        $owner = User::factory()->create();
        $property = $this->createProperty($owner);

        $image = $this->addImage(
            $property, 'properties/only.jpg', true
        );

        $property->update([
            'property_image' => $image->image_path,
        ]);

        $this->actingAs($owner)
            ->from(route('properties.edit', $property))
            ->delete(route('properties.images.destroy', [
                $property, $image
            ]))
            ->assertSessionHasErrors('images');

        $this->assertDatabaseHas('property_images', [
            'id' => $image->id,
        ]);
    }

    public function test_other_user_cannot_remove_gallery_photo(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $property = $this->createProperty($owner);

        $this->addImage(
            $property, 'properties/front.jpg', true
        );

        $second = $this->addImage(
            $property, 'properties/second.jpg'
        );

        $this->actingAs($other)
            ->delete(route('properties.images.destroy', [
                $property, $second
            ]))
            ->assertForbidden();

        $this->assertDatabaseHas('property_images', [
            'id' => $second->id,
        ]);
    }
}

