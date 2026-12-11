<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEditorRoleAndApiTokens extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE users MODIFY role ENUM('admin','editor','reporter','reader') DEFAULT 'reader'");

        // Only the SHA-256 hash of a token is stored, never the token itself.
        $this->db->query('CREATE TABLE IF NOT EXISTS api_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token_hash CHAR(64) NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )');
    }

    public function down()
    {
        $this->forge->dropTable('api_tokens', true);
        $this->db->query("UPDATE users SET role = 'reader' WHERE role = 'editor'");
        $this->db->query("ALTER TABLE users MODIFY role ENUM('admin','reporter','reader') DEFAULT 'reader'");
    }
}
