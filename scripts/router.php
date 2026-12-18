<?php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (preg_match('~^/(?:scripts|docs|start-local[.]ps1)(?:/|$)~i',$path) || preg_match('~(?:^|/)\.|wp-config|\\\\~i', $path)) {
    http_response_code(403);
    exit;
}
if (is_file($_SERVER['DOCUMENT_ROOT'].$path) || str_starts_with($path,'/wp-admin')) return false;
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $_SERVER['DOCUMENT_ROOT'].'/index.php';
