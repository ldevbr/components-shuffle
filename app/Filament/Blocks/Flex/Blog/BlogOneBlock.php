<?php

namespace App\Filament\Blocks\Flex\Blog;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class BlogOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_blog_one')
            ->label('Flex - Blog One (Grid)')
            ->icon('heroicon-o-newspaper')
            ->schema([
                Forms\Components\TextInput::make('badge')->label('Badge')->default('Blog'),
                Forms\Components\TextInput::make('heading')->label('Título')->default('Latest from our blog')->required(),
                Forms\Components\Textarea::make('description')->label('Descrição')->default('Read the latest stories from our team.')->rows(2),
                
                Forms\Components\Repeater::make('posts')
                    ->label('Posts')
                    ->schema([
                        Forms\Components\TextInput::make('image')->label('URL da Imagem')->required(),
                        Forms\Components\TextInput::make('category')->label('Categoria')->required(),
                        Forms\Components\TextInput::make('title')->label('Título')->required(),
                        Forms\Components\Textarea::make('excerpt')->label('Resumo')->required()->rows(2),
                        Forms\Components\TextInput::make('author')->label('Autor')->required(),
                        Forms\Components\TextInput::make('date')->label('Data')->required(),
                        Forms\Components\TextInput::make('url')->label('URL')->default('#'),
                    ])
                    ->defaultItems(3)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(9),
            ]);
    }
}
