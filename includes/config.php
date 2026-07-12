<?php

if (!defined('BASE_URL')) {
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

    define('BASE_URL', substr($projectRoot, strlen($documentRoot)));
}
