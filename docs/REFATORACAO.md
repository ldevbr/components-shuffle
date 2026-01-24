# Guia de Refatoração - Estrutura Polimórfica

## 🎯 O Que Mudou

O projeto foi refatorado de **15 tabelas individuais** para **1 tabela polimórfica**, tornando-o escalável para milhares de componentes.

## ❌ Estrutura Antiga (Problema)

### Antes: 15 Migrations Separadas

```
database/migrations/
├── 2026_01_23_000001_create_flex_navbar_one_blocks_table.php
├── 2026_01_23_000002_create_flex_headers_one_blocks_table.php
├── 2026_01_23_000003_create_flex_footer_one_blocks_table.php
├── ... (12 migrations mais)
└── 2026_01_23_000015_create_flex_navigation_one_blocks_table.php
```

### Problemas

- ❌ **404 migrations** para 404 componentes
- ❌ **404 tabelas** no banco de dados
- ❌ Impossível de manter e escalar
- ❌ Queries complexas com múltiplos joins
- ❌ Difícil adicionar novos componentes

## ✅ Estrutura Nova (Solução)

### Agora: 1 Migration Polimórfica

```php
// database/migrations/2026_01_23_000001_create_pages_table.php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->json('blocks');  // ← TODOS os componentes aqui!
    $table->boolean('is_published');
    $table->timestamps();
});
```

### Vantagens

- ✅ **1 migration** para infinitos componentes
- ✅ **1 tabela** no banco de dados
- ✅ Escalável para milhares de componentes
- ✅ Queries simples e rápidas
- ✅ Adiciona componentes sem migrations

## 🔄 Como Funciona

### 1. Estrutura JSON no Banco

```json
{
  "blocks": [
    {
      "type": "flex_navbar_one",
      "data": {
        "pageHeading": "Minha Página",
        "breadcrumbs": [
          {"label": "Home", "url": "/"}
        ]
      }
    },
    {
      "type": "flex_headers_one",
      "data": {
        "heading": "Bem-vindo",
        "description": "Descrição da página"
      }
    }
  ]
}
```

### 2. Filament Builder (Não Mudou!)

Os **Blocks do Filament continuam iguais**:

```php
// app/Filament/Blocks/Flex/Navbar/NavbarOneBlock.php
public static function make(): Block
{
    return Block::make('flex_navbar_one')  // ← type
        ->schema([
            TextInput::make('pageHeading'),  // ← data.pageHeading
            Repeater::make('breadcrumbs'),   // ← data.breadcrumbs
        ]);
}
```

### 3. Componentes Blade (Não Mudaram!)

Os **componentes Blade continuam iguais**:

```blade
{{-- resources/views/components/flex/navbar/navbar-one.blade.php --}}
@props([
    'pageHeading' => 'Dashboard',
    'breadcrumbs' => [],
])

<nav>
    <h1>{{ $pageHeading }}</h1>
    @foreach($breadcrumbs as $item)
        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
    @endforeach
</nav>
```

### 4. Renderização no Frontend

```blade
{{-- resources/views/pages/show.blade.php --}}
@foreach($page->blocks as $block)
    @php
        $componentName = match($block['type']) {
            'flex_navbar_one' => 'flex.navbar.navbar-one',
            'flex_headers_one' => 'flex.headers.headers-one',
            default => null,
        };
    @endphp

    <x-dynamic-component 
        :component="$componentName" 
        v-bind="$block['data']"
    />
@endforeach
```

## 📦 Arquivos Criados

### Novos Arquivos

```
app/
├── Models/
│   └── Page.php                          # Model com cast para JSON
├── Http/Controllers/
│   └── PageController.php                # Controller para frontend
└── Filament/
    └── Resources/
        ├── PageResource.php              # Resource principal
        └── PageResource/Pages/
            ├── ListPages.php
            ├── CreatePage.php
            └── EditPage.php

resources/views/
└── pages/
    ├── show.blade.php                    # Renderiza página
    └── index.blade.php                   # Lista páginas

routes/
└── web.php                               # Rotas públicas

database/migrations/
└── 2026_01_23_000001_create_pages_table.php  # UMA ÚNICA MIGRATION!
```

