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
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Име на инструмента
            $table->string('link'); // Линк към инструмента
            $table->string('documentation_link')->nullable(); // Официална документация (може да е празно)
            $table->text('description'); // Описание
            $table->text('how_to_use'); // Как се използва
            $table->text('real_examples')->nullable(); // Реални примери (НОВО)
            $table->string('role')->nullable(); // Препоръчителна роля
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};