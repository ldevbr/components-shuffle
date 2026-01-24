<?php

namespace App\Filament\Blocks\Flex\Newsletter;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class NewsletterOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_newsletter_one')
            ->label('Flex - Newsletter One (Centered)')
            ->icon('heroicon-o-envelope')
            ->schema([
                Forms\Components\TextInput::make('bgPattern')
                    ->label('URL do Padrão de Fundo')
                    ->default('flex-ui-assets/elements/pattern-white.svg'),

                Forms\Components\TextInput::make('heading')
                    ->label('Título')
                    ->default('Sign up for our newsletter')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Descrição')
                    ->default('Stay in the loop with everything you need to know.')
                    ->rows(2),

                Forms\Components\TextInput::make('placeholder')
                    ->label('Placeholder do Input')
                    ->default('Enter your email'),

                Forms\Components\TextInput::make('buttonText')
                    ->label('Texto do Botão')
                    ->default('Subscribe'),

                Forms\Components\TextInput::make('buttonUrl')
                    ->label('URL do Botão')
                    ->default('#'),

                Forms\Components\TextInput::make('privacyText')
                    ->label('Texto de Privacidade')
                    ->default('We care about your data in our'),

                Forms\Components\TextInput::make('privacyLinkText')
                    ->label('Texto do Link de Privacidade')
                    ->default('privacy policy'),

                Forms\Components\TextInput::make('privacyLinkUrl')
                    ->label('URL da Política de Privacidade')
                    ->default('#'),
            ]);
    }
}
