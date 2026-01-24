<?php

namespace App\Filament\Blocks\Flex\Footer;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

/**
 * FooterOneBlock
 * 
 * Bloco Filament para Footer One do tema Flex
 * Footer simples com logo, links e copyright
 */
class FooterOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_footer_one')
            ->label('Flex - Footer One (Simple)')
            ->icon('heroicon-o-rectangle-stack')
            ->schema([
                Forms\Components\Section::make('Logo')
                    ->schema([
                        Forms\Components\Toggle::make('logoSvg')
                            ->label('Usar Logo SVG Padrão')
                            ->default(true)
                            ->helperText('Se desativado, use uma imagem customizada'),

                        Forms\Components\TextInput::make('logoSrc')
                            ->label('URL da Imagem do Logo')
                            ->placeholder('https://exemplo.com/logo.svg')
                            ->visible(fn (Forms\Get $get) => !$get('logoSvg')),

                        Forms\Components\TextInput::make('logoAlt')
                            ->label('Texto Alternativo do Logo')
                            ->default('Flex Logo')
                            ->visible(fn (Forms\Get $get) => !$get('logoSvg')),

                        Forms\Components\TextInput::make('bgPattern')
                            ->label('URL do Padrão de Fundo')
                            ->placeholder('https://exemplo.com/pattern.svg')
                            ->default('flex-ui-assets/elements/pattern-white.svg'),
                    ]),

                Forms\Components\Section::make('Links do Footer')
                    ->schema([
                        Forms\Components\Repeater::make('footerLinks')
                            ->label('Links')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Rótulo')
                                    ->required(),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->default('#')
                                    ->required(),
                            ])
                            ->defaultItems(7)
                            ->collapsible()
                            ->collapsed(false)
                            ->default([
                                ['label' => 'Product', 'url' => '#'],
                                ['label' => 'Features', 'url' => '#'],
                                ['label' => 'Pricing', 'url' => '#'],
                                ['label' => 'Resources', 'url' => '#'],
                                ['label' => 'Careers', 'url' => '#'],
                                ['label' => 'Help', 'url' => '#'],
                                ['label' => 'Privacy', 'url' => '#'],
                            ])
                            ->minItems(1)
                            ->maxItems(15),
                    ]),

                Forms\Components\Section::make('Copyright')
                    ->schema([
                        Forms\Components\TextInput::make('copyrightText')
                            ->label('Texto de Copyright')
                            ->placeholder('© 2021 Flex. All rights reserved.')
                            ->default('© 2021 Flex. All rights reserved.')
                            ->required(),
                    ]),
            ]);
    }

    /**
     * Retorna dados padrão para o bloco
     */
    public static function getDefaultData(): array
    {
        return [
            'bgPattern' => 'flex-ui-assets/elements/pattern-white.svg',
            'logoSvg' => true,
            'logoSrc' => null,
            'logoAlt' => 'Flex Logo',
            'footerLinks' => [
                ['label' => 'Product', 'url' => '#'],
                ['label' => 'Features', 'url' => '#'],
                ['label' => 'Pricing', 'url' => '#'],
                ['label' => 'Resources', 'url' => '#'],
                ['label' => 'Careers', 'url' => '#'],
                ['label' => 'Help', 'url' => '#'],
                ['label' => 'Privacy', 'url' => '#'],
            ],
            'copyrightText' => '© 2021 Flex. All rights reserved.',
        ];
    }
}
