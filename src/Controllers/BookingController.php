<?php

namespace App\Controllers;
use App\Support\Response;

class BookingController
{
    public function store(array $events): void
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (!str_contains(strtolower($contentType), 'application/json')) {
            Response::json(415, ['error' => 'Unsupported Media Type']);
            return;
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        if (!$payload) {
            Response::json(400, ['error' => 'Invalid JSON']);
            return;
        }

        $eventId = $payload['event_id'] ?? null;
        $attendeeName = trim($payload['attendee_name'] ?? '');
        $quantity = (int)($payload['quantity'] ?? 0);

        if (!$eventId || $attendeeName === '' || $quantity <= 0) {
            Response::json(422, ['error' => 'Missing or invalid fields']);
            return;
        }

        $selectedEvent = null;
        foreach ($events as $event) {
            if ($event['id'] === (int)$eventId) {
                $selectedEvent = $event;
                break;
            }
        }

        if (!$selectedEvent) {
            Response::json(404, ['error' => 'Event not found']);
            return;
        }

        if ($selectedEvent['seats_available'] < $quantity) {
            Response::json(422, ['error' => 'Not enough seats available']);
            return;
        }

        $bookingId = 'BK-' . time();
        Response::json(201, [
            'message' => 'Booking successful!',
            'data' => [
                'booking_id' => $bookingId,
                'event' => $selectedEvent['title'],
                'attendee' => $attendeeName,
                'quantity' => $quantity
            ]
        ], ['Location' => '/bookings/' . $bookingId]);
    }
}