<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table): void {
            $table->binary('companies_id', 16)->primary();
            $table->string('company_name', 255);
            $table->string('physical', 225);
            $table->string('phone', 20);
            $table->string('logo_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['companies_id', 'company_name'], 'unique_company');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};