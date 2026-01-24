<?php

namespace App\Filament\Blocks\Flex\Cards;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class CardsOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_cards_one')
            ->label('Flex - Cards One (Grid)')
            ->icon('heroicon-o-squares-plus')
            ->schema([
                Forms\Components\Repeater::make('cards')
                    ->label('Cards')
                    ->schema([
                        Forms\Components\Textarea::make('icon')->label('SVG Icon')->required()->rows(2),
                        Forms\Components\TextInput::make('title')->label('Título')->required(),
                        Forms\Components\Textarea::make('description')->label('Descrição')->required()->rows(2),
                        Forms\Components\TextInput::make('url')->label('URL'),
                    ])
                    ->defaultItems(3)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(9),
            ]);
    }
}
