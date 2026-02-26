<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressesSeeder extends Seeder
{
    private const CHUNK_SIZE = 5000;

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $totalUsers = User::count();
        $bar = $this->command->getOutput()->createProgressBar($totalUsers);
        $bar->start();
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        User::select('id')
            ->orderBy('id')
            ->chunk(self::CHUNK_SIZE, function ($users) use ($bar) {
                $addresses = $users->map(function ($user) {
                    return [
                        ...Address::factory()->make()->toArray(),
                        'user_id'    => $user->id,
                    ];
                })->all();

                DB::table('user_addresses')->insert($addresses);
                $bar->advance(self::CHUNK_SIZE);
            });

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $bar->finish();
        $this->command->newLine();
    }
}
