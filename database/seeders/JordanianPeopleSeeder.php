<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class JordanianPeopleSeeder extends Seeder
{
    /**
     * مستخدمون تجريبيون بصفات شبيهة بمتطوعين من المملكة؛ يحمِّل تعريفات طويلة من
     * Database\Seeders\Data\jordanian_volunteers.php
     *
     * كلمة المرور الافتراضية قبل التجميع: كلمة المرور المعقّمة — نفس المعيار المتّبع في UserFactory («password»).
     */
    public function run(): void
    {
        /** @var list<array{username: string, password: string, birthdate: string, city: string, gender: string, phone: string, bio: string, points: int, role: string}> $profiles */
        $profiles = require __DIR__.'/Data/jordanian_volunteers.php';

        $reserved = ['admin'];

        DB::transaction(function () use ($profiles, $reserved): void {
            foreach ($profiles as $attributes) {
                if (in_array(strtolower($attributes['username']), $reserved, true)) {
                    continue;
                }

                $plain = $attributes['password'];
                $username = $attributes['username'];

                unset($attributes['password']);

                $user = User::query()->updateOrCreate(
                    ['username' => $username],
                    [
                        ...$attributes,
                        'password' => Hash::make($plain),
                    ],
                );

                $this->seedUserLinks($user, $username);
            }
        });

        $this->command?->info('تم تهيئة/تحديث '.count($profiles).' مستخدمًا من بيانات الأردن التجريبية.');
    }

    /**
     * يُنشئ روابط LinkedIn وYouTube وهمية لمستخدم بناءً على اسم مستخدمه.
     * نسبة 70% من المستخدمين يمتلكون LinkedIn و40% يمتلكون YouTube.
     */
    private function seedUserLinks(User $user, string $username): void
    {
        $hash = crc32($username);

        if (abs($hash) % 10 < 7) {
            UserLink::query()->updateOrCreate(
                ['user_id' => $user->id, 'platform' => 'linkedin'],
                ['url' => 'https://www.linkedin.com/in/'.$username.'jo'],
            );
        }

        if (abs($hash >> 4) % 10 < 4) {
            UserLink::query()->updateOrCreate(
                ['user_id' => $user->id, 'platform' => 'youtube'],
                ['url' => 'https://www.youtube.com/@'.$username.'_vol'],
            );
        }
    }
}
