<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNewsAppTables extends Migration
{
    public function up()
    {
        // 1. Categories Table
        if (!$this->db->tableExists('categories')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => false,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('categories', true);
        }

        // 2. Users Table
        if (!$this->db->tableExists('users')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => false,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'password' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'role' => [
                    'type'       => 'ENUM',
                    'constraint' => ['admin', 'reporter', 'reader'],
                    'default'    => 'reader',
                ],
                'created_at' => [
                    'type'    => 'TIMESTAMP',
                    'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('email');
            $this->forge->createTable('users', true);
        }

        // 3. Articles Table
        if (!$this->db->tableExists('articles')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => false,
                    'auto_increment' => true,
                ],
                'category_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                ],
                'author_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                ],
                'title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 280,
                ],
                'summary' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'body' => [
                    'type' => 'LONGTEXT',
                ],
                'image' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['draft', 'published'],
                    'default'    => 'draft',
                ],
                'published_at' => [
                    'type' => 'TIMESTAMP',
                    'null' => true,
                ],
                'created_at' => [
                    'type'    => 'TIMESTAMP',
                    'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
                ],
                'is_breaking' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'views' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('articles', true);
        }

        // 4. Comments Table
        if (!$this->db->tableExists('comments')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => false,
                    'auto_increment' => true,
                ],
                'article_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                ],
                'comment' => [
                    'type' => 'TEXT',
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['pending', 'approved', 'rejected'],
                    'default'    => 'pending',
                ],
                'created_at' => [
                    'type'    => 'TIMESTAMP',
                    'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('comments', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('comments', true);
        $this->forge->dropTable('articles', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('categories', true);
    }
}

