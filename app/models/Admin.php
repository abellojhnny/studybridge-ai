<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class Admin extends Model
{
    public function metrics(): array
    {
        $queries = [
            'users' => 'SELECT COUNT(*) FROM users WHERE status != "deleted"',
            'resources' => 'SELECT COUNT(*) FROM resources',
            'downloads' => 'SELECT COUNT(*) FROM downloads',
            'pending_reviews' => 'SELECT COUNT(*) FROM resources WHERE publication_status = "pending"',
            'ai_matches' => 'SELECT COUNT(*) FROM resources WHERE verification_status = "MATCH"',
            'ai_mismatches' => 'SELECT COUNT(*) FROM resources WHERE verification_status = "MISMATCH"',
            'open_reports' => 'SELECT COUNT(*) FROM reports WHERE status IN ("open","investigating","escalated")',
        ];

        $metrics = [];
        foreach ($queries as $name => $sql) {
            $metrics[$name] = (int) $this->db->query($sql)->fetchColumn();
        }

        $subjectRows = $this->db->query(
            'SELECT sub.name, COUNT(r.id) AS resource_count
             FROM subjects sub
             LEFT JOIN resources r ON r.subject_id = sub.id
             GROUP BY sub.id
             ORDER BY resource_count DESC, sub.name ASC
             LIMIT 6'
        )->fetchAll();

        $recentUploads = $this->db->query(
            'SELECT r.id, r.title, r.publication_status, r.verification_status, r.created_at,
                    u.first_name, u.last_name
             FROM resources r
             INNER JOIN users u ON u.id = r.uploader_id
             ORDER BY r.created_at DESC
             LIMIT 8'
        )->fetchAll();

        $recentActivities = $this->db->query(
            'SELECT al.*, u.first_name, u.last_name
             FROM admin_activity_logs al
             LEFT JOIN users u ON u.id = al.admin_id
             ORDER BY al.created_at DESC
             LIMIT 10'
        )->fetchAll();

        $metrics['popular_subjects'] = $subjectRows;
        $metrics['recent_uploads'] = $recentUploads;
        $metrics['recent_activities'] = $recentActivities;

        return $metrics;
    }

    public function listUsers(): array
    {
        return $this->db->query(
            'SELECT u.id, u.first_name, u.last_name, u.email, u.role, u.status,
                    u.created_at, u.last_login_at, s.name AS school_name
             FROM users u
             LEFT JOIN schools s ON s.id = u.school_id
             WHERE u.status != "deleted"
             ORDER BY u.created_at DESC'
        )->fetchAll();
    }

    public function updateUser(int $userId, int $adminId, string $role, string $status): bool
    {
        $allowedRoles = ['student', 'teacher', 'organization', 'admin'];
        $allowedStatuses = ['active', 'pending', 'suspended', 'deleted'];

        if (!in_array($role, $allowedRoles, true) || !in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'UPDATE users SET role = :role, status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id'
            );
            $statement->execute(['role' => $role, 'status' => $status, 'id' => $userId]);

            $this->log($adminId, 'updated_user', 'user', $userId, ['role' => $role, 'status' => $status]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function moderationQueue(): array
    {
        return $this->db->query(
            'SELECT r.id, r.title, r.publication_status, r.verification_status,
                    r.created_at, r.permission_confirmed,
                    u.first_name, u.last_name, sub.name AS subject_name
             FROM resources r
             INNER JOIN users u ON u.id = r.uploader_id
             LEFT JOIN subjects sub ON sub.id = r.subject_id
             WHERE r.publication_status IN ("pending","rejected")
                OR r.verification_status IN ("NEEDS_REVIEW","MISMATCH","PROCESSING_FAILED")
             ORDER BY r.created_at ASC'
        )->fetchAll();
    }

    public function updateResource(int $resourceId, int $adminId, string $status, ?string $notes = null): bool
    {
        $allowed = ['pending', 'published', 'rejected', 'removed'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'UPDATE resources
                 SET publication_status = :status,
                     visibility = CASE WHEN :visibility_status = "published" THEN "public" ELSE "restricted" END,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id'
            );

            $statement->execute([
                'status' => $status,
                'visibility_status' => $status,
                'id' => $resourceId,
            ]);

            $this->log($adminId, 'updated_resource', 'resource', $resourceId, ['status' => $status, 'notes' => $notes]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function listReports(): array
    {
        return $this->db->query(
            'SELECT rep.*, r.title AS resource_title,
                    u.first_name AS reporter_first_name, u.last_name AS reporter_last_name,
                    reviewer.first_name AS reviewer_first_name, reviewer.last_name AS reviewer_last_name
             FROM reports rep
             INNER JOIN resources r ON r.id = rep.resource_id
             INNER JOIN users u ON u.id = rep.reporter_id
             LEFT JOIN users reviewer ON reviewer.id = rep.reviewed_by
             ORDER BY FIELD(rep.status, "open","investigating","escalated","resolved","dismissed"), rep.created_at DESC'
        )->fetchAll();
    }

    public function updateReport(int $reportId, int $adminId, string $status, string $resolutionNotes): bool
    {
        $allowed = ['open', 'investigating', 'resolved', 'dismissed', 'escalated'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'UPDATE reports
                 SET status = :status,
                     resolution_notes = :notes,
                     reviewed_by = :reviewed_by,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id'
            );
            $statement->execute([
                'status' => $status,
                'notes' => $resolutionNotes,
                'reviewed_by' => $adminId,
                'id' => $reportId,
            ]);

            $this->log($adminId, 'updated_report', 'report', $reportId, ['status' => $status]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }

    }

    public function listOrganizations(): array
    {
        return $this->db->query(
            'SELECT * FROM organizations ORDER BY is_verified ASC, name ASC'
        )->fetchAll();
    }

    public function updateOrganization(int $organizationId, int $adminId, bool $verified, string $status): bool
    {
        $allowedStatuses = ['active', 'pending', 'suspended'];
        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'UPDATE organizations
                 SET is_verified = :verified, status = :status, updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id'
            );
            $statement->execute(['verified' => $verified ? 1 : 0, 'status' => $status, 'id' => $organizationId]);

            $this->log($adminId, 'updated_organization', 'organization', $organizationId, ['verified' => $verified, 'status' => $status]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    private function log(int $adminId, string $action, string $entityType, int $entityId, array $details): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO admin_activity_logs
                (admin_id, action, entity_type, entity_id, details, ip_address)
             VALUES (:admin_id, :action, :entity_type, :entity_id, :details, :ip_address)'
        );
        $statement->execute([
            'admin_id' => $adminId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => json_encode($details, JSON_UNESCAPED_UNICODE),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }
}
