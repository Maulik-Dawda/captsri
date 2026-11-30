<?php
/**
 * CaptSri - TOTP / 2FA Helper (Google/Microsoft Authenticator compatible)
 * Implements RFC 6238 TOTP without external library
 */

class TOTP {
    private const DIGITS   = 6;
    private const PERIOD   = 30;
    private const ALGO     = 'sha1';
    private const BASE32_CHARS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a new random Base32-encoded secret
     */
    public static function generateSecret(int $length = 32): string {
        $chars  = self::BASE32_CHARS;
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        return $secret;
    }

    /**
     * Base32 decode
     */
    private static function base32Decode(string $secret): string {
        $secret  = strtoupper(str_replace('=', '', $secret));
        $chars   = self::BASE32_CHARS;
        $buffer  = 0;
        $bitsLeft = 0;
        $result  = '';
        foreach (str_split($secret) as $char) {
            $pos = strpos($chars, $char);
            if ($pos === false) continue;
            $buffer   = ($buffer << 5) | $pos;
            $bitsLeft += 5;
            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $result .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }
        return $result;
    }

    /**
     * Calculate TOTP code
     */
    public static function getCode(string $secret, ?int $timeSlice = null): string {
        $timeSlice = $timeSlice ?? (int)(time() / self::PERIOD);
        $key       = self::base32Decode($secret);
        $time      = pack('N*', 0) . pack('N*', $timeSlice);
        $hm        = hash_hmac(self::ALGO, $time, $key, true);
        $offset    = ord($hm[strlen($hm) - 1]) & 0x0F;
        $value     = (ord($hm[$offset]) & 0x7F) << 24
                   | (ord($hm[$offset + 1]) & 0xFF) << 16
                   | (ord($hm[$offset + 2]) & 0xFF) << 8
                   | (ord($hm[$offset + 3]) & 0xFF);
        return str_pad($value % (10 ** self::DIGITS), self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Verify a provided code (allows ±1 time step drift)
     */
    public static function verify(string $secret, string $code, int $discrepancy = 1): bool {
        $code = trim($code);
        if (strlen($code) !== self::DIGITS) return false;
        $timeSlice = (int)(time() / self::PERIOD);
        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            if (hash_equals(self::getCode($secret, $timeSlice + $i), $code)) return true;
        }
        return false;
    }

    /**
     * Generate a QR code URI for Google/Microsoft Authenticator
     */
    public static function getQRUri(string $account, string $secret, string $issuer = 'CaptSri Admin'): string {
        $params = [
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => 'SHA1',
            'digits'    => self::DIGITS,
            'period'    => self::PERIOD,
        ];
        $label = rawurlencode($issuer . ':' . $account);
        $query = http_build_query($params);
        return "otpauth://totp/{$label}?{$query}";
    }

    /**
     * Generate a QR code image URL using Google Charts API (or any public renderer)
     */
    public static function getQRCodeUrl(string $account, string $secret, string $issuer = 'CaptSri Admin'): string {
        $uri  = self::getQRUri($account, $secret, $issuer);
        $data = rawurlencode($uri);
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$data}";
    }

    /**
     * Generate backup codes
     */
    public static function generateBackupCodes(int $count = 8): array {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $raw = bin2hex(random_bytes(5));
            $codes[] = strtoupper(substr($raw, 0, 5) . '-' . substr($raw, 5));
        }
        return $codes;
    }

    /**
     * Hash backup codes for storage
     */
    public static function hashBackupCodes(array $codes): array {
        return array_map(fn($c) => password_hash(str_replace('-', '', strtolower($c)), PASSWORD_BCRYPT), $codes);
    }

    /**
     * Verify a backup code against stored hashes
     */
    public static function verifyBackupCode(string $code, array $hashedCodes): int|false {
        $code = str_replace('-', '', strtolower(trim($code)));
        foreach ($hashedCodes as $index => $hash) {
            if (!empty($hash) && password_verify($code, $hash)) return $index;
        }
        return false;
    }
}
