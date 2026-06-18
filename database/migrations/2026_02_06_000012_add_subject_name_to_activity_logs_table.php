<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        if (! Schema::hasColumn('activity_logs', 'subject_name')) {
            Schema::table('activity_logs', function (Blueprint $table): void {
                $table->string('subject_name')->nullable()->after('subject_id');
            });
        }

        if (! Schema::hasColumn('activity_logs', 'payload')) {
            Schema::table('activity_logs', function (Blueprint $table): void {
                $table->json('payload')->nullable()->after('subject_name');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        if (Schema::hasColumn('activity_logs', 'subject_name')) {
            Schema::table('activity_logs', function (Blueprint $table): void {
                $table->dropColumn('subject_name');
            });
        }

        if (Schema::hasColumn('activity_logs', 'payload')) {
            Schema::table('activity_logs', function (Blueprint $table): void {
                $table->dropColumn('payload');
            });
        }
    }
};
