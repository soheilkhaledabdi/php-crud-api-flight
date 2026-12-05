<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class EnsureUsersPasswordColumn extends AbstractMigration
{
    public function up(): void
    {
        if (! $this->hasTable('users')) {
            return;
        }

        $table = $this->table('users');

        if (! $table->hasColumn('password')) {
            $table
                ->addColumn('password', 'string', [
                    'limit' => 255,
                    'null' => true,
                    'after' => 'email',
                ])
                ->update();
        }
    }

    public function down(): void
    {
        if (! $this->hasTable('users')) {
            return;
        }

        $table = $this->table('users');

        if ($table->hasColumn('password')) {
            $table->removeColumn('password')->update();
        }
    }
}
