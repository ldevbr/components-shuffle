<?php

namespace App\Filament\Blocks\Flex\Headers;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Tabs;

/**
 * HeadersOneBlock
 * 
 * Bloco Filament para Headers One do tema Flex
 * Header completo com navbar, hero section e imagem
 */
class HeadersOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_headers_one')
            ->label('Flex - Headers One (Full Hero)')
            ->icon('heroicon-o-window')
            ->schema([
                Tabs::make('Configurações')
                    ->tabs([
                        Tabs\Tab::make('Navbar')
                            ->schema([
                                Forms\Components\TextInput::make('logoSrc')
                                    ->label('URL do Logo')
                                    ->placeholder('https://exemplo.com/logo.svg')
                                    ->default('flex-ui-assets/logos/flex-ui-green.svg')
                                    ->required(),

                                Forms\Components\TextInput::make('logoAlt')
                                    ->label('Texto Alternativo do Logo')
                                    ->default('Logo'),

                                Forms\Components\Repeater::make('navItems')
                                    ->label('Itens de Navegação')
                                    ->schema([
                                        Forms\Components\TextInput::make('label')
                                            ->label('Rótulo')
                                            ->required(),
                                        Forms\Components\TextInput::make('url')
                                            ->label('URL')
                                            ->default('#')
                                            ->required(),
                                    ])
                                    ->defaultItems(4)
                                    ->collapsible()
                                    ->default([
                                        ['label' => 'Product', 'url' => '#'],
                                        ['label' => 'Features', 'url' => '#'],
                                        ['label' => 'Resources', 'url' => '#'],
                                        ['label' => 'Pricing', 'url' => '#'],
                                    ]),

                                Forms\Components\TextInput::make('loginText')
                                    ->label('Texto do Login')
                                    ->default('Log In'),

                                Forms\Components\TextInput::make('loginUrl')
                                    ->label('URL do Login')
                                    ->default('#'),

                                Forms\Components\TextInput::make('signupText')
                                    ->label('Texto do Sign Up')
                                    ->default('Sign Up'),

                                Forms\Components\TextInput::make('signupUrl')
                                    ->label('URL do Sign Up')
                                    ->default('#'),
                            ]),

                        Tabs\Tab::make('Hero Content')
                            ->schema([
                                Forms\Components\TextInput::make('badge')
                                    ->label('Badge')
                                    ->placeholder('Header')
                                    ->default('Header'),

                                Forms\Components\Textarea::make('heading')
                                    ->label('Título Principal')
                                    ->placeholder('A small business is only as good as its tools.')
                                    ->default('A small business is only as good as its tools.')
                                    ->required()
                                    ->rows(3),

                                Forms\Components\Textarea::make('description')
                                    ->label('Descrição')
                                    ->placeholder('We're different. Flex is the only saas business platform...')
                                    ->default('We're different. Flex is the only saas business platform that lets you run your business on one platform, seamlessly across all digital channels.')
                                    ->required()
                                    ->rows(4),

                                Forms\Components\TextInput::make('ctaPrimaryText')
                                    ->label('Texto do Botão Primário')
                                    ->default('Request a Demo'),

                                Forms\Components\TextInput::make('ctaPrimaryUrl')
                                    ->label('URL do Botão Primário')
                                    ->default('#'),

                                Forms\Components\TextInput::make('ctaSecondaryText')
                                    ->label('Texto do Botão Secundário')
                                    ->default('Sign Up'),

                                Forms\Components\TextInput::make('ctaSecondaryUrl')
                                    ->label('URL do Botão Secundário')
                                    ->default('#'),
                            ]),

                        Tabs\Tab::make('Hero Image')
                            ->schema([
                                Forms\Components\TextInput::make('heroImageSrc')
                                    ->label('URL da Imagem Hero')
                                    ->placeholder('https://exemplo.com/hero.jpg')
                                    ->default('flex-ui-assets/images/headers/header.jpg')
                                    ->required(),

                                Forms\Components\TextInput::make('heroImageAlt')
                                    ->label('Texto Alternativo da Imagem')
                                    ->default('Hero image'),

                                Forms\Components\TextInput::make('decorativeTopSrc')
                                    ->label('URL do Elemento Decorativo Superior')
                                    ->default('flex-ui-assets/elements/circle3-yellow.svg'),

                                Forms\Components\TextInput::make('decorativeBottomSrc')
                                    ->label('URL do Elemento Decorativo Inferior')
                                    ->default('flex-ui-assets/elements/dots3-blue.svg'),
                            ]),
                    ]),
            ]);
    }

    /**
     * Retorna dados padrão para o bloco
     */
    public static function getDefaultData(): array
    {
        return [
            'logoSrc' => 'flex-ui-assets/logos/flex-ui-green.svg',
            'logoAlt' => 'Logo',
            'navItems' => [
                ['label' => 'Product', 'url' => '#'],
                ['label' => 'Features', 'url' => '#'],
                ['label' => 'Resources', 'url' => '#'],
                ['label' => 'Pricing', 'url' => '#'],
            ],
            'loginText' => 'Log In',
            'loginUrl' => '#',
            'signupText' => 'Sign Up',
            'signupUrl' => '#',
            'badge' => 'Header',
            'heading' => 'A small business is only as good as its tools.',
            'description' => 'We're different. Flex is the only saas business platform that lets you run your business on one platform, seamlessly across all digital channels.',
            'ctaPrimaryText' => 'Request a Demo',
            'ctaPrimaryUrl' => '#',
            'ctaSecondaryText' => 'Sign Up',
            'ctaSecondaryUrl' => '#',
            'heroImageSrc' => 'flex-ui-assets/images/headers/header.jpg',
            'heroImageAlt' => 'Hero image',
            'decorativeTopSrc' => 'flex-ui-assets/elements/circle3-yellow.svg',
            'decorativeBottomSrc' => 'flex-ui-assets/elements/dots3-blue.svg',
        ];
    }
}
