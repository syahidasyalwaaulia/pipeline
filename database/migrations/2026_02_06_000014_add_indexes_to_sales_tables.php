<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table): void {
            $table->index('stage');
            $table->index('assigned_to');
            $table->index('created_at');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->index('status');
            $table->index('customer_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table): void {
            $table->dropIndex(['stage']);
            $table->dropIndex(['assigned_to']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropIndex(['status']);
            $table->dropIndex(['customer_id']);
            $table->dropIndex(['created_at']);
        });
    }
};
