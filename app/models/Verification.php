<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class Verification extends Model
{
    public function getLatest(int $resourceId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM ai_verifications WHERE resource_id = :resource_id ORDER BY created_at DESC, id DESC LIMIT 1'
        );
        $statement->execute(['resource_id' => $resourceId]);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function getHistory(int $resourceId): array
    {
        $statement = $this->db->prepare(
            'SELECT vh.*, u.first_name, u.last_name
             FROM verification_history vh
             LEFT JOIN users u ON u.id = vh.actor_id
             WHERE vh.resource_id = :resource_id
             ORDER BY vh.created_at DESC, vh.id DESC'
        );
        $statement->execute(['resource_id' => $resourceId]);

        return $statement->fetchAll();
    }

    public function record(int $resourceId, array $result, ?string $extractedTextPath, array $textMetadata = []): int
    {
        $this->db->beginTransaction();

        try {
            $previous = $this->getLatestStatus($resourceId);

            $statement = $this->db->prepare(
                'INSERT INTO ai_verifications
                    (resource_id, detected_title, detected_subject, detected_course,
                     detected_topics, detected_description, extracted_text_sample,
                     confidence_score, status, explanation, analyzer_mode)
                 VALUES
                    (:resource_id, :detected_title, :detected_subject, :detected_course,
                     :detected_topics, :detected_description, :extracted_text_sample,
                     :confidence_score, :status, :explanation, :analyzer_mode)'
            );
            $statement->execute([
                'resource_id' => $resourceId,
                'detected_title' => $result['detected_title'] ?: null,
                'detected_subject' => $result['detected_subject'] ?: null,
                'detected_course' => $result['detected_course'] ?: null,
                'detected_topics' => json_encode($result['detected_topics'] ?? [], JSON_UNESCAPED_UNICODE),
                'detected_description' => $result['detected_description'] ?: null,
                'extracted_text_sample' => mb_substr((string) ($textMetadata['sample'] ?? ''), 0, 5000),
                'confidence_score' => $result['confidence_score'],
                'status' => $result['status'],
                'explanation' => $result['explanation'],
                'analyzer_mode' => $result['analyzer_mode'],
            ]);

            $verificationId = (int) $this->db->lastInsertId();

            $history = $this->db->prepare(
                'INSERT INTO verification_history
                    (resource_id, ai_verification_id, actor_id, previous_status, new_status, source, notes)
                 VALUES
                    (:resource_id, :ai_verification_id, :actor_id, :previous_status, :new_status, :source, :notes)'
            );
            $history->execute([
                'resource_id' => $resourceId,
                'ai_verification_id' => $verificationId,
                'actor_id' => $textMetadata['actor_id'] ?? null,
                'previous_status' => $previous,
                'new_status' => $result['status'],
                'source' => $textMetadata['source'] ?? 'system',
                'notes' => $result['explanation'],
            ]);

            $resourceUpdate = $this->db->prepare(
                'UPDATE resources
                 SET verification_status = :status,
                     publication_status = CASE
                         WHEN :publication_status_match = "MATCH" THEN CASE WHEN publication_status = "pending" THEN "published" ELSE publication_status END
                         WHEN :publication_status_review = "NEEDS_REVIEW" THEN "pending"
                         WHEN :publication_status_mismatch = "MISMATCH" THEN "pending"
                         ELSE publication_status
                     END,
                     visibility = CASE WHEN :visibility_match = "MATCH" THEN "public" ELSE visibility END,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :resource_id'
            );
            $resourceUpdate->execute([
                'status' => $result['status'],
                'publication_status_match' => $result['status'],
                'publication_status_review' => $result['status'],
                'publication_status_mismatch' => $result['status'],
                'visibility_match' => $result['status'],
                'resource_id' => $resourceId,
            ]);

            if ($extractedTextPath !== null) {
                $fileUpdate = $this->db->prepare(
                    'UPDATE resource_files
                     SET extracted_text_path = :path,
                         security_status = CASE WHEN security_status = "pending" THEN "clean" ELSE security_status END
                     WHERE resource_id = :resource_id'
                );
                $fileUpdate->execute([
                    'path' => $extractedTextPath,
                    'resource_id' => $resourceId,
                ]);
            }

            $this->db->commit();
            return $verificationId;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    private function getLatestStatus(int $resourceId): ?string
    {
        $statement = $this->db->prepare(
            'SELECT verification_status FROM resources WHERE id = :resource_id LIMIT 1'
        );
        $statement->execute(['resource_id' => $resourceId]);
        $status = $statement->fetchColumn();

        return $status === false ? null : (string) $status;
    }
}
