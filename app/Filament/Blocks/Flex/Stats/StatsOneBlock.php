<?php

namespace App\Filament\Blocks\Flex\Stats;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class StatsOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_stats_one')
            ->label('Flex - Stats One (Grid)')
            ->icon('heroicon-o-chart-bar')
            ->schema([
                Forms\Components\Repeater::make('stats')
                    ->label('Estatísticas')
                    ->schema([
                        Forms\Components\TextInput::make('label')
                            ->label('Rótulo')
                            ->required(),

                        Forms\Components\TextInput::make('value')
                            ->label('Valor')
                            ->required(),

                        Forms\Components\TextInput::make('badge')
                            ->label('Badge')
                            ->required(),

                        Forms\Components\Select::make('badgeColor')
                            ->label('Cor do Badge')
                            ->options([
                                'green' => 'Verde',
                                'blue' => 'Azul',
                                'red' => 'Vermelho',
                                'yellow' => 'Amarelo',
                            ])
                            ->default('green'),
                    ])
                    ->defaultItems(4)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(8),
            ]);
    }
}
