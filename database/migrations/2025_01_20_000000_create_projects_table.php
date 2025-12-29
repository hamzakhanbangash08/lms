<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('client_id');
            $table->string('code')->nullable();
            $table->string('slug')->unique();
            $table->string('status')->nullable();
            $table->enum('type', ['private', 'public'])->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(1);
            $table->unsignedBigInteger('dropdown_id')->nullable();
            $table->boolean('continue_service_contract')->default(0);
            $table->unsignedBigInteger('contract_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('client_id')->references('id')->on('users');
            $table->foreign('dropdown_id')->references('id')->on('dropdown_group_list');
            $table->foreign('contract_id')->references('id')->on('dropdown_group_list');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};