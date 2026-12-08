<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Dashboard extends Model
{
    protected function getDashboardStats(): array
    {
        $sql = "
            SELECT
                COUNT(*) AS total_users,
                SUM(status = 'active') AS active_users,
                SUM(status = 'inactive') AS inactive_users,
                SUM(status = 'suspended') AS suspended_users
            FROM rgr_users
        ";

        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    protected function getUsersByRole(): array
    {
        $sql = "
            SELECT
                r.role_id,
                r.role_name,
                COUNT(u.id) AS total_users
            FROM rgr_roles r
            LEFT JOIN rgr_users u ON u.role_id = r.role_id
            GROUP BY r.role_id, r.role_name
            ORDER BY r.role_id ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function getRecentUsers(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));

        $sql = "
            SELECT
                u.id,
                u.first_name,
                u.middle_name,
                u.last_name,
                u.email,
                u.username,
                u.status,
                u.created_at,
                r.role_name
            FROM rgr_users u
            LEFT JOIN rgr_roles r ON r.role_id = u.role_id
            ORDER BY u.created_at DESC
            LIMIT {$limit}
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

      public static function __callStatic($name, $arguments)
    {
        $instance = new self();

        return $instance->$name(...$arguments);
    }
}