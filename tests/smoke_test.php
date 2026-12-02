<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';

$baseUrl = 'http://127.0.0.1:8088';
$failures = [];

function check(bool $condition, string $name, array &$failures): void
{
    if ($condition) {
        echo "PASS $name\n";
        return;
    }

    echo "FAIL $name\n";
    $failures[] = $name;
}

function request(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 10,
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return ['status' => $status, 'body' => is_string($body) ? $body : '', 'error' => $error];
}

check(class_exists('PDO'), 'PDO extension is available', $failures);

try {
    $db = Database::connect();
    $tableCount = (int) $db->query(
        "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'studybridge_ai'"
    )->fetchColumn();
    check($tableCount >= 16, 'Database contains the application tables', $failures);

    $requiredTables = ['users', 'resources', 'resource_files', 'ai_verifications', 'verification_history', 'downloads', 'bookmarks', 'reviews', 'reports', 'organizations'];
    foreach ($requiredTables as $table) {
        $exists = (bool) $db->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'studybridge_ai' AND table_name = " . $db->quote($table))->fetchColumn();
        check($exists, 'Table exists: ' . $table, $failures);
    }
} catch (Throwable $exception) {
    check(false, 'PDO database connection', $failures);
}

$login = request($baseUrl . '/login');
check($login['error'] === '' && $login['status'] === 200, 'Login page responds successfully', $failures);

$register = request($baseUrl . '/register');
check($register['error'] === '' && $register['status'] === 200, 'Registration page responds successfully', $failures);

$resources = request($baseUrl . '/resources');
check($resources['error'] === '' && $resources['status'] === 200, 'Public resource library responds successfully', $failures);

$search = request($baseUrl . '/resources?q=Programming&sort=most_recent');
check($search['error'] === '' && $search['status'] === 200, 'Search and sort route responds successfully', $failures);

$dashboard = request($baseUrl . '/dashboard');
check($dashboard['status'] === 302, 'Unauthenticated dashboard redirects', $failures);

$admin = request($baseUrl . '/admin');
check($admin['status'] === 302, 'Unauthenticated admin dashboard redirects', $failures);

check(extension_loaded('zip'), 'ZIP extraction extension is available', $failures);
check(extension_loaded('mbstring'), 'Multibyte text extension is available', $failures);
check(extension_loaded('curl') || function_exists('curl_init'), 'Optional AI cURL support is available', $failures);

if ($failures !== []) {
    echo "\nSmoke test failures: " . count($failures) . "\n";
    exit(1);
}

echo "\nAll smoke tests passed.\n";
