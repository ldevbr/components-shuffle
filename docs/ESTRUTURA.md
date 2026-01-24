# 📁 Estrutura do Projeto - Flex Components Laravel

## Visão Geral

Este projeto transforma componentes Tailwind CSS do tema **Flex** em um sistema modular para Laravel + Filament PHP, permitindo que usuários customizem e gerem sites dinamicamente.

---

## 🗂️ Estrutura de Diretórios

```
flex-components-laravel/
├── resources/
│   └── views/
│       └── components/
│           └── flex/                    # Tema Flex
│               ├── navbar/              # Componentes de Navbar
│               │   ├── navbar-one.blade.php
│               │   └── navbar-two.blade.php
│               ├── headers/             # Componentes de Headers
│               │   ├── headers-one.blade.php
│               │   └── headers-two.blade.php
│               ├── footer/              # Componentes de Footer
│               │   ├── footer-one.blade.php
│               │   └── footer-two.blade.php
│               ├── features/            # Componentes de Features
│               ├── pricing/             # Componentes de Pricing
│               ├── testimonials/        # Componentes de Testimonials
│               ├── call-to-action/      # Componentes de CTA
│               ├── blog/                # Componentes de Blog
│               ├── contact/             # Componentes de Contact
│               ├── faq/                 # Componentes de FAQ
│               ├── team/                # Componentes de Team
│               ├── stats/               # Componentes de Stats
│               ├── cards/               # Componentes de Cards
│               └── newsletter/          # Componentes de Newsletter
│
├── app/
│   └── Filament/
│       └── Blocks/
│           └── Flex/                    # Tema Flex
│               ├── Navbar/              # Blocks de Navbar
│               │   ├── NavbarOneBlock.php
│               │   └── NavbarTwoBlock.php
│               ├── Headers/             # Blocks de Headers
│               │   ├── HeadersOneBlock.php
│               │   └── HeadersTwoBlock.php
│               ├── Footer/              # Blocks de Footer
│               │   ├── FooterOneBlock.php
│               │   └── FooterTwoBlock.php
│               ├── Features/            # Blocks de Features
│               ├── Pricing/             # Blocks de Pricing
│               ├── Testimonials/        # Blocks de Testimonials
│               ├── CallToAction/        # Blocks de CTA
│               ├── Blog/                # Blocks de Blog
│               ├── Contact/             # Blocks de Contact
│               ├── Faq/                 # Blocks de FAQ
│               ├── Team/                # Blocks de Team
│               ├── Stats/               # Blocks de Stats
│               ├── Cards/               # Blocks de Cards
│               └── Newsletter/          # Blocks de Newsletter
│
├── database/
│   └── migrations/                      # Migrations para cada componente
│       ├── 2026_01_23_000001_create_flex_navbar_one_blocks_table.php
│       ├── 2026_01_23_000002_create_flex_headers_one_blocks_table.php
│       ├── 2026_01_23_000003_create_flex_footer_one_blocks_table.php
│       └── ...
│
├── docs/                                # Documentação
│   ├── ESTRUTURA.md                     # Este arquivo
│   ├── INSTALACAO.md                    # Guia de instalação
│   └── EXEMPLOS_USO.md                  # Exemplos de uso
│
└── TODO.md                              # Controle de componentes processados
```

---

## 🎨 Padrão de Nomenclatura

### Componentes Blade

**Formato**: `{section}-{number}.blade.php`

**Exemplos**:
- `navbar-one.blade.php`
- `headers-two.blade.php`
- `footer-three.blade.php`

**Localização**: `resources/views/components/flex/{section}/`

**Uso**:
```blade
<x-flex.navbar.navbar-one />
<x-flex.headers.headers-one />
<x-flex.footer.footer-one />
```

### Blocks do Filament

**Formato**: `{Section}{Number}Block.php`

**Exemplos**:
- `NavbarOneBlock.php`
- `HeadersTwoBlock.php`
- `FooterThreeBlock.php`

**Localização**: `app/Filament/Blocks/Flex/{Section}/`

**Namespace**: `App\Filament\Blocks\Flex\{Section}`

### Migrations

**Formato**: `YYYY_MM_DD_HHMMSS_create_flex_{section}_{number}_blocks_table.php`

**Exemplos**:
- `2026_01_23_000001_create_flex_navbar_one_blocks_table.php`
- `2026_01_23_000002_create_flex_headers_one_blocks_table.php`

**Localização**: `database/migrations/`

**Tabela**: `flex_{section}_{number}_blocks`

---

## 🔧 Anatomia de um Componente

Cada componente consiste em **3 arquivos**:

### 1. Componente Blade (`.blade.php`)

**Responsabilidade**: Renderizar o HTML com variáveis dinâmicas

**Estrutura**:
```blade
{{--
  Componente: Flex {Section} {Number}
  Descrição: {Descrição breve}
  Tema: Flex
--}}

@props([
    'variavel1' => 'valor_padrao',
    'variavel2' => 'valor_padrao',
    // ...
])

<section class="...">
  {{-- HTML do componente --}}
  {{ $variavel1 }}
  {{ $variavel2 }}
</section>
```

