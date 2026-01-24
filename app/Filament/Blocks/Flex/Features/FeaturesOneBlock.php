<?php

namespace App\Filament\Blocks\Flex\Features;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class FeaturesOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_features_one')
            ->label('Flex - Features One (Grid)')
            ->icon('heroicon-o-squares-2x2')
            ->schema([
                Forms\Components\TextInput::make('badge')
                    ->label('Badge')
                    ->default('Features'),

                Forms\Components\Textarea::make('heading')
                    ->label('Título')
                    ->default('Gain more insight into how people use your')
                    ->required()
                    ->rows(2),

                Forms\Components\Textarea::make('description')
                    ->label('Descrição')
                    ->default('With our integrated CRM, project management, collaboration and invoicing capabilities, you can manage every aspect of your business in one secure platform.')
                    ->required()
                    ->rows(3),

                Forms\Components\Repeater::make('features')
                    ->label('Features')
                    ->schema([
                        Forms\Components\Textarea::make('icon')
                            ->label('SVG Icon')
                            ->required()
                            ->rows(3),

                        Forms\Components\TextInput::make('title')
                            ->label('Título')
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('Descrição')
                            ->required()
                            ->rows(2),
                    ])
                    ->defaultItems(3)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(6),
            ]);
    }
}
