<?php

namespace ClubVital\Domain\Notifications;

interface EmailSenderInterface
{
    public function send(string $to, string $subject, string $htmlBody, ?string $textBody = null): bool;
}
