# AMXCOM 2025

Tema WordPress para o projeto AMXCOM 2025, desenvolvido com Vite 7, Sass/SCSS e JavaScript modular.

## Sobre

- Tema: `AMXCOM 2025`
- Autor: `Helena Nunes`
- Licença: `MIT`
- Requisitos:
  - WordPress 4.9.6 ou superior
  - PHP 5.2.4 ou superior

## Estrutura principal

- `index.php` – Template principal do tema
- `header.php` / `footer.php` – Partes do layout padrão
- `functions.php` – Configuração geral do tema e carregamento de arquivos
- `home.php`, `page.php`, `single.php`, `404.php` – Templates específicos
- `template-homepage.php` – Template de página inicial personalizada
- `dist/` – CSS, JavaScript, imagens e fontes compilados pelo Vite
- `src/` – Código-fonte JS, SCSS, imagens e fontes
- `src/public/` – Assets públicos copiados integralmente para `dist/`
- `includes/functions/` – Funções do tema, scripts, menus, ACF, post types e queries
- `template-parts/` – Blocos e componentes de layout reutilizáveis

## Desenvolvimento

### Dependências principais

- Node.js `20` ou superior
- Vite `7`
- Sass
- Babel
- ESLint / Prettier / Stylelint
- Husky + lint-staged

### Instalação

1. Abra o terminal na raiz do tema.
2. Instale as dependências:

```sh
npm install
```

3. Instale os hooks do Husky:

```sh
npm run prepare
```

### Scripts disponíveis

- `npm run dev` – inicia o servidor Vite com HMR
- `npm run build` – build de produção
- `npm run lint` – valida JavaScript e SCSS
- `npm run test:run` – executa os testes Vitest uma vez
- `npm run format` – formata arquivos suportados

## Build de assets

O tema carrega CSS e JavaScript usando `dist/.vite/manifest.json`.

- `dist/css/*.css` – estilos compilados
- `dist/js/*.js` – scripts compilados
- `dist/fonts/` – fontes customizadas
- `dist/img/` – imagens públicas

Os assets são registrados em `includes/functions/scripts.php` e aplicados apenas no front-end.

## Fluxo de desenvolvimento

1. Edite arquivos JS em `src/js/`.
2. Edite arquivos SCSS em `src/scss/`.
3. Rode `npm run dev` para iniciar o servidor Vite e o HMR.
4. Verifique alterações no browser.

## Personalização do tema

- Componentes de front-end estão em `src/js/components/` e `src/js/modules/`
- Estilos modulados em `src/scss/modules/` e `src/scss/layouts/`
- Templates reutilizáveis em `template-parts/`
- Funções do tema em `includes/functions/`, incluindo:
  - `acf.php`
  - `ajax.php`
  - `blocks.php`
  - `image-size.php`
  - `likes.php`
  - `menu.php`
  - `post-types.php`
  - `query.php`
  - `scripts.php`
  - `set-head-content.php`
  - `utils.php`

## Observações importantes

- O tema depende de arquivos gerados pelo build; se for clonar o projeto, execute `npm install` e `npm run build` antes de testar.
- Em produção, o tema usa exclusivamente os arquivos em `dist/` e o manifest do Vite.
- O diretório legado `assets/` deve ser removido somente após uma validação visual completa em WordPress.

## Contato

- Autor: `Helena Nunes`
- GitHub: https://github.com/helenanns
