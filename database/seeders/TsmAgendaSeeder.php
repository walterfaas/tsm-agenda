<?php

namespace Database\Seeders;

use App\Enums\DanceStyle;
use App\Models\Day;
use App\Models\EventSetting;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\LessonGroup;
use App\Models\Location;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TsmAgendaSeeder extends Seeder
{
    public function run(): void
    {
        EventSetting::query()->updateOrCreate([], [
            'app_active' => true,
            'event_name' => 'TripleStepMadness',
            'timezone' => 'Europe/Amsterdam',
        ]);

        $groupBoogie = LessonGroup::query()->create([
            'name' => 'Groep Boogie A',
            'code' => 'BW-A',
            'sort_order' => 1,
        ]);
        $groupLindy = LessonGroup::query()->create([
            'name' => 'Groep Lindy B',
            'code' => 'LH-B',
            'sort_order' => 2,
        ]);

        $jamieKim = Instructor::query()->create([
            'name' => 'Jamie & Kim',
            'profile_one_name' => 'Jamie',
            'profile_two_name' => 'Kim',
            'sort_order' => 1,
        ]);
        $noahEva = Instructor::query()->create([
            'name' => 'Noah & Eva',
            'profile_one_name' => 'Noah',
            'profile_two_name' => 'Eva',
            'sort_order' => 2,
        ]);
        $tsmTeam = Instructor::query()->create([
            'name' => 'TSM team',
            'profile_one_name' => 'TSM team',
            'sort_order' => 3,
        ]);

        $zaal1 = Location::query()->create(['name' => 'Zaal 1', 'sort_order' => 1]);
        $zaal2 = Location::query()->create(['name' => 'Zaal 2', 'sort_order' => 2]);
        $mainHall = Location::query()->create(['name' => 'Main hall', 'sort_order' => 3]);

        $dayOne = Day::query()->create([
            'date' => now()->toDateString(),
            'label' => 'Dag 1 — Kick-off',
            'sort_order' => 1,
        ]);

        $dayTwo = Day::query()->create([
            'date' => now()->addDay()->toDateString(),
            'label' => 'Dag 2 — Social',
            'sort_order' => 2,
        ]);

        foreach ([$dayOne, $dayTwo] as $dayIndex => $day) {
            $slots = [
                ['09:00', '10:00', 1],
                ['10:15', '11:15', 2],
                ['11:30', '12:30', 3],
                ['14:00', '15:00', 4],
                ['15:15', '16:15', 5],
            ];

            foreach ($slots as [$start, $end, $order]) {
                $slot = TimeSlot::query()->create([
                    'day_id' => $day->id,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'sort_order' => $order,
                ]);

                Lesson::query()->create([
                    'time_slot_id' => $slot->id,
                    'lesson_group_id' => $groupBoogie->id,
                    'title' => $dayIndex === 0 ? 'Boogie basics' : 'Boogie variaties',
                    'instructor_id' => $jamieKim->id,
                    'dance_style' => DanceStyle::BoogieWoogie,
                    'location_id' => $zaal1->id,
                    'sort_order' => 1,
                ]);

                Lesson::query()->create([
                    'time_slot_id' => $slot->id,
                    'lesson_group_id' => $groupLindy->id,
                    'title' => $dayIndex === 0 ? 'Lindy hop swing-out' : 'Lindy combos',
                    'instructor_id' => $noahEva->id,
                    'dance_style' => DanceStyle::LindyHop,
                    'location_id' => $zaal2->id,
                    'sort_order' => 2,
                ]);

                if ($order === 3) {
                    Lesson::query()->create([
                        'time_slot_id' => $slot->id,
                        'lesson_group_id' => null,
                        'title' => 'Gemeenschappelijke warming-up',
                        'instructor_id' => $tsmTeam->id,
                        'dance_style' => DanceStyle::Both,
                        'location_id' => $mainHall->id,
                        'sort_order' => 0,
                    ]);
                }
            }
        }
    }
}
