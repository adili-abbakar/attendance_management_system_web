
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_sync_states', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Device and institution
            $table->foreignId('device_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('institution_id')
                ->constrained()
                ->restrictOnDelete();

            // Synchronization scope
            $table->string('scope_key', 100);

            $table->foreignId('academic_session_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            // Synchronization checkpoints
            $table->dateTime('last_downloaded_at')->nullable();
            $table->dateTime('last_uploaded_at')->nullable();
            $table->dateTime('last_full_sync_at')->nullable();

            $table->timestamps();

            // One checkpoint per device, institution and scope.
            $table->unique(
                ['device_id', 'institution_id', 'scope_key'],
                'device_sync_scope_unique'
            );
        });
    }

    public function down(): void
    {
        throw new \LogicException(
            'The device_sync_states table is protected from rollback. '
                . 'Use a forward migration for changes.'
        );
    }
};
