<?php

// Osnovna servisna klasa koju nasljedjuju ostali servisi.
class BaseService
{
    protected $dao;

    // Povezujemo servis sa odgovarajucim DAO objektom.
    public function __construct($dao)
    {
        $this->dao = $dao;
    }

    // Preuzimamo sve zapise iz baze.
    public function getAll()
    {
        return $this->dao->getAll();
    }

    // Preuzimamo jedan zapis prema ID-u.
    public function getById($id)
    {
        return $this->dao->getById($id);
    }

    // Kreiramo novi zapis u bazi.
    public function create($data)
    {
        if (!is_array($data) || empty($data)) {
            throw new InvalidArgumentException('Invalid data.');
        }

        return $this->dao->insert($data);
    }

    // Mijenjamo postojeci zapis.
    public function update($id, $data)
    {
        if (!is_array($data) || empty($data)) {
            throw new InvalidArgumentException('Invalid data.');
        }

        return $this->dao->update($id, $data);
    }

    // Brisemo zapis prema ID-u.
    public function delete($id)
    {
        return $this->dao->delete($id);
    }
}