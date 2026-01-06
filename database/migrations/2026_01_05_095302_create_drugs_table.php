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
        Schema::create('drugs', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->integer("quantity");
            $table->double("price");
            $table->boolean("synthetic");
            $table->date("discovered");
            $table->timestamps(); //Created_at és Updated_at
            $table->softDeletes(); //deleted_at (A modellnél be kell állítani h használja)
            //inventor_id kötődik az inventors.id
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drugs');
    }
};
