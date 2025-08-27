<?php

/**
 * Para sa pag handle ng mga failed login attempts either unknown username o incorrect ang password
 */
function handleFlood($conn, $userId, $ipAddress, $maxFailedAttempt, $failedAttemptExpires, $statusMessage)
{
    $expiresAt = (new DateTime())->modify("+$failedAttemptExpires minutes")->format('Y-m-d H:i:s');

    $flood = getFloodRecord($conn, $userId, $ipAddress);

    if ($flood) {
        $currentFails = $flood['Failed_count'] + 1;
        updateFlood($conn, $flood['ID'], $expiresAt);
    } else {
        createFlood($conn, $userId, $ipAddress, $expiresAt);
        $currentFails = 1;
    }

    if ($currentFails >= $maxFailedAttempt) {
        $remainingMinutes = $failedAttemptExpires;
        header("Location: /auth/login?status=Too many failed attempts. Try again in $remainingMinutes minutes.");
        exit();
    }

    $retriesLeft = $maxFailedAttempt - $currentFails;
    header("Location: /auth/login?status=$statusMessage Retries left: $retriesLeft");
    exit();
}

/**
 * Check kung ang flood record ay nakalock pa or hindi pa expired
 */
function checkLockout($flood, $maxFailedAttempt)
{
    if (!$flood) return false;

    if ($flood['Failed_count'] >= $maxFailedAttempt) {
        $now = new DateTime();
        $expires = new DateTime($flood['Expires_at']);

        if ($expires > $now) {
            $remaining = $expires->getTimestamp() - $now->getTimestamp();
            $minutes = intdiv($remaining, 60);
            $seconds = $remaining % 60;

            $minuteLabel = $minutes === 1 ? "minute" : "minutes";
            $secondLabel = $seconds === 1 ? "second" : "seconds";

            $timeParts = [];
            if ($minutes > 0) $timeParts[] = "$minutes $minuteLabel";
            if ($seconds > 0) $timeParts[] = "$seconds $secondLabel";

            $timeString = implode(" and ", $timeParts);

            header("Location: /auth/login?status=" . urlencode("Too many failed attempts. Try again in $timeString."));
            exit();
        }
    }

    return false;
}
