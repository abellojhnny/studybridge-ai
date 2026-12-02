<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function emailExists(string $email): bool
    {
        $statement = $this->db->prepare(
            'SELECT id FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1'
        );
        $statement->execute(['email' => $email]);

        return $statement->fetch() !== false;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO users
                (school_id, organization_id, course_id, first_name, last_name, email,
                 password_hash, role, year_level, institution_name, status)
             VALUES
                (:school_id, :organization_id, :course_id, :first_name, :last_name, :email,
                 :password_hash, :role, :year_level, :institution_name, :status)'
        );

        $statement->execute([
            'school_id' => $data['school_id'] ?: null,
            'organization_id' => $data['organization_id'] ?: null,
            'course_id' => $data['course_id'] ?: null,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'year_level' => $data['year_level'] ?: null,
            'institution_name' => $data['institution_name'] ?: null,
            'status' => 'active',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE users
             SET first_name = :first_name,
                 last_name = :last_name,
                 school_id = :school_id,
                 course_id = :course_id,
                 year_level = :year_level,
                 institution_name = :institution_name,
                 profile_picture = :profile_picture,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'school_id' => $data['school_id'] ?: null,
            'course_id' => $data['course_id'] ?: null,
            'year_level' => $data['year_level'] ?: null,
            'institution_name' => $data['institution_name'] ?: null,
            'profile_picture' => $data['profile_picture'],
            'id' => $id,
        ]);
    }

    public function updateLastLogin(int $id): void
    {
        $statement = $this->db->prepare(
            'UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $statement = $this->db->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id'
        );
        $statement->execute([
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'id' => $id,
        ]);
    }

    public function createPasswordResetToken(int $userId): string
    {
        $this->db->prepare(
            'DELETE FROM password_reset_tokens WHERE user_id = :user_id OR expires_at <= CURRENT_TIMESTAMP'
        )->execute(['user_id' => $userId]);

        $token = bin2hex(random_bytes(32));
        $statement = $this->db->prepare(
            'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 MINUTE))'
        );
        $statement->execute([
            'user_id' => $userId,
            'token_hash' => hash('sha256', $token),
        ]);

        return $token;
    }

    public function findPasswordResetUser(string $token): ?array
    {
        $statement = $this->db->prepare(
            'SELECT u.* FROM password_reset_tokens t
             INNER JOIN users u ON u.id = t.user_id
             WHERE t.token_hash = :token_hash
               AND t.used_at IS NULL
               AND t.expires_at > CURRENT_TIMESTAMP
             LIMIT 1'
        );
        $statement->execute(['token_hash' => hash('sha256', $token)]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function consumePasswordResetToken(int $userId, string $token, string $password): void
    {
        $this->db->beginTransaction();

        try {
            $this->updatePassword($userId, $password);

            $statement = $this->db->prepare(
                'UPDATE password_reset_tokens
                 SET used_at = CURRENT_TIMESTAMP
                 WHERE user_id = :user_id
                   AND token_hash = :token_hash
                   AND used_at IS NULL
                   AND expires_at > CURRENT_TIMESTAMP'
            );
            $statement->execute([
                'user_id' => $userId,
                'token_hash' => hash('sha256', $token),
            ]);

            if ($statement->rowCount() !== 1) {
                throw new RuntimeException('Password reset token is invalid or has already been used.');
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }
}
