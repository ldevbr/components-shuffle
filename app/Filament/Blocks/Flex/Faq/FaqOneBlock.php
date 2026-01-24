<?php

namespace App\Filament\Blocks\Flex\Faq;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class FaqOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_faq_one')
            ->label('Flex - FAQ One (Grid)')
            ->icon('heroicon-o-question-mark-circle')
            ->schema([
                Forms\Components\TextInput::make('badge')
                    ->label('Badge')
                    ->default('FAQ'),

                Forms\Components\TextInput::make('heading')
                    ->label('Título')
                    ->default('Frequently Asked Questions')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Descrição')
                    ->default('Flex is the only saas business platform that lets you run your business on one platform, seamlessly across all digital channels.')
                    ->rows(3),

                Forms\Components\Repeater::make('faqs')
                    ->label('Perguntas')
                    ->schema([
                        Forms\Components\TextInput::make('question')
                            ->label('Pergunta')
                            ->required(),

                        Forms\Components\Textarea::make('answer')
                            ->label('Resposta')
                            ->required()
                            ->rows(2),
                    ])
                    ->defaultItems(3)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(12),
            ]);
    }
}
