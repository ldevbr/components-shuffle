<?php

namespace App\Filament\Blocks\Flex\Pricing;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class PricingOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_pricing_one')
            ->label('Flex - Pricing One (3 Plans)')
            ->icon('heroicon-o-currency-dollar')
            ->schema([
                Forms\Components\TextInput::make('badge')
                    ->label('Badge')
                    ->default('Pricing'),

                Forms\Components\TextInput::make('heading')
                    ->label('Título')
                    ->default('Flexible pricing plan for your startup')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Descrição')
                    ->default('Pricing that scales with your business immediately.')
                    ->rows(2),

                Forms\Components\Repeater::make('plans')
                    ->label('Planos')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nome do Plano')
                            ->required(),

                        Forms\Components\TextInput::make('price')
                            ->label('Preço')
                            ->required(),

                        Forms\Components\TextInput::make('period')
                            ->label('Período')
                            ->default('/mo'),

                        Forms\Components\TextInput::make('billing')
                            ->label('Forma de Cobrança')
                            ->default('Billed annually'),

                        Forms\Components\Repeater::make('features')
                            ->label('Features')
                            ->simple(
                                Forms\Components\TextInput::make('feature')
                                    ->label('Feature')
                            )
                            ->defaultItems(4),

                        Forms\Components\TextInput::make('ctaText')
                            ->label('Texto do Botão')
                            ->default('Request a Demo'),

                        Forms\Components\TextInput::make('ctaUrl')
                            ->label('URL do Botão')
                            ->default('#'),
                    ])
                    ->defaultItems(3)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(4),
            ]);
    }
}
