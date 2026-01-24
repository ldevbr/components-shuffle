# 🎨 Flex Components Laravel

> Transforme componentes Tailwind CSS em um sistema modular para Laravel + Filament PHP

Sistema completo de componentes reutilizáveis do tema **Flex**, permitindo que usuários customizem textos, cores, imagens e gerem sites dinamicamente através do Filament PHP.

---

## ✨ Características

- 🎨 **404 Componentes** do tema Flex (em desenvolvimento)
- 🔧 **Totalmente Customizável** via Filament Admin
- 📦 **Componentes Blade** reutilizáveis
- 💾 **Persistência em Banco** com migrations
- 🎯 **Estrutura Modular** para adicionar novos temas
- 📱 **Responsivo** e otimizado para mobile
- ⚡ **Alpine.js** integrado para interatividade
- 🎭 **30 Seções** diferentes (navbar, header, footer, etc)

---

## 📦 Componentes Disponíveis (MVP)

### ✅ Navbar
- **navbar-one**: Breadcrumb navbar com ícone e navegação

### ✅ Headers
- **headers-one**: Header completo com navbar, hero section e imagem

### ✅ Footer
- **footer-one**: Footer simples com logo, links e copyright

### ✅ Call to Action
- **call-to-action-one**: CTA centralizado com título e botão

---

## 🚀 Início Rápido

### Instalação

```bash
# 1. Copiar componentes para seu projeto Laravel
cp -r resources/views/components/flex seu-projeto/resources/views/components/
cp -r app/Filament/Blocks/Flex seu-projeto/app/Filament/Blocks/
cp database/migrations/* seu-projeto/database/migrations/

# 2. Executar migrations
php artisan migrate

# 3. Compilar assets
npm run build
```

### Uso Básico

```blade
<!-- Em qualquer view Blade -->
<x-flex.navbar.navbar-one 
    pageHeading="Minha Página"
    :breadcrumbs="[
        ['label' => 'Home', 'url' => '/', 'icon' => true],
        ['label' => 'Produtos', 'url' => '/produtos'],
    ]"
/>

<x-flex.headers.headers-one 
    heading="Bem-vindo ao meu site"
    description="Descrição customizada"
    ctaPrimaryText="Começar Agora"
/>

<x-flex.footer.footer-one 
    copyrightText="© 2026 Minha Empresa"
/>
```

### Com Filament Admin

```php
use App\Filament\Blocks\Flex\Navbar\NavbarOneBlock;
use App\Filament\Blocks\Flex\Headers\HeadersOneBlock;

Builder::make('blocks')
    ->blocks([
        NavbarOneBlock::make(),
        HeadersOneBlock::make(),
    ])
    ->collapsible()
    ->cloneable()
```

---

## 📁 Estrutura do Projeto

```
flex-components-laravel/
├── resources/views/components/flex/    # Componentes Blade
│   ├── navbar/
│   ├── headers/
│   ├── footer/
│   └── ...
├── app/Filament/Blocks/Flex/           # Blocks do Filament
│   ├── Navbar/
│   ├── Headers/
│   ├── Footer/
│   └── ...
├── database/migrations/                 # Migrations
├── docs/                                # Documentação
│   ├── ESTRUTURA.md
│   ├── INSTALACAO.md
│   └── EXEMPLOS_USO.md
└── TODO.md                              # Controle de progresso
```

---

## 📚 Documentação

- **[Guia de Instalação](docs/INSTALACAO.md)** - Instalação completa passo a passo
- **[Estrutura do Projeto](docs/ESTRUTURA.md)** - Arquitetura e padrões
- **[Exemplos de Uso](docs/EXEMPLOS_USO.md)** - Casos de uso práticos
- **[TODO](TODO.md)** - Componentes processados e pendentes

---

## 🎯 Roadmap

### Fase 1: MVP (Atual)
- [x] Estrutura base do projeto
- [x] 4 componentes principais
- [x] Documentação completa
- [ ] 15 componentes essenciais

### Fase 2: Expansão
- [ ] Completar todos os 404 componentes do Flex
- [ ] Sistema de Page Builder visual
- [ ] Preview em tempo real
- [ ] Exportação de sites estáticos

### Fase 3: Novos Temas
- [ ] Tema Asitra
- [ ] Tema Modern
- [ ] Tema Corporate
- [ ] Sistema de temas customizados

---

## 🛠️ Tecnologias

- **Laravel** 10.x
- **Filament PHP** 3.x
- **Tailwind CSS** 3.x
- **Alpine.js** 3.x
- **PHP** 8.1+

---

## 📊 Estatísticas

- **Total de Seções**: 30
- **Total de Componentes**: 404
- **Componentes Processados**: 4
- **Progresso**: 1%

### Seções Principais

| Seção | Total | Status |
|-------|-------|--------|
| Navbar | 40 | ⏳ 1/40 |
| Headers | 36 | ⏳ 1/36 |
| Navigation | 38 | ⏳ 0/38 |
| Footer | 10 | ⏳ 1/10 |
| Features | 16 | ⏳ 0/16 |
| Pricing | 8 | ⏳ 0/8 |
| Testimonials | 8 | ⏳ 0/8 |
| Call to Action | 8 | ⏳ 1/8 |
| Blog | 14 | ⏳ 0/14 |
| Contact | 8 | ⏳ 0/8 |
| FAQ | 10 | ⏳ 0/10 |
| Team | 10 | ⏳ 0/10 |
| Stats | 28 | ⏳ 0/28 |
| Cards | 40 | ⏳ 0/40 |
| Newsletter | 8 | ⏳ 0/8 |

---

## 🤝 Contribuindo

Este é um projeto em desenvolvimento ativo. Para adicionar novos componentes:

1. Escolha um componente do tema original
2. Crie o Blade Component com props dinâmicas
3. Crie o Filament Block com formulário
4. Crie a Migration para persistência
5. Atualize o TODO.md
6. Teste o componente

Veja [ESTRUTURA.md](docs/ESTRUTURA.md) para mais detalhes.

---

## 📝 Licença

Este projeto é fornecido como está para uso em seus projetos Laravel.

---

## 🔗 Links Úteis

- [Laravel Documentation](https://laravel.com/docs)
- [Filament PHP Documentation](https://filamentphp.com)
- [Tailwind CSS Documentation](https://tailwindcss.com)
- [Alpine.js Documentation](https://alpinejs.dev)

---

## 📧 Suporte

Para dúvidas ou problemas:

1. Consulte a documentação em `/docs`
2. Verifique o `TODO.md` para componentes disponíveis
3. Veja exemplos de uso em `docs/EXEMPLOS_USO.md`

---

**Desenvolvido com ❤️ para a comunidade Laravel**

**Última atualização**: 23/01/2026 | **Versão**: 0.1.0 (MVP)
