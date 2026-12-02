<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class Resource extends Model
{
    public function findPublished(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT r.*, u.first_name, u.last_name, s.name AS school_name,
                    c.name AS course_name, sub.name AS subject_name
             FROM resources r
             LEFT JOIN users u ON u.id = r.uploader_id
             LEFT JOIN schools s ON s.id = r.school_id
             LEFT JOIN courses c ON c.id = r.course_id
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE r.id = :id
               AND r.publication_status = "published"
               AND r.visibility = "public"
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $resource = $statement->fetch();

        return $resource === false ? null : $resource;
    }

    public function findOwned(int $id, int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT r.*, u.first_name, u.last_name, s.name AS school_name,
                    c.name AS course_name, sub.name AS subject_name
             FROM resources r
             LEFT JOIN users u ON u.id = r.uploader_id
             LEFT JOIN schools s ON s.id = r.school_id
             LEFT JOIN courses c ON c.id = r.course_id
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE r.id = :id AND r.uploader_id = :user_id
             LIMIT 1'
        );
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        $resource = $statement->fetch();

        return $resource === false ? null : $resource;
    }

    public function findDuplicateHash(string $hash): ?array
    {
        $statement = $this->db->prepare(
            'SELECT r.id, r.title, r.created_at
             FROM resources r
             WHERE r.file_hash = :hash
             LIMIT 1'
        );
        $statement->execute(['hash' => $hash]);
        $resource = $statement->fetch();

        return $resource === false ? null : $resource;
    }

    public function getFile(int $resourceId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM resource_files WHERE resource_id = :resource_id ORDER BY id DESC LIMIT 1'
        );
        $statement->execute(['resource_id' => $resourceId]);
        $file = $statement->fetch();

        return $file === false ? null : $file;
    }

    public function listPublished(int $limit = 12, int $offset = 0): array
    {
        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);

        $statement = $this->db->prepare(
            'SELECT r.id, r.title, r.description, r.resource_type, r.education_level,
                    r.academic_year, r.language, r.download_count, r.verification_status,
                    r.created_at, s.name AS subject_name, c.name AS course_name
             FROM resources r
             LEFT JOIN subjects s ON s.id = r.subject_id
             LEFT JOIN courses c ON c.id = r.course_id
             WHERE r.publication_status = "published" AND r.visibility = "public"
             ORDER BY r.created_at DESC
             LIMIT :limit OFFSET :offset'
        );
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function countPublished(): int
    {
        $statement = $this->db->query(
            'SELECT COUNT(*) FROM resources
             WHERE publication_status = "published" AND visibility = "public"'
        );

        return (int) $statement->fetchColumn();
    }

    public function listOwned(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT r.*, s.name AS subject_name, c.name AS course_name
             FROM resources r
             LEFT JOIN subjects s ON s.id = r.subject_id
             LEFT JOIN courses c ON c.id = r.course_id
             WHERE r.uploader_id = :user_id
             ORDER BY r.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'INSERT INTO resources
                    (uploader_id, school_id, organization_id, course_id, subject_id,
                     category_id, title, description, topic, education_level, academic_year,
                     language, resource_type, visibility, publication_status,
                     verification_status, permission_confirmed, file_hash)
                 VALUES
                    (:uploader_id, :school_id, NULL, :course_id, :subject_id,
                     :category_id, :title, :description, :topic, :education_level, :academic_year,
                     :language, :resource_type, :visibility, :publication_status,
                     :verification_status, :permission_confirmed, :file_hash)'
            );
            $statement->execute([
                'uploader_id' => $data['uploader_id'],
                'school_id' => $data['school_id'] ?: null,
                'course_id' => $data['course_id'] ?: null,
                'subject_id' => $data['subject_id'] ?: null,
                'category_id' => $data['category_id'] ?: null,
                'title' => $data['title'],
                'description' => $data['description'],
                'topic' => $data['topic'],
                'education_level' => $data['education_level'],
                'academic_year' => $data['academic_year'],
                'language' => $data['language'],
                'resource_type' => $data['resource_type'],
                'visibility' => 'public',
                'publication_status' => 'pending',
                'verification_status' => 'NOT_ANALYZED',
                'permission_confirmed' => 1,
                'file_hash' => $data['file_hash'],
            ]);

            $resourceId = (int) $this->db->lastInsertId();

            $fileStatement = $this->db->prepare(
                'INSERT INTO resource_files
                    (resource_id, original_name, stored_name, storage_path, mime_type,
                     file_size, file_hash, security_status)
                 VALUES
                    (:resource_id, :original_name, :stored_name, :storage_path, :mime_type,
                     :file_size, :file_hash, :security_status)'
            );
            $fileStatement->execute([
                'resource_id' => $resourceId,
                'original_name' => $data['original_name'],
                'stored_name' => $data['stored_name'],
                'storage_path' => $data['storage_path'],
                'mime_type' => $data['mime_type'],
                'file_size' => $data['file_size'],
                'file_hash' => $data['file_hash'],
                'security_status' => 'pending',
            ]);

            $this->db->commit();
            return $resourceId;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function updateOwned(int $id, int $userId, array $data): bool
    {
        $statement = $this->db->prepare(
            'UPDATE resources SET
                title = :title,
                description = :description,
                topic = :topic,
                education_level = :education_level,
                academic_year = :academic_year,
                language = :language,
                resource_type = :resource_type,
                school_id = :school_id,
                course_id = :course_id,
                subject_id = :subject_id,
                publication_status = CASE WHEN publication_status = "published" THEN "pending" ELSE publication_status END,
                updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND uploader_id = :user_id'
        );

        return $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'topic' => $data['topic'],
            'education_level' => $data['education_level'],
            'language' => $data['language'],
            'resource_type' => $data['resource_type'],
            'academic_year' => $data['academic_year'],
            'school_id' => $data['school_id'] ?: null,
            'course_id' => $data['course_id'] ?: null,
            'subject_id' => $data['subject_id'] ?: null,
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    public function deleteOwned(int $id, int $userId): bool
    {
        $file = $this->getFile($id);

        $statement = $this->db->prepare(
            'DELETE FROM resources WHERE id = :id AND uploader_id = :user_id'
        );
        $deleted = $statement->execute(['id' => $id, 'user_id' => $userId]);

        if ($deleted && $statement->rowCount() === 1 && $file !== null) {
            $path = (string) $file['storage_path'];
            if ($path !== '' && str_starts_with(realpath(dirname($path)) ?: '', realpath(STORAGE_PATH) ?: 'never')) {
                @unlink($path);
            }
        }

        return $deleted && $statement->rowCount() === 1;
    }

    public function recordDownload(int $resourceId, ?int $userId, string $ipAddress): void
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'UPDATE resources SET download_count = download_count + 1 WHERE id = :id'
            );
            $statement->execute(['id' => $resourceId]);

            $history = $this->db->prepare(
                'INSERT INTO downloads (resource_id, user_id, ip_address) VALUES (:resource_id, :user_id, :ip_address)'
            );
            $history->execute([
                'resource_id' => $resourceId,
                'user_id' => $userId,
                'ip_address' => $ipAddress,
            ]);

            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }
}
