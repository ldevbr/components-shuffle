# 🚀 Guia de Instalação - Flex Components Laravel

## Pré-requisitos

- **PHP**: 8.1 ou superior
- **Laravel**: 10.x ou superior
- **Filament PHP**: 3.x
- **Composer**: 2.x
- **Node.js**: 18.x ou superior
- **NPM/Yarn**: Para compilar assets
- **MySQL/PostgreSQL**: Para banco de dados

---

## Instalação Passo a Passo

### 1. Preparar Projeto Laravel

Se você já tem um projeto Laravel, pule para o passo 2.

```bash
# Criar novo projeto Laravel
composer create-project laravel/laravel meu-projeto
cd meu-projeto

# Configurar .env
cp .env.example .env
php artisan key:generate
```

### 2. Instalar Filament PHP

```bash
# Instalar Filament
composer require filament/filament:"^3.0"

# Instalar Filament Panel
php artisan filament:install --panels

# Criar usuário admin
php artisan make:filament-user
```

### 3. Copiar Arquivos do Projeto

```bash
# Copiar componentes Blade
cp -r flex-components-laravel/resources/views/components/flex \
      seu-projeto-laravel/resources/views/components/

# Copiar Blocks do Filament
cp -r flex-components-laravel/app/Filament/Blocks/Flex \
      seu-projeto-laravel/app/Filament/Blocks/

# Copiar Migrations
cp flex-components-laravel/database/migrations/* \
   seu-projeto-laravel/database/migrations/
```

### 4. Configurar Tailwind CSS

```bash
# Instalar dependências
npm install -D tailwindcss@latest postcss@latest autoprefixer@latest

# Inicializar Tailwind
npx tailwindcss init -p
```

Edite `tailwind.config.js`:

```javascript
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/Filament/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        coolGray: {
          50: '#f9fafb',
          100: '#f3f4f6',
          400: '#9ca3af',
          500: '#6b7280',
          600: '#4b5563',
          700: '#374151',
          800: '#1f2937',
          900: '#111827',
        },
      },
      borderRadius: {
        '4xl': '2rem',
        '5xl': '2.5rem',
        '7xl': '3.5rem',
        '9xl': '4.5rem',
      },
    },
  },
  plugins: [],
}
```

Edite `resources/css/app.css`:

```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

### 5. Configurar Alpine.js

Edite `resources/js/app.js`:

```javascript
import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.start()
```

Instale Alpine.js:

```bash
npm install alpinejs
```

### 6. Compilar Assets

```bash
# Desenvolvimento
npm run dev

# Produção
npm run build
```

### 7. Executar Migrations

```bash
# Rodar migrations
php artisan migrate

# Se necessário, criar tabela pages
php artisan make:migration create_pages_table
```

Exemplo de migration para `pages`:

```php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->boolean('is_published')->default(false);
    $table->timestamps();
    $table->softDeletes();
});
```

### 8. Criar Resource para Pages (Opcional)

```bash
php artisan make:filament-resource Page
```

Edite `app/Filament/Resources/PageResource.php`:

```php
use Filament\Forms;
use Filament\Forms\Components\Builder;
use App\Filament\Blocks\Flex\Navbar\NavbarOneBlock;
use App\Filament\Blocks\Flex\Headers\HeadersOneBlock;
use App\Filament\Blocks\Flex\Footer\FooterOneBlock;
use App\Filament\Blocks\Flex\CallToAction\CallToActionOneBlock;

public static function form(Forms\Form $form): Forms\Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('title')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            Forms\Components\Textarea::make('description')
                ->maxLength(65535),

            Forms\Components\Toggle::make('is_published')
                ->default(false),

            Builder::make('blocks')
                ->blocks([
                    NavbarOneBlock::make(),
                    HeadersOneBlock::make(),
                    FooterOneBlock::make(),
                    CallToActionOneBlock::make(),
                ])
                ->collapsible()
                ->cloneable(),
        ]);
}
```

### 9. Criar Controller para Renderizar Páginas

```bash
php artisan make:controller PageController
```

Edite `app/Http/Controllers/PageController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('pages.show', compact('page'));
    }
}
```

### 10. Criar View para Renderizar Componentes

Crie `resources/views/pages/show.blade.php`:

```blade
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }}</title>
    @vite('resources/css/app.css')
</head>
<body>
    @foreach($page->blocks as $block)
        @php
            $componentName = match($block['type']) {
                'flex_navbar_one' => 'flex.navbar.navbar-one',
                'flex_headers_one' => 'flex.headers.headers-one',
                'flex_footer_one' => 'flex.footer.footer-one',
                'flex_cta_one' => 'flex.call-to-action.call-to-action-one',
                default => null,
            };
        @endphp

        @if($componentName)
            <x-dynamic-component :component="$componentName" v-bind="$block['data']" />
        @endif
    @endforeach

    @vite('resources/js/app.js')
</body>
</html>
```

### 11. Adicionar Rota

Edite `routes/web.php`:

```php
use App\Http\Controllers\PageController;

Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
```

### 12. Iniciar Servidor

```bash
# Servidor de desenvolvimento
php artisan serve

# Acessar admin
# http://localhost:8000/admin

# Acessar página
# http://localhost:8000/sua-pagina
```

---

## Verificação da Instalação

### Checklist

- [ ] Laravel instalado e configurado
- [ ] Filament PHP instalado
- [ ] Componentes Blade copiados
- [ ] Blocks do Filament copiados
- [ ] Migrations copiadas e executadas
- [ ] Tailwind CSS configurado
- [ ] Alpine.js instalado
- [ ] Assets compilados
- [ ] Resource Page criado
- [ ] Controller criado
- [ ] View criada
- [ ] Rota adicionada
- [ ] Servidor rodando

### Testar Componentes

1. Acesse `/admin`
2. Crie uma nova Page
3. Adicione um Block (ex: Navbar One)
4. Preencha os campos
5. Salve e publique
6. Acesse a página pelo slug

---

## Troubleshooting

### Erro: "Class not found"

**Solução**: Execute `composer dump-autoload`

### Erro: "Tailwind classes not working"

**Solução**: 
1. Verifique `tailwind.config.js`
2. Execute `npm run build`
3. Limpe cache: `php artisan cache:clear`

### Erro: "Alpine.js not working"

**Solução**:
1. Verifique se Alpine.js está no `package.json`
2. Execute `npm install`
3. Execute `npm run build`
4. Verifique se `@vite('resources/js/app.js')` está no layout

### Erro: "Migration failed"

**Solução**:
1. Verifique se o banco de dados está configurado no `.env`
2. Execute `php artisan migrate:fresh` (⚠️ apaga dados)
3. Verifique conflitos de nomes de tabelas

---

## Próximos Passos

Após a instalação:

1. ✅ Criar páginas de teste
2. ✅ Customizar componentes
3. ✅ Adicionar mais Blocks
4. ✅ Configurar domínio customizado
5. ✅ Otimizar para produção

---

## Suporte

Para dúvidas ou problemas:

1. Consulte a [Documentação de Estrutura](ESTRUTURA.md)
2. Veja [Exemplos de Uso](EXEMPLOS_USO.md)
3. Verifique o arquivo `TODO.md` para componentes disponíveis

---

**Última atualização**: 23/01/2026
