<?php

namespace App\Services\AI;

use App\Models\User;

/**
 * Manages user consents for processing special categories of personal data (GDPR Article 9).
 * Specifically focused on health data in the GrowMedica e-commerce context.
 */
class ConsentManager
{
    private const CONSENT_TYPE_HEALTH_DATA = 'health_data_processing';

    /**
     * Checks if the user has given explicit consent for health data processing.
     */
    public function hasConsent(int $userId): bool
    {
        // In a real scenario, this would query a 'user_consents' table.
        // For this implementation, we'll simulate the check.
        $db = \App\Models\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id FROM user_consents WHERE user_id = ? AND consent_type = ? AND status = 'granted' ORDER BY granted_at DESC LIMIT 1");
        $stmt->execute([$userId, self::CONSENT_TYPE_HEALTH_DATA]);
        return (bool)$stmt->fetch();
    }

    /**
     * Records an explicit consent.
     */
    public function grantConsent(int $userId, string $ipAddress, string $userAgent): bool
    {
        $db = \App\Models\Database::getInstance()->getConnection();
        
        // Ensure the table exists
        $this->ensureTableExists($db);

        $stmt = $db->prepare("
            INSERT INTO user_consents (user_id, consent_type, status, ip_address, user_agent, granted_at)
            VALUES (?, ?, 'granted', ?, ?, CURRENT_TIMESTAMP)
        ");
        
        return $stmt->execute([
            $userId,
            self::CONSENT_TYPE_HEALTH_DATA,
            $ipAddress,
            $userAgent
        ]);
    }

    /**
     * Revokes consent (GDPR Right to Withdraw).
     */
    public function revokeConsent(int $userId): bool
    {
        $db = \App\Models\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE user_consents SET status = 'revoked', revoked_at = CURRENT_TIMESTAMP WHERE user_id = ? AND consent_type = ?");
        return $stmt->execute([$userId, self::CONSENT_TYPE_HEALTH_DATA]);
    }

    /**
     * Simple migration to ensure consent storage exists.
     */
    private function ensureTableExists($db): void
    {
        $db->exec("
            CREATE TABLE IF NOT EXISTS user_consents (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                consent_type TEXT NOT NULL,
                status TEXT NOT NULL, -- granted, revoked
                ip_address TEXT,
                user_agent TEXT,
                granted_at DATETIME,
                revoked_at DATETIME
            )
        ");
    }
}
