<?php

namespace App\Filament\Blocks\Flex\CallToAction;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class CallToActionOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_cta_one')
            ->label('Flex - CTA One (Simple)')
            ->icon('heroicon-o-megaphone')
            ->schema([
                Forms\Components\TextInput::make('bgPattern')
                    ->label('URL do Padrão de Fundo')
                    ->default('flex-ui-assets/elements/pattern-white.svg'),

                Forms\Components\Textarea::make('heading')
                    ->label('Título')
                    ->default('The fastest way from idea to live site. Period.')
                    ->required()
                    ->rows(2),

                Forms\Components\Textarea::make('description')
                    ->label('Descrição')
                    ->default('Flex is a Small SaaS Business. Flex isn't a traditional company. We believe a diverse team, approaches to work and transparency are key to our success.')
                    ->required()
                    ->rows(3),

                Forms\Components\TextInput::make('ctaText')
                    ->label('Texto do Botão')
                    ->default('Get Started')
                    ->required(),

                Forms\Components\TextInput::make('ctaUrl')
                    ->label('URL do Botão')
                    ->default('#')
                    ->required(),
            ]);
    }
}
