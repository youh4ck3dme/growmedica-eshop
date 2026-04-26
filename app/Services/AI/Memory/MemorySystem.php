<?php

namespace App\Services\AI\Memory;

use App\Models\Database;
use PDO;

/**
 * Implements the multi-layer cognitive memory model (L1-L3).
 */
class MemorySystem
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * L1/L2: Stores a message in the episodic memory.
     */
    public function storeMessage(int $userId, string $role, string $content): void
    {
        $stmt = $this->db->prepare("INSERT INTO chat_history (user_id, role, content) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $role, $content]);
    }

    /**
     * L1/L2: Retrieves recent context for the conversation.
     */
    public function getRecentContext(int $userId, int $limit = 5): array
    {
        $stmt = $this->db->prepare("SELECT role, content FROM chat_history WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$userId, $limit]);
        $history = array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));
        
        return $history;
    }

    /**
     * L3: Stores a semantic fact about the user.
     */
    public function storeFact(int $userId, string $key, string $value): void
    {
        // Avoid duplicates
        $stmt = $this->db->prepare("DELETE FROM user_facts WHERE user_id = ? AND fact_key = ?");
        $stmt->execute([$userId, $key]);

        $stmt = $this->db->prepare("INSERT INTO user_facts (user_id, fact_key, fact_value) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $key, $value]);
    }

    /**
     * L3: Retrieves all known facts about the user.
     */
    public function getUserFacts(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT fact_key, fact_value FROM user_facts WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Summarization (Memory Hygiene): Prunes old messages while keeping facts.
     */
    public function pruneHistory(int $userId, int $keepCount = 20): void
    {
        $this->db->prepare("
            DELETE FROM chat_history 
            WHERE user_id = ? 
            AND id NOT IN (
                SELECT id FROM chat_history WHERE user_id = ? ORDER BY created_at DESC LIMIT ?
            )
        ")->execute([$userId, $userId, $keepCount]);
    }
}
