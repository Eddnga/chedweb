<?php
/**
 * CHED Ops mail bridge.
 *
 * Put this ONE file on the hosting where your mailbox lives (the server behind mail.chedcodes.com),
 * e.g. public_html/mail-bridge.php, and set KEY below to the same long random code as
 * MAIL_BRIDGE_KEY in the CHED Ops .env. CHED Ops then sends its emails here over HTTPS and this
 * server sends them out with its own mail system, so they leave from your own mail server.
 *
 * Safe by design: every request must be signed with KEY, must be fresh (5 minutes), may only send
 * FROM your own domain, and is limited in size and recipients.
 */

const KEY = 'PUT-THE-SAME-LONG-RANDOM-CODE-AS-MAIL_BRIDGE_KEY-HERE';
const ALLOWED_FROM_DOMAINS = ['chedcodes.com'];
const SENDMAIL = '/usr/sbin/sendmail';
const MAX_BYTES = 10 * 1024 * 1024;
const MAX_RECIPIENTS = 50;

header('Content-Type: application/json');

function answer(int $code, array $data): never
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    answer(405, ['ok' => false, 'error' => 'POST only']);
}
if (strlen(KEY) < 32 || str_starts_with(KEY, 'PUT-')) {
    answer(500, ['ok' => false, 'error' => 'Bridge KEY not set']);
}

$body = file_get_contents('php://input', false, null, 0, MAX_BYTES + 1);
if ($body === false || strlen($body) > MAX_BYTES) {
    answer(413, ['ok' => false, 'error' => 'Too large']);
}
$signature = $_SERVER['HTTP_X_BRIDGE_SIGNATURE'] ?? '';
if (! hash_equals(hash_hmac('sha256', $body, KEY), $signature)) {
    answer(403, ['ok' => false, 'error' => 'Bad signature']);
}

$data = json_decode($body, true);
if (! is_array($data) || abs(time() - (int) ($data['time'] ?? 0)) > 300) {
    answer(400, ['ok' => false, 'error' => 'Stale or bad request']);
}

$from = (string) ($data['from'] ?? '');
$domain = strtolower(substr(strrchr($from, '@') ?: '', 1));
if (! filter_var($from, FILTER_VALIDATE_EMAIL) || ! in_array($domain, ALLOWED_FROM_DOMAINS, true)) {
    answer(403, ['ok' => false, 'error' => 'Sender not allowed: ' . $from]);
}

$to = array_values(array_filter((array) ($data['to'] ?? []), fn ($a) => is_string($a) && filter_var($a, FILTER_VALIDATE_EMAIL)));
if (! $to || count($to) > MAX_RECIPIENTS) {
    answer(400, ['ok' => false, 'error' => 'No valid recipients']);
}

$raw = base64_decode((string) ($data['raw'] ?? ''), true);
if ($raw === false || $raw === '') {
    answer(400, ['ok' => false, 'error' => 'Empty message']);
}

// Hand the finished email to this server's own mail system
$command = SENDMAIL . ' -i -f ' . escapeshellarg($from) . ' -- ' . implode(' ', array_map('escapeshellarg', $to));
$pipe = popen($command, 'w');
if (! $pipe) {
    answer(500, ['ok' => false, 'error' => 'Could not start sendmail']);
}
fwrite($pipe, str_replace("\r\n", "\n", $raw));
$status = pclose($pipe);

$status === 0
    ? answer(200, ['ok' => true])
    : answer(500, ['ok' => false, 'error' => 'sendmail exit code ' . $status]);
