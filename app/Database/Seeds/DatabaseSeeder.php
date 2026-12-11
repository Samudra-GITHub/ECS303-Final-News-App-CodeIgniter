<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Sample categories
        $categories = [
            'world'      => 'World',
            'technology' => 'Technology',
            'business'   => 'Business',
            'education'  => 'Education',
            'sports'     => 'Sports',
        ];

        foreach ($categories as $slug => $name) {
            $exists = $this->db->table('categories')->where('slug', $slug)->countAllResults();
            if ($exists === 0) {
                $this->db->table('categories')->insert(['name' => $name, 'slug' => $slug]);
            }
        }

        // No admin account is seeded. Create it with: php spark admin:password
    }
}

