<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->bigIncrements('id'); // autoincremental
            $table->bigInteger('post_id')->unsigned();
            $table->bigInteger('user_id')->unsigned()->nullable(); // nullable para comentarios anónimos
            $table->string('name')->nullable(); // para usuarios no registrados
            $table->string('email')->nullable();
            $table->text('content');
            $table->bigInteger('likes_count')->default(0);
            $table->timestamps(); // agrega created_at y updated_at

            // Opcional: claves foráneas
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
