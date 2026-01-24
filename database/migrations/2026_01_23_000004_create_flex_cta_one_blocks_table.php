<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flex_cta_one_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            
            $table->string('bg_pattern')->default('flex-ui-assets/elements/pattern-white.svg');
            $table->text('heading');
            $table->text('description');
            $table->string('cta_text')->default('Get Started');
            $table->string('cta_url')->default('#');
            
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flex_cta_one_blocks');
    }
};
