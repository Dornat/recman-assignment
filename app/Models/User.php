<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $mobile,
        public string $password,
        public ?int   $id = null
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'password' => $this->password,
        ];
    }

    public function save(): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "INSERT INTO users (first_name, last_name, email, mobile, password) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $this->firstName,
            $this->lastName,
            $this->email,
            $this->mobile,
            $this->password,
        ]);
    }

    public static function findByEmail(string $email): ?User
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return new User(
            $row['first_name'],
            $row['last_name'],
            $row['email'],
            $row['mobile'],
            $row['password'],
            (int)$row['id']
        );
    }
}