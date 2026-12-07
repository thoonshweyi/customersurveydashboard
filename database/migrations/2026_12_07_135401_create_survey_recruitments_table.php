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
        Schema::create('survey_recruitments', function (Blueprint $table) {
            $table->id();
            $table->integer('survey_response_id')->unsigned();
            $table->string('status');
            $table->text('message')->nullable();
            $table->text('errors')->nullable();
            $table->boolean("success");
            $table->longText('request');
            $table->longText('response');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_recruitments');
    }
};
