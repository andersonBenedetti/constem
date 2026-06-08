# Constem

Tema WordPress institucional desenvolvido sob medida para a Constem.

## Estrutura

```txt
constem/
│
├── assets/
│   ├── css/
│   │   ├── base/
│   │   ├── layout/
│   │   ├── components/
│   │   ├── pages/
│   │   └── main.css
│   │
│   ├── js/
│   │   ├── main.js
│   │   ├── menu.js
│   │   └── ...
│   │
│   ├── images/
│   └── fonts/
│
├── inc/
│   ├── enqueue.php
│   ├── theme-support.php
│   ├── menus.php
│   ├── helpers.php
│   ├── acf-options.php
│   ├── image-sizes.php
│   └── ...
│
├── page-templates/
│
├── template-parts/
│   ├── header/
│   ├── footer/
│   ├── sections/
│   └── components/
│
├── front-page.php
├── header.php
├── footer.php
├── functions.php
├── style.css
└── README.md
```

---

## Requisitos

- PHP 8.1+
- WordPress 6.0+
- ACF Pro (opcional)

---

## Instalação

1. Copiar a pasta do tema para:

```txt
wp-content/themes/constem
```

2. Ativar o tema em:

```txt
Painel → Aparência → Temas
```

3. Configurar a página inicial em:

```txt
Configurações → Leitura
```

---

## Organização CSS

O arquivo principal é:

```txt
assets/css/main.css
```

Os estilos são divididos em:

```txt
base/
layout/
components/
pages/
```

### Exemplo

```css
@import url("./base/variables.css");
@import url("./base/reset.css");

@import url("./layout/header.css");
@import url("./layout/footer.css");

@import url("./components/button.css");

@import url("./pages/home.css");
```

---

## Organização JavaScript

Os scripts ficam em:

```txt
assets/js/
```

Exemplo:

```txt
main.js
menu.js
slider.js
contact-form.js
```

Todos os scripts são carregados através de:

```php
inc/enqueue.php
```

---

## Helpers Disponíveis

### Asset

```php
asset('images/logo.webp');
```

Retorna:

```txt
/assets/images/logo.webp
```

### Option

```php
option('telefone');
```

Retorna um campo global do ACF Options.

---

## Componentes

Os componentes reutilizáveis ficam em:

```txt
template-parts/components/
```

Exemplos:

```txt
button.php
card-service.php
card-post.php
```

---

## Seções

As seções da Home ficam em:

```txt
template-parts/sections/
```

Exemplos:

```txt
hero.php
about.php
services.php
projects.php
contact.php
```

Chamadas através do:

```php
get_template_part('template-parts/sections/hero');
```

---

## Convenções

### Classes CSS

```css
.hero {
}
.hero__content {
}
.hero__title {
}
.hero__button {
}
```

### Variáveis

```css
:root {
  --font-primary: "Space Grotesk", sans-serif;
  --color-primary: #0d4b3a;
  --container: 1280px;
}
```

---

## Desenvolvido por

Constem © 2026
