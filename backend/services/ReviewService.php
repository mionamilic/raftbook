<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/ReviewDAO.php';

// Servis za upravljanje recenzijama.
class ReviewService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new ReviewDAO());
    }

    // Kreiranje nove recenzije.
    public function create($data)
    {
        if (empty($data['user_id']) ||
            empty($data['tour_id']) ||
            !isset($data['rating'])) {
            throw new InvalidArgumentException(
                'User, tour and rating are required.'
            );
        }

        $review = [
            'user_id' => $data['user_id'],
            'tour_id' => $data['tour_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null
        ];

        $this->validate($review);

        return parent::create($review);
    }

    // Izmjena ocjene ili komentara.
    public function update($id, $data)
    {
        $data = array_intersect_key(
            $data,
            array_flip(['rating', 'comment'])
        );

        $this->validate($data);

        return parent::update($id, $data);
    }

    // Provjera ispravnosti podataka.
    private function validate($data)
    {
        foreach (['user_id', 'tour_id'] as $field) {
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

        if (array_key_exists('rating', $data)) {
            $rating = filter_var(
                $data['rating'],
                FILTER_VALIDATE_INT
            );

            if ($rating === false || $rating < 1 || $rating > 5) {
                throw new InvalidArgumentException(
                    'Rating must be between 1 and 5.'
                );
            }
        }

        if (isset($data['comment']) &&
            !is_string($data['comment'])) {
            throw new InvalidArgumentException(
                'Invalid comment.'
            );
        }
    }
}