<?php

declare(strict_types=1);

final class DocumentExtractionService
{
    public function extract(string $path, string $mimeType): array
    {
        if (!is_file($path) || filesize($path) === 0) {
            return ['success' => false, 'text' => '', 'error' => 'The file is empty or unavailable.'];
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($extension === 'docx' || $mimeType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
            return $this->extractDocx($path);
        }

        if ($extension === 'pptx' || $mimeType === 'application/vnd.openxmlformats-officedocument.presentationml.presentation') {
            return $this->extractPptx($path);
        }

        if ($extension === 'pdf' || $mimeType === 'application/pdf') {
            return $this->extractPdf($path);
        }

        return ['success' => false, 'text' => '', 'error' => 'Unsupported document type.'];
    }

    private function extractDocx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return ['success' => false, 'text' => '', 'error' => 'DOCX archive could not be opened.'];
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            return ['success' => false, 'text' => '', 'error' => 'DOCX document content was not found.'];
        }

        $xml = preg_replace('/<w:tab[^>]*\/?\s*>/i', ' ', $xml) ?: $xml;
        $xml = preg_replace('/<\/w:p>/i', "\n", $xml) ?: $xml;
        $text = strip_tags($xml);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');

        return $this->finishText($text);
    }

    private function extractPptx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return ['success' => false, 'text' => '', 'error' => 'PPTX archive could not be opened.'];
        }

        $slides = [];
        for ($index = 1; $index <= $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index - 1);
            if ($name !== false && preg_match('#^ppt/slides/slide\d+\.xml$#', $name)) {
                $slides[] = $name;
            }
        }

        usort($slides, static function (string $left, string $right): int {
            preg_match('/slide(\d+)\.xml$/', $left, $leftMatch);
            preg_match('/slide(\d+)\.xml$/', $right, $rightMatch);
            return ((int) ($leftMatch[1] ?? 0)) <=> ((int) ($rightMatch[1] ?? 0));
        });

        $textParts = [];
        foreach ($slides as $slide) {
            $xml = $zip->getFromName($slide);
            if ($xml !== false) {
                $textParts[] = strip_tags(preg_replace('/<\/a:t>/i', ' ', $xml) ?: $xml);
            }
        }

        $zip->close();
        $text = html_entity_decode(implode("\n", $textParts), ENT_QUOTES | ENT_XML1, 'UTF-8');

        return $this->finishText($text);
    }

    private function extractPdf(string $path): array
    {
        $binary = file_get_contents($path);
        if ($binary === false) {
            return ['success' => false, 'text' => '', 'error' => 'PDF could not be read.'];
        }

        $text = '';

        if (preg_match_all('/(?:<<.*?>>)?\s*(?:BT\s*)(.*?)(?:ET)/s', $binary, $matches)) {
            foreach ($matches[1] as $content) {
                if (preg_match_all('/\(([^()]*)\)/s', $content, $stringMatches)) {
                    foreach ($stringMatches[1] as $string) {
                        $text .= preg_replace('/\\([()\\])/s', '$1', $string) . " ";
                    }
                }

                if (preg_match_all('/<([0-9A-Fa-f]+)>/s', $content, $hexMatches)) {
                    foreach ($hexMatches[1] as $hex) {
                        $text .= hex2bin($hex) . " ";
                    }
                }
            }
        }

        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim((string) $text);

        if ($text === '') {
            return [
                'success' => false,
                'text' => '',
                'error' => 'PDF text was unreadable. Scanned or image-only PDFs require OCR/manual review.',
            ];
        }

        return $this->finishText($text);
    }

    private function finishText(string $text): array
    {
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $text) ?: '';
        $text = html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?: '');

        if (mb_strlen($text) < 20) {
            return ['success' => false, 'text' => $text, 'error' => 'Extracted text is too short for reliable analysis.'];
        }

        return ['success' => true, 'text' => mb_substr($text, 0, 50000), 'error' => null];
    }
}
