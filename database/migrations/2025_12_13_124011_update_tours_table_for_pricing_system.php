<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            // Ensure type column exists
            if (!Schema::hasColumn('tours', 'type')) {
                $table->enum('type', ['daytrip', 'activity', 'excursion', 'circuit'])
                      ->default('activity')
                      ->after('slug');
            }
            
            // Ensure is_active exists
            if (!Schema::hasColumn('tours', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status');
            }
            
            // Ensure location exists
            if (!Schema::hasColumn('tours', 'location')) {
                $table->string('location')->nullable()->after('type');
            }
            
            // Indexes for performance
            if (!$this->indexExists('tours', 'tours_type_index')) {
                $table->index('type');
            }
            if (!$this->indexExists('tours', 'tours_is_active_index')) {
                $table->index('is_active');
            }
            if (!$this->indexExists('tours', 'tours_type_is_active_index')) {
                $table->index(['type', 'is_active']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            if (Schema::hasColumn('tours', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('tours', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }

    /**
     * Check if index exists
     */
    private function indexExists($table, $index): bool
    {
        $connection = Schema::getConnection();
        $databaseName = $connection->getDatabaseName();
        $indexes = $connection->select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$index]);
        return count($indexes) > 0;
    }
};
