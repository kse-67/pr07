<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
ignore_user_abort(true);
$known = (int)($_GET['version'] ?? 0);
$end = time() + 20;
do {
$state = json_decode(file_get_contents(__DIR__.'/state.json'), true);
if (($state['version'] ?? 0) > $known) break;
usleep(500000);
} while (time() < $end);
echo json_encode($state, JSON_UNESCAPED_UNICODE);