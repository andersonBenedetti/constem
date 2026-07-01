Constem

Tema WordPress institucional desenvolvido sob medida para a Constem.

Tema focado em performance, SEO técnico, estrutura modular e escalabilidade de componentes.

---

ESTRUTURA

constem/
|
|-- assets/
| |-- css/
| | |-- base/
| | |-- layout/
| | |-- components/
| | |-- pages/
| | |-- main.css
|
| |-- js/
| | |-- main.js
| | |-- menu.js
| | |-- ...
|
| |-- images/
| |-- fonts/
|
|-- inc/
| |-- enqueue.php
| |-- theme-support.php
| |-- menus.php
| |-- helpers.php
| |-- acf-options.php
| |-- image-sizes.php
| |-- seo.php
|
|-- template-parts/
| |-- header/
| |-- footer/
| |-- sections/
| |-- components/
|
|-- front-page.php
|-- single.php
|-- page.php
|-- header.php
|-- footer.php
|-- functions.php
|-- style.css
|-- README.txt

---

REQUISITOS

- PHP 8.1+
- WordPress 6.0+

---

INSTALAÇÃO

1. Copiar tema para:
   wp-content/themes/constem

2. Ativar em:
   Painel → Aparência → Temas

3. Definir página inicial em:
   Configurações → Leitura

---

ORGANIZAÇÃO CSS

Arquivo principal:
assets/css/main.css

Estrutura:
base/
layout/
components/
pages/

Exemplo:

@import url("./base/variables.css");
@import url("./base/reset.css");
@import url("./layout/header.css");
@import url("./layout/footer.css");
@import url("./components/button.css");
@import url("./pages/home.css");

---

ORGANIZAÇÃO JS

assets/js/

Arquivos:
main.js
menu.js
slider.js
contact-form.js
animation.js
carousel-differences.js
carousel-hero.js
gallery.js

Carregamento via:
inc/enqueue.php

---

HELPERS

asset('images/logo.webp')
-> retorna /assets/images/logo.webp

option('telefone')
-> retorna campo global do ACF Options

---

COMPONENTIZAÇÃO

template-parts/components/

- button.php
- card-equipment.php
- card-post.php

template-parts/sections/

- hero.php
- equipments.php
- grid-equipments.php
- differences.php
- contact.php

---

CONVENÇÕES

CSS (BEM):

.hero {}
.hero**content {}
.hero**title {}
.hero\_\_button {}

---

VARIÁVEIS CSS

:root {
--font-primary: "Space Grotesk", sans-serif;
--color-primary: #fb651a;
--color-secondary: #e5a73b;
--color-white: #fff;
--color-off-white: #f6f6f6;
--color-black: #000000;
--color-text: #1a1a1a;
--color-border: #d3d3d3;
--color-border-gray: #3f3f3f;
--color-text-gray: #696969;
--container: 1280px;
--radius: 8px;
--container: 1280px;
}

---

PADRÕES DO TEMA

- Estrutura modular com template-parts
- Separação de UI e lógica
- Foco em performance
- SEO técnico aplicado
- Preparado para expansão com CPTs e schemas

---

DESENVOLVIDO POR

Constem © 2026
