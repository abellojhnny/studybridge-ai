<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class Dashboard extends Model
{
    public function summary(int $userId): array
    {
        $uploadCount = $this->db->prepare('SELECT COUNT(*) FROM resources WHERE uploader_id = :user_id');
        $uploadCount->execute(['user_id' => $userId]);

        $bookmarkCount = $this->db->prepare('SELECT COUNT(*) FROM bookmarks WHERE user_id = :user_id');
        $bookmarkCount->execute(['user_id' => $userId]);

        $downloadCount = $this->db->prepare('SELECT COUNT(*) FROM downloads WHERE user_id = :user_id');
        $downloadCount->execute(['user_id' => $userId]);

        $reviewCount = $this->db->prepare('SELECT COUNT(*) FROM reviews WHERE user_id = :user_id');
        $reviewCount->execute(['user_id' => $userId]);

        return [
            'uploads' => (int) $uploadCount->fetchColumn(),
            'bookmarks' => (int) $bookmarkCount->fetchColumn(),
            'downloads' => (int) $downloadCount->fetchColumn(),
            'reviews' => (int) $reviewCount->fetchColumn(),
        ];
    }

    public function recentUploads(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT r.*, sub.name AS subject_name
             FROM resources r
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE r.uploader_id = :user_id
             ORDER BY r.created_at DESC
             LIMIT 5'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function verificationSummary(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT verification_status, COUNT(*) AS resource_count
             FROM resources
             WHERE uploader_id = :user_id
             GROUP BY verification_status'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function savedResources(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT r.id, r.title, r.resource_type, sub.name AS subject_name
             FROM bookmarks bm
             INNER JOIN resources r ON r.id = bm.resource_id
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE bm.user_id = :user_id
               AND r.publication_status = "published" AND r.visibility = "public"
             ORDER BY bm.created_at DESC
             LIMIT 5'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function recentDownloads(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT r.id, r.title, r.resource_type, d.downloaded_at
             FROM downloads d
             INNER JOIN resources r ON r.id = d.resource_id
             WHERE d.user_id = :user_id
             ORDER BY d.downloaded_at DESC
             LIMIT 5'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function recommendedResources(int $userId): array
    {
        $course = $this->db->prepare('SELECT course_id FROM users WHERE id = :user_id LIMIT 1');
        $course->execute(['user_id' => $userId]);
        $courseId = $course->fetchColumn();

        $where = 'r.publication_status = "published" AND r.visibility = "public"';
        $params = [];
        if ($courseId !== false) {
            $where .= ' AND r.course_id = :course_id';
            $params['course_id'] = (int) $courseId;
        }

        $statement = $this->db->prepare(
            'SELECT r.id, r.title, r.resource_type, sub.name AS subject_name, r.download_count
             FROM resources r
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE ' . $where . '
             ORDER BY r.download_count DESC, r.created_at DESC
             LIMIT 6'
        );
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function popularSubjects(): array
    {
        return $this->db->query(
            'SELECT sub.name, COUNT(r.id) AS resource_count
             FROM subjects sub
             LEFT JOIN resources r ON r.subject_id = sub.id
             GROUP BY sub.id
             ORDER BY resource_count DESC, sub.name ASC
             LIMIT 6'
        )->fetchAll();
    }
}
