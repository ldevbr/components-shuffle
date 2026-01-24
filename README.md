# Flex Components - Laravel + Filament Page Builder

Sistema de componentes Tailwind CSS transformados em Page Builder para Laravel + Filament PHP com **estrutura polimórfica escalável**.

## 🎯 Visão Geral

Este projeto transforma componentes Tailwind CSS do tema **Flex** em um sistema completo de Page Builder usando:
- **Laravel** - Framework PHP
- **Filament PHP** - Admin Panel com Builder
- **Blade Components** - Componentes reutilizáveis
- **Estrutura Polimórfica** - Escalável para milhares de componentes

## ✨ Características

✅ **Estrutura Polimórfica** - Uma única tabela para todos os componentes  
✅ **15 Componentes MVP** - Navbar, Header, Footer, Features, Pricing, etc  
✅ **Filament Builder** - Interface drag-and-drop para criar páginas  
✅ **Totalmente Customizável** - Todos os campos editáveis via admin  
✅ **SEO Otimizado** - Meta tags, slugs amigáveis  
✅ **Responsivo** - Mobile-first design  
✅ **Alpine.js** - Interatividade sem JavaScript complexo  

## 📦 Componentes Disponíveis (15/404)

- ✅ Navbar One, Navigation One
- ✅ Headers One
- ✅ Features One, Pricing One, Testimonials One
- ✅ Blog One, Stats One, Cards One, Team One
- ✅ Contact One, Newsletter One
- ✅ FAQ One, Call to Action One
- ✅ Footer One

## 🗄️ Estrutura do Banco (Polimórfica)

### UMA ÚNICA MIGRATION!

```php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->json('blocks');  // ← TODOS os componentes aqui!
    $table->boolean('is_published');
    $table->timestamps();
});
```

### Exemplo de Dados

```json
{
  "blocks": [
    {
      "type": "flex_navbar_one",
      "data": {"pageHeading": "Home", "breadcrumbs": [...]}
    },
    {
      "type": "flex_headers_one",
      "data": {"heading": "Bem-vindo", "description": "..."}
    }
  ]
}
```

## 🚀 Instalação

```bash
# 1. Clone
git clone https://github.com/ldevbr/components-shuffle.git
cd components-shuffle

# 2. Instale dependências
composer install

# 3. Configure .env e banco de dados

# 4. Execute migration (apenas 1!)
php artisan migrate

# 5. Crie usuário admin
php artisan make:filament-user

# 6. Inicie servidor
php artisan serve
```

Acesse:
- **Admin**: http://localhost:8000/admin
- **Frontend**: http://localhost:8000/pages

## 📝 Como Usar

### No Admin Filament

1. Acesse `/admin` → **Páginas** → **Criar**
2. Preencha título e slug
3. Na aba **Blocos**, adicione componentes
4. Arraste para reordenar
5. Publique!

### Direto no Blade

```blade
<x-flex.navbar.navbar-one 
    pageHeading="Minha Página"
    :breadcrumbs="[...]"
/>
```

## 🎨 Adicionar Novos Componentes

**SEM MIGRATIONS!** Apenas:

1. Crie Blade Component
2. Crie Filament Block
3. Registre no `PageResource`
4. Adicione ao mapeamento em `show.blade.php`

**Pronto!** 🎉

## 📊 Progresso

- **Componentes**: 15/404 (3.7%)
- **Migrations**: 1 (polimórfica)
- **Tabelas**: 1

## 📚 Documentação

- [Estrutura](docs/ESTRUTURA.md)
- [Instalação](docs/INSTALACAO.md)
- [Exemplos](docs/EXEMPLOS_USO.md)

---

**Desenvolvido com ❤️ para a comunidade Laravel**
