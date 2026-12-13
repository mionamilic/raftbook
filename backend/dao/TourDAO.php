<?php

require_once __DIR__ . '/BaseDao.php';

// DAO klasa za rad sa turistickim avanturama.
class TourDAO extends BaseDao
{
    public function __construct()
    {
        // Definisemo tabelu i njen primarni kljuc.
        parent::__construct('tours', 'tour_id');
    }
}