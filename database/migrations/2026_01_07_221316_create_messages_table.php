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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('app_id')->constrained()->cascadeOnDelete();

            $table->enum('type', ['sms', 'email']);
            $table->enum('channel', ['otp', 'transactional', 'marketing'])->default('transactional');

            $table->string('to');
            $table->string('subject')->nullable();
            $table->text('body');

            $table->enum('status', ['pending', 'sent', 'failed', 'retrying'])->default('pending');

            $table->string('provider')->nullable();
            $table->string('provider_reference')->nullable();

            $table->unsignedTinyInteger('retries')->default(0);

            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();

            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
