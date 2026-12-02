<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->foreignId('instructor_id')->nullable()->after('title')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->nullable()->after('instructor_id')->constrained()->nullOnDelete();
        });

        $instructorOrder = 0;
        foreach (DB::table('lessons')->whereNotNull('instructor')->distinct()->orderBy('instructor')->pluck('instructor') as $name) {
            if ($name === '' || $name === null) {
                continue;
            }
            $id = DB::table('instructors')->insertGetId([
                'name' => $name,
                'sort_order' => ++$instructorOrder,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('lessons')->where('instructor', $name)->update(['instructor_id' => $id]);
        }

        $locationOrder = 0;
        foreach (DB::table('lessons')->whereNotNull('location')->where('location', '!=', '')->distinct()->orderBy('location')->pluck('location') as $name) {
            $id = DB::table('locations')->insertGetId([
                'name' => $name,
                'sort_order' => ++$locationOrder,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('lessons')->where('location', $name)->update(['location_id' => $id]);
        }

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn(['instructor', 'location']);
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('instructor')->default('');
            $table->string('location')->nullable();
        });

        foreach (DB::table('lessons')->orderBy('id')->get() as $lesson) {
            $instructorName = DB::table('instructors')->where('id', $lesson->instructor_id)->value('name');
            $locationName = DB::table('locations')->where('id', $lesson->location_id)->value('name');
            DB::table('lessons')->where('id', $lesson->id)->update([
                'instructor' => $instructorName ?? '',
                'location' => $locationName,
            ]);
        }

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropConstrainedForeignId('instructor_id');
            $table->dropConstrainedForeignId('location_id');
        });

        Schema::dropIfExists('locations');
        Schema::dropIfExists('instructors');
    }
};