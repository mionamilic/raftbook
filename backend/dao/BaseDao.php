<?php

require_once __DIR__ . '/../config/Database.php';

class BaseDao
{
    protected $connection;
    protected $table;
    protected $primaryKey;

    // Dozvoljene kolone za svaku tabelu u bazi.
    private const ALLOWED_COLUMNS = [
        'users' => [
            'full_name', 'email', 'password_hash', 'role'
        ],
        'tours' => [
            'category_id', 'title', 'description',
            'price', 'duration', 'location'
        ],
        'categories' => [
            'name', 'description'
        ],
        'bookings' => [
            'user_id', 'tour_id', 'booking_date',
            'participants', 'status'
        ],
        'reviews' => [
            'user_id', 'tour_id', 'rating', 'comment'
        ]
    ];

    // Konstruktor uspostavlja konekciju sa bazom
    // i odredjuje tabelu i njen primarni kljuc.
    public function __construct($table, $primaryKey)
    {
        $this->connection = Database::connect();
        $this->table = $table;
        $this->primaryKey = $primaryKey;
    }

    // Provjeravamo da li su unesene dozvoljene kolone.
    private function validateColumns($data)
    {
        if (!is_array($data) || empty($data)) {
            throw new InvalidArgumentException('Invalid data.');
        }

        $allowedColumns = self::ALLOWED_COLUMNS[$this->table] ?? [];

        foreach (array_keys($data) as $column) {
            if (!in_array($column, $allowedColumns, true)) {
                throw new InvalidArgumentException('Invalid column.');
            }
        }
    }

    // Prikaz svih zapisa iz tabele.
    public function getAll()
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM {$this->table}"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Pronalazenje jednog zapisa prema ID-u.
    public function getById($id)
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM {$this->table}
             WHERE {$this->primaryKey} = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Dodavanje novog zapisa u tabelu.
    public function insert($data)
    {
        // Provjeravamo podatke prije kreiranja SQL upita.
        $this->validateColumns($data);

        // Preuzimamo nazive kolona.
        $columns = array_keys($data);

        $columnNames = implode(', ', $columns);

        // Za svaku vrijednost kreiramo jedan znak ?.
        $placeholders = implode(
            ', ',
            array_fill(0, count($columns), '?')
        );

        // Pripremamo SQL upit.
        $stmt = $this->connection->prepare(
            "INSERT INTO {$this->table} ($columnNames)
             VALUES ($placeholders)"
        );

        // Prosljedjujemo vrijednosti SQL upitu.
        $stmt->execute(array_values($data));

        // Vracamo ID novog zapisa.
        return $this->connection->lastInsertId();
    }

    // Azuriranje postojeceg zapisa.
    public function update($id, $data)
    {
        // Provjeravamo dozvoljene kolone.
        $this->validateColumns($data);

        $columns = array_keys($data);
        $setParts = [];

        // Za svaku kolonu formiramo izraz kolona = ?.
        foreach ($columns as $column) {
            $setParts[] = "$column = ?";
        }

        $setClause = implode(', ', $setParts);

        // Pripremamo SQL upit za azuriranje.
        $stmt = $this->connection->prepare(
            "UPDATE {$this->table}
             SET $setClause
             WHERE {$this->primaryKey} = ?"
        );

        // Na kraj vrijednosti dodajemo ID zapisa.
        $values = array_values($data);
        $values[] = $id;

        return $stmt->execute($values);
    }

    // Brisanje zapisa prema ID-u.
    public function delete($id)
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM {$this->table}
             WHERE {$this->primaryKey} = ?"
        );

        return $stmt->execute([$id]);
    }
}