### 2. Block do Filament (`.php`)

**Responsabilidade**: Definir formulário de customização no Filament

**Estrutura**:
```php
<?php

namespace App\Filament\Blocks\Flex\{Section};

use Filament\Forms;
use Filament\Forms\Components\Builder\Block;

class {Section}{Number}Block
{
    public static function make(): Block
    {
        return Block::make('flex_{section}_{number}')
            ->label('Flex - {Section} {Number}')
            ->icon('heroicon-o-icon')
            ->schema([
                Forms\Components\TextInput::make('variavel1')
                    ->label('Label')
                    ->default('valor_padrao')
                    ->required(),
                // ... mais campos
            ]);
    }

    public static function getDefaultData(): array
    {
        return [
            'variavel1' => 'valor_padrao',
            // ...
        ];
    }
}
```

### 3. Migration (`.php`)

**Responsabilidade**: Criar tabela no banco de dados

**Estrutura**:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flex_{section}_{number}_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->nullable()->constrained()->cascadeOnDelete();
            
            // Campos do componente
            $table->string('variavel1')->default('valor_padrao');
            $table->text('variavel2')->nullable();
            
            // Metadata
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flex_{section}_{number}_blocks');
    }
};
```

---

## 📦 Adicionando Novos Temas

Para adicionar um novo tema (ex: **Asitra**, **Modern**, etc):

### 1. Criar Estrutura de Diretórios

```bash
# Componentes Blade
mkdir -p resources/views/components/{theme_name}/{navbar,headers,footer,...}

# Blocks do Filament
mkdir -p app/Filament/Blocks/{ThemeName}/{Navbar,Headers,Footer,...}
```

### 2. Seguir o Mesmo Padrão

- **Componentes Blade**: `resources/views/components/{theme_name}/{section}/{component}-{number}.blade.php`
- **Blocks**: `app/Filament/Blocks/{ThemeName}/{Section}/{Component}{Number}Block.php`
- **Migrations**: `database/migrations/YYYY_MM_DD_HHMMSS_create_{theme}_{section}_{number}_blocks_table.php`

### 3. Namespace dos Blocks

```php
namespace App\Filament\Blocks\{ThemeName}\{Section};
```

### 4. Uso dos Componentes

```blade
<x-{theme_name}.{section}.{component}-{number} />
```

**Exemplo**:
```blade
<x-asitra.navbar.navbar-one />
<x-modern.headers.headers-two />
```

---

## 🔄 Fluxo de Trabalho

### Para Desenvolvedores

1. **Escolher componente** do tema original
2. **Criar Blade Component** com props dinâmicas
3. **Criar Filament Block** com formulário
4. **Criar Migration** para persistência
5. **Atualizar TODO.md** marcando como concluído
6. **Testar** o componente

### Para Usuários Finais

1. **Acessar Filament Admin**
2. **Criar/Editar Página**
3. **Adicionar Block** do tema desejado
4. **Customizar** campos (textos, cores, imagens)
5. **Salvar** e visualizar
6. **Publicar** o site

---

## 📊 Estatísticas do Projeto

### Tema Flex

- **Total de Seções**: 30
- **Total de Componentes**: 404
- **Componentes Processados**: 4 (MVP)
- **Componentes Pendentes**: 400

### Seções Principais

| Seção | Total | Processados | Pendentes |
|-------|-------|-------------|-----------|
| Navbar | 40 | 1 | 39 |
| Headers | 36 | 1 | 35 |
| Navigation | 38 | 0 | 38 |
| Footer | 10 | 1 | 9 |
| Features | 16 | 0 | 16 |
| Pricing | 8 | 0 | 8 |
| Testimonials | 8 | 0 | 8 |
| Call to Action | 8 | 1 | 7 |
| Blog | 14 | 0 | 14 |
| Contact | 8 | 0 | 8 |
| FAQ | 10 | 0 | 10 |
| Team | 10 | 0 | 10 |
| Stats | 28 | 0 | 28 |
| Cards | 40 | 0 | 40 |
| Newsletter | 8 | 0 | 8 |

---

## 🚀 Próximos Passos

1. ✅ Estrutura base criada
2. ✅ MVP com 4 componentes
3. ⏳ Completar componentes principais (15 componentes)
4. ⏳ Criar sistema de Page Builder
5. ⏳ Implementar preview em tempo real
6. ⏳ Adicionar exportação de sites estáticos
7. ⏳ Adicionar novos temas (Asitra, Modern, etc)

---

## 📝 Convenções de Código

### Blade Components

- Use `@props` para definir variáveis
- Sempre forneça valores padrão
- Comente seções importantes
- Use classes Tailwind consistentes

### Filament Blocks

- Use `Forms\Components` para campos
- Agrupe campos relacionados em `Section`
- Use `Tabs` para muitos campos
- Sempre implemente `getDefaultData()`

### Migrations

- Sempre adicione `page_id` como foreign key
- Adicione `order` e `is_active` para controle
- Use `softDeletes()` para não perder dados
- Comente campos complexos

---

**Última atualização**: 23/01/2026
