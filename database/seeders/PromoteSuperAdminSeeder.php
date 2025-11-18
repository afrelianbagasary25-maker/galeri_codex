<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class PromoteSuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $u = User::find(1);
        if ($u) {
            $u->is_super_admin = true;
            $u->is_admin = true;
            $u->is_active = true;
            $u->save();
            $this->command->info('Promoted user #1 to super admin.');
        } else {
            $this->command->warn('User #1 not found.');
        }
    }
}
