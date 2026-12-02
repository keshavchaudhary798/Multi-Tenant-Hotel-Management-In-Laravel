<?php

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\User;

describe('Booking Authorization', function () {
    test('unauthorized user cannot view bookings', function () {
        $response = $this->get(route('tenant.bookings.index'));
        $response->assertRedirect(route('login'));
    });

    test('guest user cannot view bookings', function () {
        $user = User::factory()->create(['role' => 'Guest']);
        $response = $this->actingAs($user)->get(route('tenant.bookings.index'));
        $response->assertStatus(403);
    });

    test('admin can view all bookings', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $booking = Booking::factory()->create();

        $response = $this->actingAs($user)->get(route('tenant.bookings.index'));
        $response->assertStatus(200);
    });

    test('only admin can delete bookings', function () {
        $admin = User::factory()->create(['role' => 'Admin']);
        $receptionist = User::factory()->create(['role' => 'Receptionist']);
        $booking = Booking::factory()->create();

        $response = $this->actingAs($receptionist)->delete(route('tenant.bookings.destroy', $booking));
        $response->assertStatus(403);

        $response = $this->actingAs($admin)->delete(route('tenant.bookings.destroy', $booking));
        $response->assertRedirect(route('tenant.bookings.index'));
    });
});

describe('Booking Creation', function () {
    test('cannot create booking with invalid price', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $guest = Guest::factory()->create();
        $room = Room::factory()->create();

        $response = $this->actingAs($user)->post(route('tenant.bookings.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => now()->addDay(),
            'check_out' => now()->addDays(3),
            'total_price' => -100, // Invalid negative price
        ]);

        $response->assertSessionHasErrors('total_price');
    });

    test('cannot create booking with invalid decimal precision', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $guest = Guest::factory()->create();
        $room = Room::factory()->create();

        $response = $this->actingAs($user)->post(route('tenant.bookings.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => now()->addDay(),
            'check_out' => now()->addDays(3),
            'total_price' => 100.999, // Too many decimal places
        ]);

        $response->assertSessionHasErrors('total_price');
    });

    test('can create booking with valid data', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $guest = Guest::factory()->create();
        $room = Room::factory()->create(['status' => 'Available']);

        $response = $this->actingAs($user)->post(route('tenant.bookings.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => now()->addDay(),
            'check_out' => now()->addDays(3),
            'total_price' => 500.00,
        ]);

        $response->assertRedirect(route('tenant.bookings.index'));
        $this->assertDatabaseHas('bookings', [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
        ]);
    });

    test('creates invoice when booking is created', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $guest = Guest::factory()->create();
        $room = Room::factory()->create(['status' => 'Available']);

        $this->actingAs($user)->post(route('tenant.bookings.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => now()->addDay(),
            'check_out' => now()->addDays(3),
            'total_price' => 500.00,
        ]);

        $booking = Booking::where('guest_id', $guest->id)->first();
        $this->assertNotNull($booking->invoice);
        $this->assertEquals('Unpaid', $booking->invoice->status);
    });

    test('cannot create booking in the past', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $guest = Guest::factory()->create();
        $room = Room::factory()->create();

        $response = $this->actingAs($user)->post(route('tenant.bookings.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => now()->subDay(),
            'check_out' => now()->addDays(3),
            'total_price' => 500.00,
        ]);

        $response->assertSessionHasErrors('check_in');
    });

    test('checkout must be after checkin', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $guest = Guest::factory()->create();
        $room = Room::factory()->create();

        $response = $this->actingAs($user)->post(route('tenant.bookings.store'), [
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => now()->addDays(3),
            'check_out' => now()->addDay(),
            'total_price' => 500.00,
        ]);

        $response->assertSessionHasErrors('check_out');
    });
});

describe('Booking Update', function () {
    test('can update booking with valid data', function () {
        $user = User::factory()->create(['role' => 'Admin']);
        $booking = Booking::factory()->create(['total_price' => 500]);

        $response = $this->actingAs($user)->patch(route('tenant.bookings.update', $booking), [
            'guest_id' => $booking->guest_id,
            'room_id' => $booking->room_id,
            'check_in' => $booking->check_in,
            'check_out' => $booking->check_out->addDay(),
            'total_price' => 600.00,
            'status' => 'Confirmed',
        ]);

        $response->assertRedirect(route('tenant.bookings.index'));
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'total_price' => 600,
        ]);
    });
});
