<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();

            $table->string('client_name');
            $table->string('country')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('dfid_number')->nullable()->unique();
            $table->string('serial')->nullable();

            $table->string('business_name')->nullable();
            $table->string('business_website')->nullable();

            $table->string('payment')->nullable(); // paid / unpaid
            $table->string('category')->nullable();

            $table->text('note')->nullable();
            $table->date('joining_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
