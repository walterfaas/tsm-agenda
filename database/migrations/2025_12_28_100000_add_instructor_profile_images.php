<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->string('profile_one_name', 80)->nullable()->after('name');
            $table->string('profile_one_path')->nullable()->after('profile_one_name');
            $table->string('profile_two_name', 80)->nullable()->after('profile_one_path');
            $table->string('profile_two_path')->nullable()->after('profile_two_name');
        });

        foreach (DB::table('instructors')->orderBy('id')->get() as $instructor) {
            $name = (string) $instructor->name;
            $profileOne = $name;
            $profileTwo = null;

            if (str_contains($name, ' & ')) {
                [$profileOne, $profileTwo] = array_map('trim', explode(' & ', $name, 2));
            }

            DB::table('instructors')->where('id', $instructor->id)->update([
                'profile_one_name' => $profileOne !== '' ? $profileOne : null,
                'profile_two_name' => $profileTwo !== '' ? $profileTwo : null,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->dropColumn([
                'profile_one_name',
                'profile_one_path',
                'profile_two_name',
                'profile_two_path',
            ]);
        });
    }
};
