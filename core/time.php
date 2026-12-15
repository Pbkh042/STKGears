<?php
declare(strict_types=1);

function vietnam_timezone(): DateTimeZone
{
    return new DateTimeZone('Asia/Ho_Chi_Minh');
}

function format_order_time(string $utcTime): string
{
    $time = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $utcTime, new DateTimeZone('UTC'));
    if ($time === false || $time->format('Y-m-d H:i:s') !== $utcTime) {
        return '—';
    }
    return $time->setTimezone(vietnam_timezone())->format('d/m/Y H:i:s');
}

function vietnam_order_date(): string
{
    return (new DateTimeImmutable('now', vietnam_timezone()))->format('ymd');
}
