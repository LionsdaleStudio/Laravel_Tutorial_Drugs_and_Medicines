<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medicine_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId("medicine_id")->nullable()->constrained()->onDelete("set null");
            //Ha a gyógyszer kikerül az adatbázsból, akkor le lehet kérni, hogy ki maradt gyógyszer nélkül
            $table->foreignId("user_id")->constrained()->onDelete("cascade");
            //Ha törlődik a user, törlődik a kapcsolati rekord is
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicine_user');
    }
};
