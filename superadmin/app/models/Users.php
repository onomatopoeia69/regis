<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Users extends Model
{
    public $tableName = 'rgr_users';
    public $primaryKey = 'id';

    protected function findUserByUsername($username)
    {
        $sql = "SELECT
                    u.id,
                    u.first_name,
                    u.middle_name,
                    u.last_name,
                    u.email,
                    u.username,
                    u.password,
                    u.role_id,
                    u.status,
                    r.role_name,
                    r.description AS role_description
                FROM {$this->tableName} u
                INNER JOIN rgr_roles r
                    ON u.role_id = r.role_id
                WHERE u.username = :username
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':username' => $username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    protected function authenticate($username, $password)
    {
        $user = $this->findUserByUsername($username);

        if (!$user || $user['status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        $this->updateLastLogin($user['id']);

        unset($user['password']);

        return $user;
    }

    protected function updateLastLogin($userId)
    {
        $sql = "UPDATE {$this->tableName}
                SET last_login = NOW()
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $userId]);
    }

    

    protected function getUsers(
        string $search = '',
        string $status = '',
        int $roleId = 0
    ): array {
        $sql = "SELECT
                    u.id,
                    u.first_name,
                    u.middle_name,
                    u.last_name,
                    u.email,
                    u.username,
                    u.role_id,
                    u.status,
                    u.last_login,
                    u.created_at,
                    r.role_name
                FROM rgr_users u
                LEFT JOIN rgr_roles r ON r.role_id = u.role_id
                WHERE 1=1";

        $params = [];

        if ($search !== '') {
            $sql .= " AND (
                u.first_name LIKE :search
                OR u.middle_name LIKE :search
                OR u.last_name LIKE :search
                OR u.email LIKE :search
                OR u.username LIKE :search
            )";
            $params['search'] = "%{$search}%";
        }

        if (in_array($status, ['active', 'inactive', 'suspended'], true)) {
            $sql .= " AND u.status = :status";
            $params['status'] = $status;
        }

        if ($roleId > 0) {
            $sql .= " AND u.role_id = :role_id";
            $params['role_id'] = $roleId;
        }

        $sql .= " ORDER BY u.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function getUser(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT u.*, r.role_name
             FROM rgr_users u
             LEFT JOIN rgr_roles r ON r.role_id = u.role_id
             WHERE u.id = :id
             LIMIT 1"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    protected function getRoles(): array
    {
        $stmt = $this->pdo->query(
            "SELECT role_id, role_name
             FROM rgr_roles
             ORDER BY role_name"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function getStatistics(): array
    {
        $stmt = $this->pdo->query(
            "SELECT
                COUNT(*) AS total_users,
                COALESCE(SUM(status = 'active'), 0) AS active_users,
                COALESCE(SUM(status = 'inactive'), 0) AS inactive_users,
                COALESCE(SUM(status = 'suspended'), 0) AS suspended_users
             FROM rgr_users"
        );

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    protected function usernameExists(string $username, int $excludeId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM rgr_users
             WHERE username = :username AND id != :id"
        );

        $stmt->execute([
            'username' => $username,
            'id' => $excludeId
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    protected function emailExists(string $email, int $excludeId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM rgr_users
             WHERE email = :email AND id != :id"
        );

        $stmt->execute([
            'email' => $email,
            'id' => $excludeId
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    protected function roleExists(int $roleId): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM rgr_roles WHERE role_id = ?"
        );

        $stmt->execute([$roleId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    protected function createUser(array $data): int|string
    {
        return $this->create($data);
    }

    protected function updateUser(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }

    protected function updateUserStatus(int $id, string $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }

    protected function deleteUser(int $id): bool
    {
        return $this->delete($id);
    }

    public static function __callStatic($name, $arguments)
    {
        $instance = new self();

        return $instance->$name(...$arguments);
    }
}
