<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    private const TOTAL_USERS = 1000000;
    private const BATCH_SIZE = 5000;

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $bar = $this->command->getOutput()->createProgressBar(self::TOTAL_USERS);
        $bar->start();

        for ($batch = 0; $batch < self::TOTAL_USERS; $batch += self::BATCH_SIZE) {
            $users = User::factory()
                ->count(self::BATCH_SIZE)
                ->make()
                ->map(fn ($u) => $u->getAttributes())
                ->toArray();
         
            DB::table('users')->insert($users);
            $bar->advance(self::BATCH_SIZE);
        }

        $bar->finish();
        $this->command->newLine();
    }
}
