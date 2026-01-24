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
        Schema::create('flex_headers_one_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            
            // Navbar
            $table->string('logo_src')->default('flex-ui-assets/logos/flex-ui-green.svg');
            $table->string('logo_alt')->default('Logo');
            $table->json('nav_items')->nullable();
            $table->string('login_text')->default('Log In');
            $table->string('login_url')->default('#');
            $table->string('signup_text')->default('Sign Up');
            $table->string('signup_url')->default('#');
            
            // Hero Content
            $table->string('badge')->default('Header');
            $table->text('heading')->default('A small business is only as good as its tools.');
            $table->text('description')->nullable();
            $table->string('cta_primary_text')->default('Request a Demo');
            $table->string('cta_primary_url')->default('#');
            $table->string('cta_secondary_text')->default('Sign Up');
            $table->string('cta_secondary_url')->default('#');
            
            // Hero Image
            $table->string('hero_image_src')->default('flex-ui-assets/images/headers/header.jpg');
            $table->string('hero_image_alt')->default('Hero image');
            $table->string('decorative_top_src')->default('flex-ui-assets/elements/circle3-yellow.svg');
            $table->string('decorative_bottom_src')->default('flex-ui-assets/elements/dots3-blue.svg');
            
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
        Schema::dropIfExists('flex_headers_one_blocks');
    }
};
