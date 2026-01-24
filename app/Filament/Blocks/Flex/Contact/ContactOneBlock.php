<?php

namespace App\Filament\Blocks\Flex\Contact;

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class ContactOneBlock
{
    public static function make(): Block
    {
        return Block::make('flex_contact_one')
            ->label('Flex - Contact One (Form)')
            ->icon('heroicon-o-envelope')
            ->schema([
                Forms\Components\TextInput::make('heading')->label('Título')->default('Get in touch')->required(),
                Forms\Components\Textarea::make('description')->label('Descrição')->rows(2),
                Forms\Components\TextInput::make('namePlaceholder')->label('Placeholder Nome')->default('Your name'),
                Forms\Components\TextInput::make('emailPlaceholder')->label('Placeholder Email')->default('Your email'),
                Forms\Components\TextInput::make('messagePlaceholder')->label('Placeholder Mensagem')->default('Your message'),
                Forms\Components\TextInput::make('buttonText')->label('Texto do Botão')->default('Send Message'),
                Forms\Components\TextInput::make('buttonUrl')->label('URL do Botão')->default('#'),
            ]);
    }
}
