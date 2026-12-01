<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class FacultyAccounts extends Model
{
    public $tableName = 'rgr_fac_accounts';
    public $primaryKey = 'account_id';

    protected function findByUsername($username)
    {
        $sql = "SELECT
                    a.account_id,
                    a.faculty_id,
                    a.username,
                    a.email,
                    a.password,
                    a.account_status,
                    a.first_time_login,
                    a.failed_attempts,
                    a.locked_until,
                    f.employee_id
                FROM $this->tableName a
                INNER JOIN cc_faculty f
                    ON f.id = a.faculty_id
                WHERE a.username = :username
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'username' => $username
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }   

    protected function recordFailedAttempt($accountId)
    {
        $sql = "UPDATE  $this->tableName
                SET
                    failed_attempts = failed_attempts + 1,
                    locked_until = CASE
                        WHEN failed_attempts + 1 >= 5
                        THEN DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                        ELSE locked_until
                    END
                WHERE account_id = :account_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['account_id' => $accountId]);
    }

    protected function resetFailedAttempts($accountId)
    {
        $sql = "UPDATE  $this->tableName
                SET failed_attempts = 0,
                    locked_until = NULL,
                    last_login = NOW()
                WHERE account_id = :account_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['account_id' => $accountId]);
    }

    public static function __callStatic($name, $arguments)
    {
        $instance = new self();

        return $instance->$name(...$arguments);
    }
}
