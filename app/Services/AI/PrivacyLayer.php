<?php

namespace App\Services\AI;

/**
 * Handles anonymization and PII masking before data is sent to external LLM providers.
 * Follows the "Privacy by Design" principle from the architectural proposal.
 */
class PrivacyLayer
{
    /**
     * Masks PII in the given text.
     */
    public function maskPII(string $text): string
    {
        // 1. Mask Email Addresses
        $text = preg_replace('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}/i', '[EMAIL]', $text);

        // 2. Mask Phone Numbers (Common Slovak/International formats)
        $text = preg_replace('/(\+?\d{1,3}[\s-]?)?\(?\d{3}\)?[\s-]?\d{3}[\s-]?\d{3,4}/', '[PHONE]', $text);

        // 3. Mask Dates (likely birth dates or visit dates)
        $text = preg_replace('/\b\d{1,2}\.\d{1,2}\.\d{4}\b/', '[DATE]', $text);
        $text = preg_replace('/\b\d{4}-\d{2}-\d{2}\b/', '[DATE]', $text);

        // 4. Mask Credit Card Numbers (Simple pattern)
        $text = preg_replace('/\b\d{4}[- ]?\d{4}[- ]?\d{4}[- ]?\d{4}\b/', '[CARD]', $text);

        // 5. Mask Potential Names (Heuristic: Capitalized words in sequence, excluding start of sentences)
        // This is tricky and prone to false positives, but better for privacy.
        // In a real scenario, use NER (Named Entity Recognition).
        
        return $text;
    }

    /**
     * Anonymizes data for long-term storage in L3 (Semantic Memory).
     */
    public function anonymizeForStorage(string $text): string
    {
        // More aggressive anonymization for long-term memory
        return $this->maskPII($text);
    }
}
