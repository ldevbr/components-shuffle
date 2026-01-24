<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Importar todos os Blocks
use App\Filament\Blocks\Flex\Navbar\NavbarOneBlock;
use App\Filament\Blocks\Flex\Headers\HeadersOneBlock;
use App\Filament\Blocks\Flex\Footer\FooterOneBlock;
use App\Filament\Blocks\Flex\CallToAction\CallToActionOneBlock;
use App\Filament\Blocks\Flex\Features\FeaturesOneBlock;
use App\Filament\Blocks\Flex\Pricing\PricingOneBlock;
use App\Filament\Blocks\Flex\Testimonials\TestimonialsOneBlock;
use App\Filament\Blocks\Flex\Newsletter\NewsletterOneBlock;
use App\Filament\Blocks\Flex\Faq\FaqOneBlock;
use App\Filament\Blocks\Flex\Stats\StatsOneBlock;
use App\Filament\Blocks\Flex\Blog\BlogOneBlock;
use App\Filament\Blocks\Flex\Contact\ContactOneBlock;
use App\Filament\Blocks\Flex\Team\TeamOneBlock;
use App\Filament\Blocks\Flex\Cards\CardsOneBlock;
use App\Filament\Blocks\Flex\Navigation\NavigationOneBlock;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Páginas';

    protected static ?string $modelLabel = 'Página';

    protected static ?string $pluralModelLabel = 'Páginas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([
                        // Tab: Informações Básicas
                        Forms\Components\Tabs\Tab::make('Informações')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Título')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Illuminate\Support\Str::slug($state))),

                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('URL amigável da página'),

                                Forms\Components\Textarea::make('description')
                                    ->label('Descrição')
                                    ->rows(3)
                                    ->maxLength(500),

                                Forms\Components\Toggle::make('is_published')
                                    ->label('Publicada')
                                    ->default(false)
                                    ->live(),

                                Forms\Components\DateTimePicker::make('published_at')
                                    ->label('Data de Publicação')
                                    ->default(now())
                                    ->visible(fn (Forms\Get $get) => $get('is_published')),
                            ]),

                        // Tab: Blocos (Page Builder)
                        Forms\Components\Tabs\Tab::make('Blocos')
                            ->schema([
                                Forms\Components\Builder::make('blocks')
                                    ->label('Componentes da Página')
                                    ->blocks([
                                        // Navegação
                                        NavigationOneBlock::make(),
                                        NavbarOneBlock::make(),
                                        
                                        // Headers
                                        HeadersOneBlock::make(),
                                        
                                        // Conteúdo
                                        FeaturesOneBlock::make(),
                                        PricingOneBlock::make(),
                                        TestimonialsOneBlock::make(),
                                        BlogOneBlock::make(),
                                        StatsOneBlock::make(),
                                        CardsOneBlock::make(),
                                        
                                        // Formulários
                                        ContactOneBlock::make(),
                                        NewsletterOneBlock::make(),
                                        
                                        // Outros
                                        FaqOneBlock::make(),
                                        TeamOneBlock::make(),
                                        CallToActionOneBlock::make(),
                                        
                                        // Footer
                                        FooterOneBlock::make(),
                                    ])
                                    ->collapsible()
                                    ->cloneable()
                                    ->reorderable()
                                    ->blockNumbers(false)
                                    ->addActionLabel('Adicionar Bloco')
                                    ->helperText('Arraste os blocos para reordenar. Clique para editar.'),
                            ]),

                        // Tab: SEO
                        Forms\Components\Tabs\Tab::make('SEO')
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')
                                    ->label('Meta Title')
                                    ->maxLength(60)
                                    ->helperText('Deixe vazio para usar o título da página'),

                                Forms\Components\Textarea::make('meta_description')
                                    ->label('Meta Description')
                                    ->rows(3)
                                    ->maxLength(160),

                                Forms\Components\TextInput::make('meta_image')
                                    ->label('Meta Image (URL)')
                                    ->url()
                                    ->helperText('URL da imagem para compartilhamento em redes sociais'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Slug copiado!')
                    ->copyMessageDuration(1500),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publicada')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Data de Publicação')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Atualizada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Publicada')
                    ->placeholder('Todas')
                    ->trueLabel('Sim')
                    ->falseLabel('Não'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
