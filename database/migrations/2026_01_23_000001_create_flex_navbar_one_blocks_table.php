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
        Schema::create('flex_navbar_one_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            
            // Configurações Gerais
            $table->string('bg_color')->default('bg-coolGray-50');
            $table->string('icon_src')->default('flex-ui-assets/images/dashboard/pages/flex-ui-green-circle.svg');
            $table->string('icon_alt')->nullable();
            $table->string('page_heading')->default('Page heading name');
            $table->boolean('show_action_button')->default(true);
            
            // Breadcrumbs (JSON)
            $table->json('breadcrumbs')->nullable();
            
            // Metadata
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flex_navbar_one_blocks');
    }
};
