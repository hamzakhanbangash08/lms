<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dropdown_group_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dropdown_group_id')->constrained('dropdown_groups')->onDelete('cascade');
            $table->string('name');
            $table->string('value')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dropdown_group_list');
    }
};