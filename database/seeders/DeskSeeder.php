<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SentWorker::query()->updateOrCreate(
            ['worker_name' => 'Worker 1'],
            [
                'worker_name' => 'Worker 1',
                'field_name' => 'Field 1',
                'monthly_gift' => 18.50,
                'last_letter' => '2026-12-02',
                'newsletter' => true,
                'sending_church' => 'Sending church 1',
                'prayer_need' => 'Notes for prayer need on record 1.'
            ]
        );
        \App\Models\SentWorker::query()->updateOrCreate(
            ['worker_name' => 'Worker 2'],
            [
                'worker_name' => 'Worker 2',
                'field_name' => 'Field 2',
                'monthly_gift' => 36.50,
                'last_letter' => '2026-12-03',
                'newsletter' => false,
                'sending_church' => 'Sending church 2',
                'prayer_need' => 'Notes for prayer need on record 2.'
            ]
        );
        \App\Models\SentWorker::query()->updateOrCreate(
            ['worker_name' => 'Worker 3'],
            [
                'worker_name' => 'Worker 3',
                'field_name' => 'Field 3',
                'monthly_gift' => 54.50,
                'last_letter' => '2026-12-04',
                'newsletter' => true,
                'sending_church' => 'Sending church 3',
                'prayer_need' => 'Notes for prayer need on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sentledger Ministry',
                'reach' => 'desk1@missionary-support-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Sentledger Ministry',
                'reach' => 'desk2@missionary-support-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Sentledger Ministry',
                'reach' => 'desk3@missionary-support-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
