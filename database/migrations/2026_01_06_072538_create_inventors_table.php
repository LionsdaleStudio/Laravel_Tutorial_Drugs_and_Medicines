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
        Schema::create('inventors', function (Blueprint $table) {
            $table->id();
            //name, birthdate, sex, age, e-mail
            $table->string("name");
            $table->date("birthdate");
            $table->boolean("sex"); // False - Férfi és True - Nő
            $table->integer("age")->nullable(); //Age of Death
            $table->string("email");
            $table->string("profile_pic")->default("placeholder.png"); 
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventors');
    }
};
