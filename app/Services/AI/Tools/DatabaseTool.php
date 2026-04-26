<?php

namespace App\Services\AI\Tools;

use App\Models\Database;
use PDO;
use Exception;

/**
 * Implementation of a Database Tool for Neuron AI pattern.
 * Provides the agent with the ability to query products and orders safely.
 */
class DatabaseTool
{
    private $db;
    private $cacheFile;
    private $dialect;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->cacheFile = __DIR__ . '/../../../../storage/cache/db_schema.json';
        $this->dialect = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME);
        
        if (!is_dir(dirname($this->cacheFile))) {
            mkdir(dirname($this->cacheFile), 0777, true);
        }
    }

    /**
     * Generates a text representation of the database schema for the LLM.
     * Restricted to 'products' and 'orders' tables.
     */
    public function getSchemaDescription(): string
    {
        $cache = $this->getSchemaFromCache();
        if ($cache) {
            return $cache;
        }

        $tables = ['products', 'orders'];
        $schema = "Tento e-shop má nasledujúcu databázovú schému (Dialekt: {$this->dialect}):\n\n";

        foreach ($tables as $table) {
            $schema .= "Tabuľka: `{$table}`\n";
            $schema .= "Stĺpce:\n";
            
            if ($this->dialect === 'sqlite') {
                $stmt = $this->db->query("PRAGMA table_info({$table})");
                $columns = $stmt->fetchAll();
                foreach ($columns as $col) {
                    $pk = $col['pk'] ? ' (PRIMARY KEY)' : '';
                    $schema .= "- `{$col['name']}` {$col['type']}{$pk}\n";
                }
            } else {
                // MySQL / PostgreSQL (Basic implementation for Information Schema)
                $stmt = $this->db->prepare("SELECT column_name, data_type FROM information_schema.columns WHERE table_name = ?");
                $stmt->execute([$table]);
                $columns = $stmt->fetchAll();
                foreach ($columns as $col) {
                    $schema .= "- `{$col['column_name']}` {$col['data_type']}\n";
                }
            }
            $schema .= "\n";
        }

        $this->saveSchemaToCache($schema);
        return $schema;
    }

    /**
     * Executes a generated SQL query and returns the results.
     */
    public function executeQuery(string $sql): array
    {
        try {
            // Basic Safety: Allow ONLY SELECT queries
            if (stripos(trim($sql), 'SELECT') !== 0) {
                return ['error' => "Prístup zamietnutý: Povolené sú len SELECT dopyty."];
            }

            // Blacklist check for sensitive tables
            $blacklist = ['users', 'passwords', 'tokens', 'secrets'];
            foreach ($blacklist as $term) {
                if (stripos($sql, $term) !== false) {
                    return ['error' => "Prístup zamietnutý: Pokus o prístup k citlivým dátam."];
                }
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            return ['error' => "Nesprávny SQL dopyt: " . $e->getMessage()];
        }
    }

    private function getSchemaFromCache(): ?string
    {
        if (file_exists($this->cacheFile) && (time() - filemtime($this->cacheFile) < 3600)) {
            return file_get_contents($this->cacheFile);
        }
        return null;
    }

    private function saveSchemaToCache(string $schema): void
    {
        file_put_contents($this->cacheFile, $schema);
    }
}
