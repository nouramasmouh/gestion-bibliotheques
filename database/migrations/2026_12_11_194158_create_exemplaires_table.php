<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exemplaires', function (Blueprint $table) {
            $table->increments('id');
            $table->string('CodeBarre', 50)->unique();
            $table->string('Etat', 50);
            $table->unsignedInteger('bibliotheque_id');

            $table->foreign('bibliotheque_id')
                ->references('id')
                ->on('bibliotheques')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exemplaires');
    }
};