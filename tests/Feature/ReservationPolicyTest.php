<?php

use App\Models\Category;
use App\Models\Dish;
use App\Models\Reservation;
use App\Models\User;

test('a user cannot edit another user reservation', function () {
    $category = Category::create(['name' => 'Main']);
    $dish = Dish::create([
        'name' => 'Test Dish',
        'description' => 'Test description',
        'price' => 10,
        'category_id' => $category->id,
        'image_path' => null,
    ]);

    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $reservation = Reservation::create([
        'user_id' => $owner->id,
        'dish_id' => $dish->id,
        'quantity' => 2,
    ]);

    $response = $this->actingAs($otherUser)->get('/reservations/' . $reservation->id . '/edit');

    $response->assertForbidden();
});