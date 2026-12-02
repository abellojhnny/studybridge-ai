<?php

declare(strict_types=1);

final class DocumentAnalysisService
{
    public function analyze(string $text, array $declared): array
    {
        $apiKey = trim((string) getenv('AI_API_KEY'));

        if ($apiKey !== '') {
            return $this->analyzeWithExternalApi($text, $declared, $apiKey);
        }

        return $this->analyzeWithBasicFallback($text, $declared);
    }

    private function analyzeWithBasicFallback(string $text, array $declared): array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?: '');
        $words = $this->keywords($text);
        $titleWords = $this->keywords((string) $declared['title']);
        $subjectWords = $this->keywords((string) $declared['subject']);

        $titleOverlap = $this->overlapScore($titleWords, $words);
        $subjectOverlap = $this->overlapScore($subjectWords, $words);
        $courseOverlap = $this->overlapScore($this->keywords((string) $declared['course']), $words);

        $maxOverlap = max($titleOverlap, $subjectOverlap, $courseOverlap);
        $agreement = ($titleOverlap > 0 ? 1 : 0) + ($subjectOverlap > 0 ? 1 : 0);

        if ($maxOverlap >= 0.25 && $agreement >= 2) {
            $status = 'MATCH';
            $explanation = 'Basic keyword matching found substantial overlap between declared title or subject and extracted text.';
        } elseif ($titleOverlap > 0 || $subjectOverlap > 0 || $courseOverlap > 0) {
            $status = 'NEEDS_REVIEW';
            $explanation = 'Basic keyword matching found limited overlap. The classification is uncertain and needs review.';
        } else {
            $status = 'MISMATCH';
            $explanation = 'Basic keyword matching found little or no overlap with the declared title and subject.';
        }

        $sentences = preg_split('/(?<=[.!?])\s+/', $text) ?: [];
        $description = mb_substr(trim((string) ($sentences[0] ?? $text)), 0, 280);

        return [
            'detected_title' => $this->detectTitle($text, (string) $declared['title']),
            'detected_subject' => $this->detectSubject($text, (string) $declared['subject']),
            'detected_course' => $this->detectCourse($text, (string) $declared['course']),
            'detected_topics' => array_slice($words, 0, 12),
            'detected_description' => $description,
            'confidence_score' => round(min(100, ($maxOverlap * 70) + ($agreement * 15)), 2),
            'status' => $status,
            'explanation' => $explanation,
            'analyzer_mode' => 'basic_fallback',
        ];
    }

    private function analyzeWithExternalApi(string $text, array $declared, string $apiKey): array
    {
        $endpoint = trim((string) getenv('AI_API_ENDPOINT')) ?: 'https://api.openai.com/v1/chat/completions';
        $model = trim((string) getenv('AI_API_MODEL')) ?: 'gpt-4o-mini';

        $prompt = json_encode([
            'declared' => $declared,
            'document_text' => mb_substr($text, 0, 12000),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $payload = json_encode([
            'model' => $model,
            'temperature' => 0.1,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => 'Analyze educational document content. Return JSON with detected_title, detected_subject, detected_course, detected_topics, detected_description, confidence_score, status, and explanation. status must be MATCH, NEEDS_REVIEW, or MISMATCH. Never claim factual correctness or copyright ownership.'],
                ['role' => 'user', 'content' => $prompt ?: '{}'],
            ],
        ], JSON_UNESCAPED_UNICODE);

        $headers = [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ];

        $result = $this->postJson($endpoint, $headers, (string) $payload);
        if ($result['success'] !== true) {
            return $this->analysisFailure('External AI analysis failed: ' . $result['error']);
        }

        $body = json_decode((string) ($result['body'] ?? ''), true);
        $content = $body['choices'][0]['message']['content'] ?? null;
        $analysis = is_string($content) ? json_decode($content, true) : null;

        if (!is_array($analysis)) {
            return $this->analysisFailure('External AI returned invalid JSON.');
        }

        $status = strtoupper((string) ($analysis['status'] ?? 'NEEDS_REVIEW'));
        if (!in_array($status, ['MATCH', 'NEEDS_REVIEW', 'MISMATCH'], true)) {
            $status = 'NEEDS_REVIEW';
        }

        return [
            'detected_title' => (string) ($analysis['detected_title'] ?? ''),
            'detected_subject' => (string) ($analysis['detected_subject'] ?? ''),
            'detected_course' => (string) ($analysis['detected_course'] ?? ''),
            'detected_topics' => is_array($analysis['detected_topics'] ?? null) ? $analysis['detected_topics'] : [],
            'detected_description' => (string) ($analysis['detected_description'] ?? ''),
            'confidence_score' => is_numeric($analysis['confidence_score'] ?? null) ? (float) $analysis['confidence_score'] : null,
            'status' => $status,
            'explanation' => (string) ($analysis['explanation'] ?? 'External AI analysis completed.'),
            'analyzer_mode' => 'external_ai',
        ];
    }

    private function postJson(string $endpoint, array $headers, string $payload): array
    {
        $ch = curl_init($endpoint);
        if ($ch === false) {
            return ['success' => false, 'error' => 'cURL could not initialize.'];
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
        ]);

        $body = curl_exec($ch);
        $error = curl_error($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false || $error !== '') {
            return ['success' => false, 'error' => $error ?: 'The AI request failed.'];
        }
        if ($statusCode < 200 || $statusCode >= 300) {
            return ['success' => false, 'error' => 'HTTP ' . $statusCode];
        }

        return ['success' => true, 'body' => $body];
    }

    private function analysisFailure(string $message): array
    {
        return [
            'detected_title' => null,
            'detected_subject' => null,
            'detected_course' => null,
            'detected_topics' => [],
            'detected_description' => null,
            'confidence_score' => null,
            'status' => 'PROCESSING_FAILED',
            'explanation' => $message,
            'analyzer_mode' => 'external_ai',
        ];
    }

    private function keywords(string $text): array
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s]/', ' ', $text) ?: '';
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $stopWords = ['the', 'and', 'for', 'with', 'from', 'this', 'that', 'into', 'chapter', 'lesson', 'module', 'basic', 'introduction'];
        $words = array_values(array_filter($words, static fn(string $word): bool => mb_strlen($word) >= 4 && !in_array($word, $stopWords, true)));

        return array_values(array_unique($words));
    }

    private function overlapScore(array $declaredWords, array $documentWords): float
    {
        if ($declaredWords === [] || $documentWords === []) {
            return 0.0;
        }

        $overlap = count(array_intersect($declaredWords, $documentWords));
        return $overlap / count($declaredWords);
    }

    private function detectTitle(string $text, string $fallback): string
    {
        $firstLine = trim(preg_split('/[\r\n.!?]/', $text)[0] ?? '');
        return mb_substr($firstLine ?: $fallback, 0, 255);
    }

    private function detectSubject(string $text, string $fallback): string
    {
        $subjectMap = [
            'computer programming' => ['algorithm', 'variable', 'programming', 'conditional', 'code'],
            'mathematics' => ['algebra', 'geometry', 'calculus', 'equation', 'mathematics'],
            'science' => ['biology', 'chemistry', 'physics', 'experiment', 'scientific'],
        ];

        $text = strtolower($text);
        foreach ($subjectMap as $subject => $terms) {
            foreach ($terms as $term) {
                if (str_contains($text, $term)) {
                    return $subject;
                }
            }
        }

        return $fallback;
    }

    private function detectCourse(string $text, string $fallback): string
    {
        if (str_contains(strtolower($text), 'programming') || str_contains(strtolower($text), 'algorithm')) {
            return 'Information Technology';
        }

        return $fallback;
    }
}
