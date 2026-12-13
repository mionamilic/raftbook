<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/TourDAO.php';

// Servis za upravljanje turistickim avanturama.
class TourService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new TourDAO());
    }

    // Kreiranje nove avanture.
    public function create($data)
    {
        if (!isset($data['title'], $data['category_id'], $data['price'])) {
            throw new InvalidArgumentException(
                'Title, category and price are required.'
            );
        }

        return parent::create($this->validate($data));
    }

    // Izmjena postojece avanture.
    public function update($id, $data)
    {
        return parent::update($id, $this->validate($data));
    }

    // Provjera podataka prije upisa u bazu.
    private function validate($data)
    {
        $allowed = [
            'category_id',
            'title',
            'description',
            'price',
            'duration',
            'location'
        ];

        $data = array_intersect_key(
            $data,
            array_flip($allowed)
        );

        // Provjeravamo naziv avanture.
        if (array_key_exists('title', $data)) {
            if (!is_string($data['title']) ||
                trim($data['title']) === '' ||
                mb_strlen($data['title']) > 150) {
                throw new InvalidArgumentException(
                    'Invalid tour title.'
                );
            }

            $data['title'] = trim($data['title']);
        }

        // Provjeravamo cijenu.
        if (array_key_exists('price', $data) &&
            (!is_numeric($data['price']) ||
            $data['price'] < 0 ||
            $data['price'] > 99999999.99)) {
            throw new InvalidArgumentException(
                'Invalid tour price.'
            );
        }

        // Provjeravamo ID kategorije.
        if (array_key_exists('category_id', $data) &&
            filter_var(
                $data['category_id'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            ) === false) {
            throw new InvalidArgumentException(
                'Invalid category.'
            );
        }

        // Provjeravamo ostala tekstualna polja.
        foreach (['description', 'duration', 'location'] as $field) {
            if (isset($data[$field]) && !is_string($data[$field])) {
                throw new InvalidArgumentException(
                    'Invalid ' . $field . '.'
                );
            }
        }

        if (isset($data['duration']) &&
            mb_strlen($data['duration']) > 50) {
            throw new InvalidArgumentException('Invalid duration.');
        }

        if (isset($data['location']) &&
            mb_strlen($data['location']) > 150) {
            throw new InvalidArgumentException('Invalid location.');
        }

        return $data;
    }
}