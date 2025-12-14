<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserConferencesTable extends Migration
{
    public function up()
    {
        Schema::create('user_conferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('conference_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'conference_id']); // User can't register twice for same conference
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_conferences');
    }
}
