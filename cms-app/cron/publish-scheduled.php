<?php
declare(strict_types=1);

use PortfolioCms\Database\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require dirname(__DIR__) . '/bootstrap/app.php';
$db = Database::connection();
$db->beginTransaction();
try {
    $statement = $db->prepare(
        'UPDATE posts SET status = "published", published_at = scheduled_at, scheduled_at = NULL
         WHERE status = "scheduled" AND scheduled_at IS NOT NULL AND scheduled_at <= UTC_TIMESTAMP()'
    );
    $statement->execute();
    $count = $statement->rowCount();
    $db->commit();
    fwrite(STDOUT, sprintf("[%s] Published %d scheduled article(s).\n", gmdate(DATE_ATOM), $count));
} catch (Throwable $exception) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $exception;
}
