<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sent_workers', function (Blueprint $table) {
            $table->id();
            $table->string('worker_name');
            $table->string('field_name');
            $table->decimal('monthly_gift', 12, 2)->default(0);
            $table->date('last_letter')->nullable();
            $table->boolean('newsletter')->default(false);
            $table->string('sending_church');
            $table->text('prayer_need')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sent_workers');
    }
};