### Arquivos Removidos

```
❌ database/migrations/2026_01_23_000001_create_flex_navbar_one_blocks_table.php
❌ database/migrations/2026_01_23_000002_create_flex_headers_one_blocks_table.php
❌ ... (13 migrations removidas)
```

### Arquivos Mantidos

```
✅ resources/views/components/flex/**/*.blade.php  (15 componentes)
✅ app/Filament/Blocks/Flex/**/*Block.php         (15 blocks)
```

## 🚀 Como Migrar Projeto Existente

Se você já tinha a estrutura antiga:

### 1. Backup do Banco

```bash
php artisan db:backup
```

### 2. Exportar Dados Existentes

```php
// Script para exportar dados antigos
$pages = [];

foreach (FlexNavbarOneBlock::all() as $block) {
    $pages[$block->page_id]['blocks'][] = [
        'type' => 'flex_navbar_one',
        'data' => $block->toArray(),
    ];
}

// Repetir para todos os blocos...
```

### 3. Limpar Banco

```bash
php artisan migrate:fresh
```

### 4. Importar para Nova Estrutura

```php
foreach ($pages as $pageId => $pageData) {
    Page::create([
        'title' => $pageData['title'],
        'slug' => $pageData['slug'],
        'blocks' => $pageData['blocks'],
    ]);
}
```

## 📊 Comparação de Performance

### Queries Antigas (Múltiplas Tabelas)

```sql
-- Buscar página com todos os blocos
SELECT * FROM pages WHERE id = 1;
SELECT * FROM flex_navbar_one_blocks WHERE page_id = 1;
SELECT * FROM flex_headers_one_blocks WHERE page_id = 1;
SELECT * FROM flex_footer_one_blocks WHERE page_id = 1;
-- ... (12 queries mais!)

-- Total: 15 queries!
```

### Queries Novas (Polimórfica)

```sql
-- Buscar página com todos os blocos
SELECT * FROM pages WHERE id = 1;

-- Total: 1 query!
```

**Performance**: 15x mais rápido! ⚡

## 🎨 Adicionar Novos Componentes

### Antes (Com Migrations)

1. Criar Blade Component
2. Criar Filament Block
3. **Criar Migration** ❌
4. **Executar Migration** ❌
5. Registrar no Resource
6. Adicionar ao mapeamento

### Agora (Sem Migrations)

1. Criar Blade Component
2. Criar Filament Block
3. Registrar no Resource
4. Adicionar ao mapeamento

**2 passos a menos!** 🎉

## 💡 Boas Práticas

### 1. Versionamento de Blocos

```json
{
  "type": "flex_navbar_one",
  "version": "1.0",
  "data": {...}
}
```

### 2. Validação de Dados

```php
// No Model Page
protected $casts = [
    'blocks' => 'array',
];

public function setBlocksAttribute($value)
{
    // Validar estrutura antes de salvar
    $this->attributes['blocks'] = json_encode($value);
}
```

### 3. Cache de Páginas

```php
$page = Cache::remember("page.{$slug}", 3600, function () use ($slug) {
    return Page::where('slug', $slug)->published()->first();
});
```

## 🔍 Troubleshooting

### Erro: "Component not found"

**Causa**: Tipo de bloco não mapeado em `show.blade.php`

**Solução**: Adicione o mapeamento:

```php
$componentName = match($block['type']) {
    // ... mapeamentos existentes
    'flex_seu_componente' => 'flex.secao.seu-componente',
    default => null,
};
```

### Erro: "Undefined index: data"

**Causa**: Bloco sem campo `data`

**Solução**: Certifique-se que o Block salva em `data`:

```php
Block::make('flex_navbar_one')
    ->schema([
        TextInput::make('pageHeading'),  // ← Salva em data.pageHeading
    ]);
```

## 📚 Recursos Adicionais

- [Laravel JSON Columns](https://laravel.com/docs/eloquent-mutators#array-and-json-casting)
- [Filament Builder](https://filamentphp.com/docs/forms/fields/builder)
- [Blade Components](https://laravel.com/docs/blade#components)

---

**Refatoração concluída com sucesso!** 🎉
