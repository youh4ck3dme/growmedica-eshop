<?php

namespace App\Services\AI;

/**
 * Detects potential health-related information in user inputs.
 * Used to trigger the GDPR Consent Flow if sensitive data is detected.
 */
class MedicalDataDetector
{
    private array $keywords = [
        // Slovak medical keywords
        'bolesť', 'liek', 'choroba', 'príznak', 'diagnóza', 'terapia', 'liečba',
        'zápal', 'infekcia', 'tlak', 'cukrovka', 'alergia', 'reakcia', 'vedľajšie účinky',
        'dávkovanie', 'tehotenstvo', 'koža', 'žalúdok', 'srdce', 'pľúca', 'krv',
        'vitamín', 'doplnok', 'recept', 'doktor', 'lekár', 'nemocnica', 'zdravie',
        // Common medical terms/latin
        'pharma', 'medica', 'klinika', 'imunita', 'metabolizmus'
    ];

    /**
     * Detects if the text likely contains medical/health information.
     */
    public function containsMedicalInfo(string $text): bool
    {
        $text = mb_strtolower($text);
        
        foreach ($this->keywords as $keyword) {
            if (mb_strpos($text, $keyword) !== false) {
                return true;
            }
        }

        // Basic check for drug-like patterns (e.g., dosage 500mg)
        if (preg_match('/\b\d+\s*(mg|g|ml|l|ks)\b/i', $text)) {
            return true;
        }

        return false;
    }

    /**
     * High-confidence check using a specialized model (Placeholder for AI-based detection).
     */
    public function isHighRisk(string $text): bool
    {
        // In production, this could call a small, fast local LLM or a specialized classifier
        // to reduce false positives from the keyword-based approach.
        return $this->containsMedicalInfo($text);
    }
}
