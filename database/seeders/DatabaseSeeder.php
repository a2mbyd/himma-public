<?php

namespace Database\Seeders;

use App\Models\Initiative;
use App\Models\Reward;
use App\Models\User;
use App\Models\UserLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin',
            'password' => Hash::make('Qw12as34zx56?'),
            'points' => 0,
        ]);

        $this->call(JordanianPeopleSeeder::class);

        $allUsers = User::query()->get();

        Initiative::factory(15)->approved()->recycle($allUsers)->create();
        Initiative::factory(15)->recycle($allUsers)->create();

        Reward::factory(10)->create();

        // روابط LinkedIn وYouTube للمستخدمين المُولَّدين بالفاكتوري (غير المُضافين عبر JordanianPeopleSeeder)
        $factoryUsers = User::query()
            ->whereDoesntHave('links')
            ->where('username', '!=', 'admin')
            ->get();

        foreach ($factoryUsers as $user) {
            $hash = crc32($user->username);

            if (abs($hash) % 10 < 7) {
                UserLink::query()->updateOrCreate(
                    ['user_id' => $user->id, 'platform' => 'linkedin'],
                    ['url' => 'https://www.linkedin.com/in/'.$user->username.'jo'],
                );
            }

            if (abs($hash >> 4) % 10 < 4) {
                UserLink::query()->updateOrCreate(
                    ['user_id' => $user->id, 'platform' => 'youtube'],
                    ['url' => 'https://www.youtube.com/@'.$user->username.'_vol'],
                );
            }
        }
    }
}
