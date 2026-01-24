<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flex_newsletter_one_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            
            $table->string('bg_pattern')->default('flex-ui-assets/elements/pattern-white.svg');
            $table->string('heading');
            $table->text('description')->nullable();
            $table->string('placeholder')->default('Enter your email');
            $table->string('button_text')->default('Subscribe');
            $table->string('button_url')->default('#');
            $table->string('privacy_text')->default('We care about your data in our');
            $table->string('privacy_link_text')->default('privacy policy');
            $table->string('privacy_link_url')->default('#');
            
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flex_newsletter_one_blocks');
    }
};
