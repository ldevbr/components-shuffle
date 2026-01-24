<?php

namespace App\Filament\Blocks\Flex\Navbar;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

/**
 * NavbarOneBlock
 * 
 * Bloco Filament para Navbar One do tema Flex
 * Breadcrumb navbar com ícone, navegação e botão de ações
 */
class NavbarOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_navbar_one')
            ->label('Flex - Navbar One (Breadcrumb)')
            ->icon('heroicon-o-bars-3')
            ->schema([
                Forms\Components\Section::make('Configurações Gerais')
                    ->schema([
                        Forms\Components\ColorPicker::make('bgColor')
                            ->label('Cor de Fundo')
                            ->default('bg-coolGray-50')
                            ->helperText('Use classes Tailwind como bg-coolGray-50, bg-white, etc'),

                        Forms\Components\TextInput::make('iconSrc')
                            ->label('URL do Ícone')
                            ->placeholder('https://exemplo.com/icon.svg')
                            ->default('flex-ui-assets/images/dashboard/pages/flex-ui-green-circle.svg'),

                        Forms\Components\TextInput::make('iconAlt')
                            ->label('Texto Alternativo do Ícone')
                            ->placeholder('Descrição do ícone'),

                        Forms\Components\TextInput::make('pageHeading')
                            ->label('Título da Página')
                            ->placeholder('Page heading name')
                            ->default('Page heading name')
                            ->required(),

                        Forms\Components\Toggle::make('showActionButton')
                            ->label('Mostrar Botão de Ações')
                            ->default(true),
                    ]),

                Forms\Components\Section::make('Breadcrumbs')
                    ->schema([
                        Forms\Components\Repeater::make('breadcrumbs')
                            ->label('Itens de Navegação')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Rótulo')
                                    ->placeholder('Home')
                                    ->required(),

                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->placeholder('#')
                                    ->default('#')
                                    ->required(),

                                Forms\Components\Toggle::make('icon')
                                    ->label('Mostrar Ícone de Casa')
                                    ->default(false)
                                    ->helperText('Apenas o primeiro item geralmente tem ícone'),
                            ])
                            ->defaultItems(3)
                            ->collapsible()
                            ->collapsed(false)
                            ->default([
                                ['label' => 'Home', 'url' => '#', 'icon' => true],
                                ['label' => 'Products', 'url' => '#', 'icon' => false],
                                ['label' => 'Lorem Ipsum', 'url' => '#', 'icon' => false],
                            ])
                            ->minItems(1)
                            ->maxItems(10),
                    ]),
            ]);
    }

    /**
     * Retorna dados padrão para o bloco
     */
    public static function getDefaultData(): array
    {
        return [
            'bgColor' => 'bg-coolGray-50',
            'iconSrc' => 'flex-ui-assets/images/dashboard/pages/flex-ui-green-circle.svg',
            'iconAlt' => '',
            'pageHeading' => 'Page heading name',
            'showActionButton' => true,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '#', 'icon' => true],
                ['label' => 'Products', 'url' => '#', 'icon' => false],
                ['label' => 'Lorem Ipsum', 'url' => '#', 'icon' => false],
            ],
        ];
    }
}
