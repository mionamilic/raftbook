<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/BookingDAO.php';

// Servis za upravljanje rezervacijama.
class BookingService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new BookingDAO());
    }

    // Kreiranje nove rezervacije.
    public function create($data)
    {
        if (empty($data['user_id']) ||
            empty($data['tour_id']) ||
            empty($data['booking_date'])) {
            throw new InvalidArgumentException(
                'User, tour and booking date are required.'
            );
        }

        // Nova rezervacija uvijek ceka potvrdu.
        $booking = [
            'user_id' => $data['user_id'],
            'tour_id' => $data['tour_id'],
            'booking_date' => $data['booking_date'],
            'participants' => $data['participants'] ?? null,
            'status' => 'pending'
        ];

        $this->validate($booking);

        return parent::create($booking);
    }

    // Izmjena postojece rezervacije.
    public function update($id, $data)
    {
        // Ne dozvoljavamo izmjenu vlasnika rezervacije.
        $allowed = [
            'tour_id',
            'booking_date',
            'participants',
            'status'
        ];

        $data = array_intersect_key(
            $data,
            array_flip($allowed)
        );

        $this->validate($data);

        return parent::update($id, $data);
    }

    // Zajednicka validacija podataka rezervacije.
    private function validate($data)
    {
        foreach (['user_id', 'tour_id', 'participants'] as $field) {
            if (array_key_exists($field, $data) &&
                filter_var(
                    $data[$field],
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                ) === false) {
                throw new InvalidArgumentException(
                    'Invalid ' . $field . '.'
                );
            }
        }

        // Provjeravamo format i ispravnost datuma.
        if (array_key_exists('booking_date', $data)) {
            $date = $data['booking_date'];

            if (!is_string($date)) {
                throw new InvalidArgumentException('Invalid booking date.');
            }

            $parsed = DateTime::createFromFormat('!Y-m-d', $date);

            if (!$parsed || $parsed->format('Y-m-d') !== $date) {
                throw new InvalidArgumentException('Invalid booking date.');
            }
        }

        // Provjeravamo dozvoljene statuse.
        if (array_key_exists('status', $data) &&
            !in_array(
                $data['status'],
                ['pending', 'confirmed', 'cancelled'],
                true
            )) {
            throw new InvalidArgumentException('Invalid booking status.');
        }
    }
}