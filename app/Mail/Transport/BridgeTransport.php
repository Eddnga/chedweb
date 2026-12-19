<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * Sends email through the mail bridge (bridge/mail-bridge.php) over HTTPS.
 *
 * For hosting that blocks the mail ports (465/587/25): the site hands the finished email to a
 * small page on the server where the mailbox lives, and that server sends it the normal way.
 * Each request is signed with MAIL_BRIDGE_KEY so nobody else can use the bridge.
 */
class BridgeTransport extends AbstractTransport
{
    public function __construct(private string $url, private string $key, private int $timeout = 15)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $envelope = $message->getEnvelope();
        $body = json_encode([
            'from' => $envelope->getSender()->getAddress(),
            'to' => array_map(fn ($a) => $a->getAddress(), $envelope->getRecipients()),
            'raw' => base64_encode($message->toString()),
            'time' => time(),
        ]);

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-Bridge-Signature' => hash_hmac('sha256', $body, $this->key)])
                ->withBody($body, 'application/json')
                ->post($this->url);
        } catch (\Throwable $e) {
            throw new TransportException('Mail bridge could not be reached: ' . $e->getMessage(), 0, $e);
        }

        if (! $response->successful() || $response->json('ok') !== true) {
            throw new TransportException('Mail bridge refused the email (' . $response->status() . '): ' . mb_substr((string) $response->body(), 0, 200));
        }
    }

    public function __toString(): string
    {
        return 'bridge://' . parse_url($this->url, PHP_URL_HOST);
    }
}
