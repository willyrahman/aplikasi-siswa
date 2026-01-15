<?php
require_once 'app/config/config.php';
require_once 'app/core/Database.php';

class SchemaUpdater {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function update() {
        // Add foto column if it doesn't exist
        $query = "SHOW COLUMNS FROM siswa LIKE 'foto'";
        $this->db->query($query);
        $result = $this->db->single();

        if (!$result) {
            $alterQuery = "ALTER TABLE siswa ADD COLUMN foto VARCHAR(255) DEFAULT 'default.jpg' AFTER alamat";
            $this->db->query($alterQuery);
            try {
                $this->db->execute();
                echo "Successfully added 'foto' column to 'siswa' table.\n";
            } catch (PDOException $e) {
                echo "Error adding column: " . $e->getMessage() . "\n";
            }
        } else {
            echo "'foto' column already exists.\n";
        }
        
        // Update existing records to have default.jpg if null
        $updateQuery = "UPDATE siswa SET foto = 'default.jpg' WHERE foto IS NULL OR foto = ''";
        $this->db->query($updateQuery);
        $this->db->execute();
        echo "Updated existing records with default photo.\n";
    }
}

$updater = new SchemaUpdater();
$updater->update();
