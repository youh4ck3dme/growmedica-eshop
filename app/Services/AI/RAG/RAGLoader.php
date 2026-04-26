<?php

namespace App\Services\AI\RAG;

use App\Models\Database;
use Exception;

/**
 * Service to load and manage the knowledge base (RAG).
 */
class RAGLoader
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Loads a text document into the knowledge base.
     */
    public function loadDocument(string $title, string $content, string $source, array $metadata = []): bool
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO knowledge_base (title, content, source, metadata) VALUES (?, ?, ?, ?)");
            return $stmt->execute([
                $title,
                $content,
                $source,
                json_encode($metadata)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Searches the knowledge base for relevant information (Keyword/FTS search).
     */
    public function search(string $query, int $limit = 3): array
    {
        // Simple keyword-based search (can be upgraded to VSS/Embeddings later)
        $stmt = $this->db->prepare("SELECT title, content, source FROM knowledge_base WHERE content LIKE ? OR title LIKE ? LIMIT ?");
        $searchTerm = "%{$query}%";
        $stmt->execute([$searchTerm, $searchTerm, $limit]);
        
        return $stmt->fetchAll();
    }

    /**
     * Simulated PDF Parser (In real life, use Smalot/PdfParser)
     */
    public function loadFromPdf(string $filePath): void
    {
        // Placeholder: In a real environment, we would parse the PDF here.
        // For now, we simulate extraction.
        $filename = basename($filePath);
        $content = "Simulovaný obsah z PDF dokumentu $filename. Obsahuje informácie o zložení, dávkovaní a vedľajších účinkoch produktu.";
        
        $this->loadDocument($filename, $content, $filePath, ['type' => 'pdf_import']);
    }
}
