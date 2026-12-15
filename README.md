# AMXCOM 2025

Tema WordPress para o projeto AMXCOM 2025, desenvolvido como base de front-end com recursos de build em Gulp e suporte a assets versionados.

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
- `assets/` – CSS, JS, fontes e manifest de versão
- `src/` – Código-fonte JS e SCSS
- `includes/functions/` – Funções do tema, scripts, menus, ACF, post types e queries
- `template-parts/` – Blocos e componentes de layout reutilizáveis

## Desenvolvimento

### Dependências principais

- Node.js `16.13.2`
- Gulp `4`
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

- `npm run start` – inicia o watcher do Gulp para desenvolvimento
- `npm run build` – build de produção
- `npm run lint` – valida os arquivos JS com ESLint
- `npm run lint:fix` – corrige problemas de JS automaticamente

## Build de assets

O tema carrega CSS e JavaScript usando um arquivo de manifesto `assets/assets.json`.

- `assets/css/*.css` – estilos compilados e versionados
- `assets/js/*.js` – scripts compilados e versionados
- `assets/fonts/style.css` – fontes customizadas

Os assets são registrados em `includes/functions/scripts.php` e aplicados apenas no front-end.

## Fluxo de desenvolvimento

1. Edite arquivos JS em `src/js/`.
2. Edite arquivos SCSS em `src/scss/`.
3. Rode `npm run start` para gerar os arquivos em `assets/` automaticamente.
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
- Caso altere a construção de assets, atualize o manifest `assets/assets.json`.
- A pasta `assets/` contém arquivos prontos para deploy, enquanto `src/` contém o código-fonte usado pelo Gulp.

## Contato

- Autor: `Helena Nunes`
- GitHub: https://github.com/helenanns
