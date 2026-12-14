<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/CategoryDAO.php';

// Servis za upravljanje kategorijama.
class CategoryService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new CategoryDAO());
    }

    // Kreiranje nove kategorije.
    public function create($data)
    {
        if (!isset($data['name'])) {
            throw new InvalidArgumentException(
                'Category name is required.'
            );
        }

        return parent::create($this->validate($data));
    }

    // Izmjena postojece kategorije.
    public function update($id, $data)
    {
        return parent::update($id, $this->validate($data));
    }

    // Provjeravamo dozvoljena polja i njihove vrijednosti.
    private function validate($data)
    {
        $data = array_intersect_key(
            $data,
            array_flip(['name', 'description'])
        );

        if (array_key_exists('name', $data)) {
            if (!is_string($data['name']) ||
                trim($data['name']) === '' ||
                mb_strlen($data['name']) > 100) {
                throw new InvalidArgumentException(
                    'Invalid category name.'
                );
            }

            $data['name'] = trim($data['name']);
        }

        if (isset($data['description']) &&
            !is_string($data['description'])) {
            throw new InvalidArgumentException(
                'Invalid description.'
            );
        }

        return $data;
    }
}