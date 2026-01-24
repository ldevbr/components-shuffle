<?php

namespace App\Filament\Blocks\Flex\Team;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class TeamOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_team_one')
            ->label('Flex - Team One (Grid)')
            ->icon('heroicon-o-user-group')
            ->schema([
                Forms\Components\TextInput::make('badge')->label('Badge')->default('Team'),
                Forms\Components\TextInput::make('heading')->label('Título')->default('Meet our team')->required(),
                Forms\Components\Textarea::make('description')->label('Descrição')->rows(2),
                Forms\Components\Repeater::make('members')
                    ->label('Membros')
                    ->schema([
                        Forms\Components\TextInput::make('photo')->label('URL da Foto')->required(),
                        Forms\Components\TextInput::make('name')->label('Nome')->required(),
                        Forms\Components\TextInput::make('role')->label('Cargo')->required(),
                        Forms\Components\TextInput::make('twitter')->label('Twitter URL'),
                        Forms\Components\TextInput::make('linkedin')->label('LinkedIn URL'),
                    ])
                    ->defaultItems(4)
                    ->collapsible()
                    ->minItems(1)
                    ->maxItems(12),
            ]);
    }
}
