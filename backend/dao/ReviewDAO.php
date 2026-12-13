<?php

require_once __DIR__ . '/BaseDao.php';

// DAO klasa za rad sa recenzijama korisnika.
class ReviewDAO extends BaseDao
{
    public function __construct()
    {
        // Definisemo tabelu i njen primarni kljuc.
        parent::__construct('reviews', 'review_id');
    }
}