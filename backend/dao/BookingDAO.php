<?php

require_once __DIR__ . '/BaseDao.php';

// DAO klasa za rad sa rezervacijama.
class BookingDAO extends BaseDao
{
    public function __construct()
    {
        // Definisemo tabelu i njen primarni kljuc.
        parent::__construct('bookings', 'booking_id');
    }
}