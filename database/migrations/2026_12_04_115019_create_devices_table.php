
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Installation and ownership
            $table->uuid('installation_uuid')->unique();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Device information
            $table->string('device_name');
            $table->string('platform', 30);
            $table->string('app_version', 30)->nullable();

            // Activity and revocation
            $table->dateTime('last_seen_at')->nullable();
            $table->dateTime('revoked_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        throw new \LogicException(
            'The devices table is protected from rollback. '
                . 'Use a forward migration for changes.'
        );
    }
};
