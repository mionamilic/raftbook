<?php

require_once __DIR__ . '/BaseDao.php';

// DAO klasa za rad sa kategorijama avantura.
class CategoryDAO extends BaseDao
{
    public function __construct()
    {
        // Definisemo tabelu i njen primarni kljuc.
        parent::__construct('categories', 'category_id');
    }
}