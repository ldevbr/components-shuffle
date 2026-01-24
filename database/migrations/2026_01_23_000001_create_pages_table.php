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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            
            // Informações básicas da página
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            
            // Blocos do Filament Builder (JSON polimórfico)
            // Armazena TODOS os componentes da página
            $table->json('blocks')->nullable();
            
            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_image')->nullable();
            
            // Controle de publicação
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            
            // Metadata
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para performance
            $table->index('slug');
            $table->index('is_published');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
