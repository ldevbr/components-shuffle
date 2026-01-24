<?php

namespace App\Filament\Blocks\Flex\Testimonials;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class TestimonialsOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_testimonials_one')
            ->label('Flex - Testimonials One (Carousel)')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->schema([
                Forms\Components\TextInput::make('bgPattern')
                    ->label('URL do Padrão de Fundo')
                    ->default('flex-ui-assets/elements/pattern-white.svg'),

                Forms\Components\Repeater::make('testimonials')
                    ->label('Depoimentos')
                    ->schema([
                        Forms\Components\TextInput::make('badge')
                            ->label('Badge')
                            ->default('Quotes'),

                        Forms\Components\Textarea::make('quote')
                            ->label('Citação')
                            ->required()
                            ->rows(3),

                        Forms\Components\TextInput::make('avatar')
                            ->label('URL do Avatar')
                            ->required(),

                        Forms\Components\TextInput::make('name')
                            ->label('Nome')
                            ->required(),

                        Forms\Components\TextInput::make('role')
                            ->label('Cargo/Função')
                            ->required(),
                    ])
                    ->defaultItems(1)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(5),
            ]);
    }
}
