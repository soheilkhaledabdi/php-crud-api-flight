<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class UserSeeder extends AbstractSeed
{
    public function run(): void
    {
        $table = $this->table('users');
        $adapter = $this->getAdapter();

        $existing = $adapter->fetchRow("SELECT id FROM users WHERE email = 'admin@example.com'");

        if ($existing) {
            return;
        }

        $table->insert([
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ])->saveData();
    }
}
