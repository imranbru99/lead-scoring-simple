<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scored_leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead');
            $table->unsignedInteger('score')->default(0);
            $table->string('reason');
            $table->boolean('call_week')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scored_leads');
    }
};
