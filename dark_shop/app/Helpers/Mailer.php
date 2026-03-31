<?php
/**
 * Mailer Helper — sends email via SMTP or PHP mail() fallback.
 */
class Mailer {
    public static function send(string $to, string $subject, string $body): bool {
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_USERNAME . ">\r\n";
        $headers .= "Reply-To: " . MAIL_USERNAME . "\r\n";
        $headers .= "X-Mailer: PHP/" . PHP_VERSION;

        if (defined('MAIL_HOST') && MAIL_HOST && MAIL_HOST !== 'smtp.example.com') {
            return self::sendSmtp($to, $subject, $body, $headers);
        }
        return mail($to, $subject, $body, $headers);
    }

    private static function sendSmtp(string $to, string $subject, string $body, string $headers): bool {
        $port = defined('MAIL_PORT') ? MAIL_PORT : 587;
        $encryption = defined('MAIL_ENCRYPTION') ? MAIL_ENCRYPTION : 'tls';

        $prefix = ($encryption === 'ssl') ? 'ssl://' : '';
        $socket = @fsockopen($prefix . MAIL_HOST, $port, $errno, $errstr, 10);
        if (!$socket) return false;

        $send = function ($cmd) use ($socket) { fwrite($socket, $cmd . "\r\n"); };
        $read = function () use ($socket) { return fgets($socket, 515); };

        $read(); // Server greeting
        $send("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
        while (($line = $read()) && substr($line, 3, 1) !== ' ') {}

        if ($encryption === 'tls') {
            $send("STARTTLS");
            $read();
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            $send("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
            while (($line = $read()) && substr($line, 3, 1) !== ' ') {}
        }

        $send("AUTH LOGIN");
        $read();
        $send(base64_encode(MAIL_USERNAME));
        $read();
        $send(base64_encode(MAIL_PASSWORD));
        $response = $read();
        if (substr($response, 0, 3) !== '235') { fclose($socket); return false; }

        $send("MAIL FROM: <" . MAIL_USERNAME . ">");
        $read();
        $send("RCPT TO: <{$to}>");
        $read();
        $send("DATA");
        $read();

        $message  = "To: {$to}\r\n";
        $message .= "Subject: {$subject}\r\n";
        $message .= $headers . "\r\n\r\n";
        $message .= $body . "\r\n";
        $send($message . "\r\n.");
        $read();
        $send("QUIT");
        fclose($socket);
        return true;
    }

    /** Send email verification link */
    public static function sendVerification(string $to, string $token): bool {
        $link = APP_URL . '/verify-email?token=' . $token;
        $subject = 'Verify your email — ' . APP_NAME;
        $body = self::template('Verify Your Email', "
            <p>Hi there,</p>
            <p>Click the button below to verify your email address:</p>
            <p><a href='{$link}' style='background:#00ff88;color:#000;padding:12px 24px;text-decoration:none;border-radius:4px;font-weight:bold;display:inline-block'>Verify Email</a></p>
            <p>Or copy this link: <br><a href='{$link}'>{$link}</a></p>
            <p>This link expires in 24 hours.</p>
        ");
        return self::send($to, $subject, $body);
    }

    /** Send password reset link */
    public static function sendPasswordReset(string $to, string $token): bool {
        $link = APP_URL . '/reset-password?token=' . $token;
        $subject = 'Reset your password — ' . APP_NAME;
        $body = self::template('Password Reset', "
            <p>Hi there,</p>
            <p>Click the button below to reset your password:</p>
            <p><a href='{$link}' style='background:#7b2fff;color:#fff;padding:12px 24px;text-decoration:none;border-radius:4px;font-weight:bold;display:inline-block'>Reset Password</a></p>
            <p>This link expires in 1 hour. If you didn't request this, ignore this email.</p>
        ");
        return self::send($to, $subject, $body);
    }

    /** Send order confirmation + download link */
    public static function sendOrderConfirmation(string $to, array $order): bool {
        $subject = 'Order Confirmed #' . $order['id'] . ' — ' . APP_NAME;
        $body = self::template('Order Confirmed!', "
            <p>Your order <strong>#" . $order['id'] . "</strong> has been confirmed.</p>
            <p>Total: <strong>" . CURRENCY_SYMBOL . number_format($order['total'], 2) . "</strong></p>
            <p><a href='" . APP_URL . "/dashboard/orders' style='background:#00ff88;color:#000;padding:12px 24px;text-decoration:none;border-radius:4px;font-weight:bold;display:inline-block'>View Downloads</a></p>
        ");
        return self::send($to, $subject, $body);
    }

    private static function template(string $title, string $bodyContent): string {
        return "<!DOCTYPE html><html><body style='background:#0a0a0f;color:#ccc;font-family:Arial,sans-serif;padding:30px'>
            <div style='max-width:600px;margin:0 auto;background:#12121a;border:1px solid #00ff8833;border-radius:12px;padding:40px'>
                <h2 style='color:#00ff88;margin-bottom:24px'>" . APP_NAME . " — {$title}</h2>
                {$bodyContent}
                <hr style='border-color:#333;margin-top:30px'>
                <p style='color:#666;font-size:12px'>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
            </div>
        </body></html>";
    }
}
