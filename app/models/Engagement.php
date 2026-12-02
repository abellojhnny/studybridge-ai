<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class Engagement extends Model
{
    public function searchResources(array $filters, int $limit = 12, int $offset = 0): array
    {
        $where = ['r.publication_status = "published"', 'r.visibility = "public"'];
        $params = [];

        if ($filters['query'] !== '') {
            $search = '%' . $filters['query'] . '%';
            $where[] = '(r.title LIKE :query_title OR r.description LIKE :query_description OR r.topic LIKE :query_topic OR sub.name LIKE :query_subject OR c.name LIKE :query_course)';
            $params['query_title'] = $search;
            $params['query_description'] = $search;
            $params['query_topic'] = $search;
            $params['query_subject'] = $search;
            $params['query_course'] = $search;
        }
        if ($filters['subject'] !== '') {
            $where[] = 'sub.name = :subject';
            $params['subject'] = $filters['subject'];
        }
        if ($filters['course'] !== '') {
            $where[] = 'c.name = :course';
            $params['course'] = $filters['course'];
        }
        if ($filters['school'] !== '') {
            $where[] = 's.name = :school';
            $params['school'] = $filters['school'];
        }
        if ($filters['education_level'] !== '') {
            $where[] = 'r.education_level = :education_level';
            $params['education_level'] = $filters['education_level'];
        }
        if ($filters['academic_year'] !== '') {
            $where[] = 'r.academic_year = :academic_year';
            $params['academic_year'] = $filters['academic_year'];
        }
        if ($filters['language'] !== '') {
            $where[] = 'r.language = :language';
            $params['language'] = $filters['language'];
        }
        if ($filters['resource_type'] !== '') {
            $where[] = 'r.resource_type = :resource_type';
            $params['resource_type'] = $filters['resource_type'];
        }

        $orderBy = 'r.created_at DESC';
        if ($filters['sort'] === 'most_downloaded') {
            $orderBy = 'r.download_count DESC, r.created_at DESC';
        } elseif ($filters['sort'] === 'highest_rated') {
            $orderBy = 'average_rating DESC, r.created_at DESC';
        } elseif ($filters['sort'] === 'most_bookmarked') {
            $orderBy = 'bookmark_count DESC, r.created_at DESC';
        }

        $sql = 'SELECT r.id, r.title, r.description, r.resource_type, r.education_level,
                       r.academic_year, r.language, r.download_count, r.verification_status,
                       r.created_at, sub.name AS subject_name, c.name AS course_name,
                       s.name AS school_name,
                       COALESCE(AVG(rev.rating), 0) AS average_rating,
                       COUNT(DISTINCT rev.id) AS review_count,
                       COUNT(DISTINCT bm.id) AS bookmark_count
                FROM resources r
                LEFT JOIN subjects sub ON sub.id = r.subject_id
                LEFT JOIN courses c ON c.id = r.course_id
                LEFT JOIN schools s ON s.id = r.school_id
                LEFT JOIN reviews rev ON rev.resource_id = r.id AND rev.status = "visible"
                LEFT JOIN bookmarks bm ON bm.resource_id = r.id
                WHERE ' . implode(' AND ', $where) . '
                GROUP BY r.id
                ORDER BY ' . $orderBy . '
                LIMIT :limit OFFSET :offset';

        $statement = $this->db->prepare($sql);
        foreach ($params as $name => $value) {
            $statement->bindValue($name, $value);
        }
        $statement->bindValue('limit', max(1, min(50, $limit)), PDO::PARAM_INT);
        $statement->bindValue('offset', max(0, $offset), PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function countSearch(array $filters): int
    {
        $where = ['r.publication_status = "published"', 'r.visibility = "public"'];
        $params = [];

        if ($filters['query'] !== '') {
            $search = '%' . $filters['query'] . '%';
            $where[] = '(r.title LIKE :query_title OR r.description LIKE :query_description OR r.topic LIKE :query_topic OR sub.name LIKE :query_subject OR c.name LIKE :query_course)';
            $params['query_title'] = $search;
            $params['query_description'] = $search;
            $params['query_topic'] = $search;
            $params['query_subject'] = $search;
            $params['query_course'] = $search;
        }
        if ($filters['subject'] !== '') {
            $where[] = 'sub.name = :subject';
            $params['subject'] = $filters['subject'];
        }
        if ($filters['course'] !== '') {
            $where[] = 'c.name = :course';
            $params['course'] = $filters['course'];
        }
        if ($filters['school'] !== '') {
            $where[] = 's.name = :school';
            $params['school'] = $filters['school'];
        }
        if ($filters['education_level'] !== '') {
            $where[] = 'r.education_level = :education_level';
            $params['education_level'] = $filters['education_level'];
        }
        if ($filters['academic_year'] !== '') {
            $where[] = 'r.academic_year = :academic_year';
            $params['academic_year'] = $filters['academic_year'];
        }
        if ($filters['language'] !== '') {
            $where[] = 'r.language = :language';
            $params['language'] = $filters['language'];
        }
        if ($filters['resource_type'] !== '') {
            $where[] = 'r.resource_type = :resource_type';
            $params['resource_type'] = $filters['resource_type'];
        }

        $sql = 'SELECT COUNT(DISTINCT r.id)
                FROM resources r
                LEFT JOIN subjects sub ON sub.id = r.subject_id
                LEFT JOIN courses c ON c.id = r.course_id
                LEFT JOIN schools s ON s.id = r.school_id
                WHERE ' . implode(' AND ', $where);

        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn();
    }

    public function toggleBookmark(int $resourceId, int $userId): bool
    {
        $statement = $this->db->prepare(
            'SELECT id FROM bookmarks WHERE resource_id = :resource_id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute(['resource_id' => $resourceId, 'user_id' => $userId]);

        if ($statement->fetch() !== false) {
            $delete = $this->db->prepare(
                'DELETE FROM bookmarks WHERE resource_id = :resource_id AND user_id = :user_id'
            );
            $delete->execute(['resource_id' => $resourceId, 'user_id' => $userId]);
            return false;
        }

        $insert = $this->db->prepare(
            'INSERT INTO bookmarks (resource_id, user_id) VALUES (:resource_id, :user_id)'
        );
        $insert->execute(['resource_id' => $resourceId, 'user_id' => $userId]);
        return true;
    }

    public function isBookmarked(int $resourceId, int $userId): bool
    {
        $statement = $this->db->prepare(
            'SELECT id FROM bookmarks WHERE resource_id = :resource_id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute(['resource_id' => $resourceId, 'user_id' => $userId]);

        return $statement->fetch() !== false;
    }

    public function listBookmarks(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT r.*, sub.name AS subject_name, c.name AS course_name, bm.created_at AS bookmarked_at
             FROM bookmarks bm
             INNER JOIN resources r ON r.id = bm.resource_id
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             LEFT JOIN courses c ON c.id = r.course_id
             WHERE bm.user_id = :user_id
               AND r.publication_status = "published" AND r.visibility = "public"
             ORDER BY bm.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function listReviews(int $resourceId): array
    {
        $statement = $this->db->prepare(
            'SELECT rev.*, u.first_name, u.last_name
             FROM reviews rev
             INNER JOIN users u ON u.id = rev.user_id
             WHERE rev.resource_id = :resource_id AND rev.status = "visible"
             ORDER BY rev.created_at DESC'
        );
        $statement->execute(['resource_id' => $resourceId]);

        return $statement->fetchAll();
    }

    public function findUserReview(int $resourceId, int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM reviews WHERE resource_id = :resource_id AND user_id = :user_id LIMIT 1'
        );
        $statement->execute(['resource_id' => $resourceId, 'user_id' => $userId]);
        $review = $statement->fetch();

        return $review === false ? null : $review;
    }

    public function saveReview(int $resourceId, int $userId, int $rating, string $comment): void
    {
        $rating = max(1, min(5, $rating));
        $statement = $this->db->prepare(
            'INSERT INTO reviews (resource_id, user_id, rating, comment, status)
             VALUES (:resource_id, :user_id, :rating, :comment, "visible")
             ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), status = "visible", updated_at = CURRENT_TIMESTAMP'
        );
        $statement->execute([
            'resource_id' => $resourceId,
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => $comment,
        ]);
    }

    public function deleteReview(int $resourceId, int $userId): bool
    {
        $statement = $this->db->prepare(
            'DELETE FROM reviews WHERE resource_id = :resource_id AND user_id = :user_id'
        );
        $statement->execute(['resource_id' => $resourceId, 'user_id' => $userId]);

        return $statement->rowCount() === 1;
    }

    public function listDownloads(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT d.downloaded_at, r.id, r.title, r.resource_type, sub.name AS subject_name
             FROM downloads d
             INNER JOIN resources r ON r.id = d.resource_id
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE d.user_id = :user_id
             ORDER BY d.downloaded_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }
}
