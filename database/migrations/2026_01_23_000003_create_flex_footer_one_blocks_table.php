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
        Schema::create('flex_footer_one_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            
            // Logo
            $table->boolean('logo_svg')->default(true);
            $table->string('logo_src')->nullable();
            $table->string('logo_alt')->default('Flex Logo');
            $table->string('bg_pattern')->default('flex-ui-assets/elements/pattern-white.svg');
            
            // Footer Links (JSON)
            $table->json('footer_links')->nullable();
            
            // Copyright
            $table->string('copyright_text')->default('© 2021 Flex. All rights reserved.');
            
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
        Schema::dropIfExists('flex_footer_one_blocks');
    }
};
