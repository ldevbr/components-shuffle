<?php

namespace App\Filament\Blocks\Flex\Navigation;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class NavigationOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_navigation_one')
            ->label('Flex - Navigation One (Breadcrumb)')
            ->icon('heroicon-o-chevron-right')
            ->schema([
                Forms\Components\TextInput::make('separator')
                    ->label('Separador')
                    ->default('/')
                    ->maxLength(5),

                Forms\Components\Repeater::make('items')
                    ->label('Itens de Navegação')
                    ->schema([
                        Forms\Components\TextInput::make('label')
                            ->label('Rótulo')
                            ->required(),

                        Forms\Components\TextInput::make('url')
                            ->label('URL')
                            ->helperText('Deixe vazio para o item atual (sem link)'),
                    ])
                    ->defaultItems(3)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(10)
                    ->default([
                        ['label' => 'Home', 'url' => '/'],
                        ['label' => 'Products', 'url' => '/products'],
                        ['label' => 'Current Page', 'url' => null],
                    ]),
            ]);
    }
}
