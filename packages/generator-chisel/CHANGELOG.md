# Changelog

<!-- INSERT-NEW-ENTRIES-HERE -->

## <small>2.8.1 (2026-12-15)</small>

- Bump starter theme version to 2.8.0 ([de91ca5](https://github.com/xfiveco/generator-chisel/commit/de91ca5))
- Fix stale Twig cache after deploys, crash on unwritable cache folder and load more on cached pages ([c0475d4](https://github.com/xfiveco/generator-chisel/commit/c0475d4))

## 2.8.0 (2026-11-26)

- starter theme performance improvements ([8494a59](https://github.com/xfiveco/generator-chisel/commit/8494a59))

## 2.7.0 (2026-11-13)

- add logo filter hooks and eager loading by default ([87ad052](https://github.com/xfiveco/generator-chisel/commit/87ad052))
- Add update-packages command for existing projects ([08b40f0](https://github.com/xfiveco/generator-chisel/commit/08b40f0))
- Clean up install warnings, remove add-page and create-block ([1aa2bcd](https://github.com/xfiveco/generator-chisel/commit/1aa2bcd))
- Keep only version 2 in generator changelog ([d01991d](https://github.com/xfiveco/generator-chisel/commit/d01991d))
- Move lint packages and apply fixes in update-packages ([b15c9cb](https://github.com/xfiveco/generator-chisel/commit/b15c9cb))
- Replace coding-standards with direct lint packages ([ed908c7](https://github.com/xfiveco/generator-chisel/commit/ed908c7))
- Require Node 26, update pipelines, add 2.7.0 release notes ([a225405](https://github.com/xfiveco/generator-chisel/commit/a225405))
- Restore lint checks and keep generated JSON readable ([8f3b26d](https://github.com/xfiveco/generator-chisel/commit/8f3b26d))
- Support Node 26, PHP 8.3 and wp-scripts 37 ([196e101](https://github.com/xfiveco/generator-chisel/commit/196e101))
- Update starter theme packages and fix Swiper 14 styles ([97cf9df](https://github.com/xfiveco/generator-chisel/commit/97cf9df))

## 2.7.0: what changed and how to update

### Breaking changes

- Node.js 26 or newer is required. `chisel create` and `update-packages` refuse to run on older versions.
- New projects require PHP 8.3 or newer. Existing projects keep their current PHP setting.
- The `add-page` and `create-block` commands are removed. The AI toolkit doesn't use them.
- Swiper 14 needs Chrome or Edge 110+, Safari 16.4+ or Firefox 110+.

### What's new

- New projects use `@wordpress/scripts` 37, Swiper 14 and `@wordpress/interactivity` 8.
- New projects get their lint packages directly, including ESLint 10 and Stylelint 17, instead of through `@xfive/coding-standards`.
- `update-packages` updates an existing project's Node version, npm, Composer and lint packages, and GitLab pipeline, then applies automatic lint fixes.
- Browsers now pick up new versions of lazy-loaded CSS after an update.
- The pre-commit warning about `core/` changes now works on Windows when the theme is inside a larger repository.

### Updating an existing project

1. Switch to Node.js 26: `nvm install 26.13.0`, then `nvm use 26.13.0`. Everyone on the project needs to switch, because a lockfile written on an older version can make `npm ci` fail.
2. Commit or undo any changes to JS, CSS and SCSS files, `package.json`, the lockfiles, `composer.json` and `.nvmrc`. The command stops if it finds any.
3. In the theme folder, run `npx chisel-scripts@latest update-packages`. Add `--dry-run` to see the changes first.
4. Run `npm run update-chisel` before `npm start`. The dev server needs the new core files.
5. Check sliders and blocks in a browser.
6. Review the changes with `git diff`, then commit.

### Check after updating

- **Custom slider arrows:** Swiper now adds its own SVG arrow to each button. The command updates the default Chisel arrow styles, but a button with its own icon on `::before` shows two arrows until you hide the SVG, for example `.my-slider .swiper-button svg { display: none; }`.
- **GitLab pipelines:** the command updates `image: node:...` lines in `.gitlab-ci.yml`. If your pipeline sets the image another way, change it by hand. Preview servers don't need a Node update, because the pipeline builds in GitLab and only copies the finished files over.
- **PHP on servers:** before deploying a new project, check that the server runs PHP 8.3 or newer.
- **Lint changes:** the command moves the project to ESLint 10 and Stylelint 17, and the stricter rules automatically rewrite some JS and SCSS. Review them with `git diff`. If lint reports something it can't fix, run `npm run lint` to see it.
- **Customised lint settings:** if `.eslintrc.cjs` has custom settings, ESLint stays on its current version until you move them to `eslint.config.mjs`, and installs keep showing some warnings until then. A customised `stylelint.config.mjs` is kept, and Stylelint is still updated.
- **Rebuilt lockfile:** `package-lock.json` and `node_modules` are rebuilt, so other packages also move to their newest allowed versions. This can include the AI toolkit, which updates its own files in `.claude` and `CLAUDE.md`.
- **Security report:** `npm audit` still reports 5 low severity issues, all from `deepmerge`, a build tool inside `@wordpress/scripts`, which has no fix yet.

## <small>2.6.3 (2026-11-05)</small>

- Disable auto updates except minor core, add joining guide to README template ([d4c786e](https://github.com/xfiveco/generator-chisel/commit/d4c786e))

## <small>2.6.2 (2026-10-13)</small>

- minor optimization, flash of unstyled content fixes ([65bf3f4](https://github.com/xfiveco/generator-chisel/commit/65bf3f4))
- update theme version ([3eb1428](https://github.com/xfiveco/generator-chisel/commit/3eb1428))

## <small>2.6.1 (2026-10-05)</small>

- minor fixes ([c8b2d22](https://github.com/xfiveco/generator-chisel/commit/c8b2d22))

## 2.6.0 (2026-09-22)

- refactor theme layout: rail-based alignment, spacer adjustments ([32c4b91](https://github.com/xfiveco/generator-chisel/commit/32c4b91))
- update theme version ([97e508d](https://github.com/xfiveco/generator-chisel/commit/97e508d))
- feat: check/update commands for AI toolkit and MCP plugin ([743d441](https://github.com/xfiveco/generator-chisel/commit/743d441))
- feat: print site url at end of installation ([247f8a3](https://github.com/xfiveco/generator-chisel/commit/247f8a3))
- feat: xfive MCP plugin and chisel-ai-toolkit as optional installs ([9ab25b1](https://github.com/xfiveco/generator-chisel/commit/9ab25b1))
- fix(editor): WordPress 7.1 iframed editor compatibility ([0de6a40](https://github.com/xfiveco/generator-chisel/commit/0de6a40))
- refactor: scoped load-more with filters, remove ai-ruleset/mcp-plugin integration, bump timber to 2. ([db67a34](https://github.com/xfiveco/generator-chisel/commit/db67a34))

## <small>2.5.5 (2026-07-10)</small>

- fix: adjust API call for AI ruleset download to avoid rate limits ([9705af0](https://github.com/xfiveco/generator-chisel/commit/9705af0))

## <small>2.5.4 (2026-07-10)</small>

- ai rules script adjustments and retry ([9329d16](https://github.com/xfiveco/generator-chisel/commit/9329d16))

## <small>2.5.3 (2026-07-10)</small>

- Publish ([4751d40](https://github.com/xfiveco/generator-chisel/commit/4751d40))
- wpml twig scan, blocks fixes and general improvements ([4e33c89](https://github.com/xfiveco/generator-chisel/commit/4e33c89))

## <small>2.5.2 (2026-06-16)</small>

- add MCP plugin install/update commands ([5b0e130](https://github.com/xfiveco/generator-chisel/commit/5b0e130))
- refine group/content alignment, icon ext, block pattern categories ([6b4d0d4](https://github.com/xfiveco/generator-chisel/commit/6b4d0d4))
- support multi-post-type search with load-more ([eb1f8eb](https://github.com/xfiveco/generator-chisel/commit/eb1f8eb))

## <small>2.5.1 (2026-05-27)</small>

- fix full width ([12cab39](https://github.com/xfiveco/generator-chisel/commit/12cab39))

## 2.5.0 (2026-05-19)

- add xfive-mcp and ai ruleset ([c528ad8](https://github.com/xfiveco/generator-chisel/commit/c528ad8))
- update theme version ([e107fe5](https://github.com/xfiveco/generator-chisel/commit/e107fe5))

## <small>2.4.5 (2026-04-24)</small>

- fix assets and twig components issues ([c6a07d3](https://github.com/xfiveco/generator-chisel/commit/c6a07d3))
- update theme version ([8671597](https://github.com/xfiveco/generator-chisel/commit/8671597))

## <small>2.4.4 (2026-03-20)</small>

- Update readme, fix husky overwrite ([a24f08f](https://github.com/xfiveco/generator-chisel/commit/a24f08f))
- Update theme version ([41ab516](https://github.com/xfiveco/generator-chisel/commit/41ab516))

## <small>2.4.3 (2026-03-04)</small>

- fix conditional enqueue, add filre hooks for defer, async, preload, add phcbf ([3befdb5](https://github.com/xfiveco/generator-chisel/commit/3befdb5))
- update theme version ([7292b1a](https://github.com/xfiveco/generator-chisel/commit/7292b1a))

## <small>2.4.2 (2026-02-11)</small>

- Blocks and patterns cache and render fixes ([576fbe9](https://github.com/xfiveco/generator-chisel/commit/576fbe9))

## <small>2.4.1 (2026-02-11)</small>

- small fixes ([4c74101](https://github.com/xfiveco/generator-chisel/commit/4c74101))
- update theme version and screenshot ([324db40](https://github.com/xfiveco/generator-chisel/commit/324db40))

## 2.4.0 (2026-02-09)

- chisel update scripts and husky precommit hooks ([31c1019](https://github.com/xfiveco/generator-chisel/commit/31c1019))
- php refactor and optimize, chise install set default wp options, minor fixes ([f742903](https://github.com/xfiveco/generator-chisel/commit/f742903))
- separate core php from custom, add base for custom, improve code structure ([d3ea3f4](https://github.com/xfiveco/generator-chisel/commit/d3ea3f4))
- theme improvements, fixes, adjustments ([d2f7420](https://github.com/xfiveco/generator-chisel/commit/d2f7420))
- update chisel version ([55bfaaf](https://github.com/xfiveco/generator-chisel/commit/55bfaaf))
- Webpack config chnages: client ovarlay, nvmrc update, composer packages version update ([a07c16c](https://github.com/xfiveco/generator-chisel/commit/a07c16c))

## <small>2.3.3 (2026-01-02)</small>

- Publish ([0e98159](https://github.com/xfiveco/generator-chisel/commit/0e98159))
- Publish ([2864ed6](https://github.com/xfiveco/generator-chisel/commit/2864ed6))
- wp-config-updates, wp/scripts lt, icons module define in functions.php ([3c97c63](https://github.com/xfiveco/generator-chisel/commit/3c97c63))

## <small>2.3.2 (2025-12-16)</small>

- make icons module optional ([94e4c6c](https://github.com/xfiveco/generator-chisel/commit/94e4c6c))

## <small>2.3.1 (2025-12-16)</small>

- add wp interactivity api support, optimize css build, refactor webpack config ([319d822](https://github.com/xfiveco/generator-chisel/commit/319d822))

## 2.3.0 (2025-12-15)

- add wp exp-modules support, update wp scripts, build file size limits, auto clear patterns cache, no ([728f566](https://github.com/xfiveco/generator-chisel/commit/728f566))
- Publish ([0fc6fce](https://github.com/xfiveco/generator-chisel/commit/0fc6fce))

## <small>2.2.2 (2025-11-07)</small>

- blocks adjustments, new patterns, fixes, block mods ([19f038f](https://github.com/xfiveco/generator-chisel/commit/19f038f))

## <small>2.2.1 (2025-11-05)</small>

- fixes and defaults adjustments, improvements ([8d0ceca](https://github.com/xfiveco/generator-chisel/commit/8d0ceca))
- responsive image and get_thumbnail adjustments ([1d5366f](https://github.com/xfiveco/generator-chisel/commit/1d5366f))
- update theme version ([8f1b860](https://github.com/xfiveco/generator-chisel/commit/8f1b860))

## 2.2.0 (2025-10-22)

- composer update, min req php 8.2, refactor to modern php ([d55aae0](https://github.com/xfiveco/generator-chisel/commit/d55aae0))

## <small>2.1.2 (2025-09-30)</small>

- minor fixes and adjustments, disable xmlrpc ([0bf6f64](https://github.com/xfiveco/generator-chisel/commit/0bf6f64))

## <small>2.1.1 (2025-05-26)</small>

- add woo hooks, get_blocks fixes, js slider adjustments ([8c02af7](https://github.com/xfiveco/generator-chisel/commit/8c02af7))

## 2.1.0 (2025-05-16)

- acf sync module as a plugin, add x5 plugins to installation script ([93b4f8a](https://github.com/xfiveco/generator-chisel/commit/93b4f8a))
- improve woocommerce support, small refactor ([1968fbc](https://github.com/xfiveco/generator-chisel/commit/1968fbc))

## 2.0.0 (2025-04-07)

- Update chisel version and readme ([0aca167](https://github.com/xfiveco/generator-chisel/commit/0aca167))

## 2.0.0-alpha.18 (2025-03-18)

- fix Interfaces and Traits namespaces in php < 8, add nvmrc to root folder ([cb60f42](https://github.com/xfiveco/generator-chisel/commit/cb60f42))
- update readme ([204adbe](https://github.com/xfiveco/generator-chisel/commit/204adbe))

## 2.0.0-alpha.17 (2025-03-17)

- add ajax nonce, chisel readme and GF fix ([4738035](https://github.com/xfiveco/generator-chisel/commit/4738035))
- Publish ([8e3e3d2](https://github.com/xfiveco/generator-chisel/commit/8e3e3d2))

## 2.0.0-alpha.16 (2025-02-04)

- blocks, scripts, images optimize, mega menu settings ([d8a8b3c](https://github.com/xfiveco/generator-chisel/commit/d8a8b3c))

## 2.0.0-alpha.15 (2024-12-06)

- icons add color param and improve caching keys ([9619163](https://github.com/xfiveco/generator-chisel/commit/9619163))
- integrate icons feature, get_icon twig function with cache ([3612fe9](https://github.com/xfiveco/generator-chisel/commit/3612fe9))
- Merge branch 'v2-feature-icons-improved' of github.com:xfiveco/generator-chisel into v2-feature-icon ([cc45f09](https://github.com/xfiveco/generator-chisel/commit/cc45f09))
- feature: added missing files for icons ([772d4c4](https://github.com/xfiveco/generator-chisel/commit/772d4c4))
- feature: icons - improved icon.twig, updated examples preview, styles adjustments ([7b31431](https://github.com/xfiveco/generator-chisel/commit/7b31431))
- refactor: icons.mjs - updated preview generation ([16f7792](https://github.com/xfiveco/generator-chisel/commit/16f7792))
- fix: added missing files ([fd93bac](https://github.com/xfiveco/generator-chisel/commit/fd93bac))

## 2.0.0-alpha.14 (2024-12-04)

- adjust base version logic, remove compose version ([69f340e](https://github.com/xfiveco/generator-chisel/commit/69f340e))
- run git hooks in devcontainer if .use-devcontainer is present ([d4fc782](https://github.com/xfiveco/generator-chisel/commit/d4fc782))
- theme refactor, example blocks, bugs fixes ([96bf7ce](https://github.com/xfiveco/generator-chisel/commit/96bf7ce))

## 2.0.0-alpha.13 (2024-11-12)

- Adjust command ([c1b4471](https://github.com/xfiveco/generator-chisel/commit/c1b4471))

## 2.0.0-alpha.12 (2024-11-12)

- Try adjusting commands ([1c322a0](https://github.com/xfiveco/generator-chisel/commit/1c322a0))

## 2.0.0-alpha.11 (2024-11-12)

- V2: Add Devcontainers (#538) ([b878421](https://github.com/xfiveco/generator-chisel/commit/b878421)), closes [#538](https://github.com/xfiveco/generator-chisel/issues/538)
- composer, wp-config, plugins list updates ([642f983](https://github.com/xfiveco/generator-chisel/commit/642f983))

## 2.0.0-alpha.10 (2024-10-31)

- add assets index ([fed4fd3](https://github.com/xfiveco/generator-chisel/commit/fed4fd3))
- CPTs, assets, blocks changes and fixes ([0014d9b](https://github.com/xfiveco/generator-chisel/commit/0014d9b))
- ignore assets index ([b951521](https://github.com/xfiveco/generator-chisel/commit/b951521))

## 2.0.0-alpha.9 (2024-10-18)

- fixes, adjustments, optimize ([f73f855](https://github.com/xfiveco/generator-chisel/commit/f73f855))

## 2.0.0-alpha.8 (2024-10-07)

- fixes ([4cdc3e1](https://github.com/xfiveco/generator-chisel/commit/4cdc3e1))
- Publish ([ad109c1](https://github.com/xfiveco/generator-chisel/commit/ad109c1))

## 2.0.0-alpha.7 (2024-10-07)

- update gitignore ([164b521](https://github.com/xfiveco/generator-chisel/commit/164b521))
- update gitignore, plugins list and buttons css ([e136434](https://github.com/xfiveco/generator-chisel/commit/e136434))

## 2.0.0-alpha.6 (2024-10-07)

- blocks, assets, css adjustments, breadcrumbs, bem fn ([b3460ce](https://github.com/xfiveco/generator-chisel/commit/b3460ce))
- page title, gravity forms, responsive image, slider fixes ([619789e](https://github.com/xfiveco/generator-chisel/commit/619789e))

## 2.0.0-alpha.5 (2024-09-27)

- bugs fixes, blocks mods, adjustments ([5a2b460](https://github.com/xfiveco/generator-chisel/commit/5a2b460))

## 2.0.0-alpha.4 (2024-09-16)

- adjust plugins ([bc2343a](https://github.com/xfiveco/generator-chisel/commit/bc2343a))
- bug fixes, phpcs and twigcs fixes ([118297b](https://github.com/xfiveco/generator-chisel/commit/118297b))
- remove lint staged (it is in coding standards) ([e51b4b6](https://github.com/xfiveco/generator-chisel/commit/e51b4b6))
- remove unnecessary gitignore ([f48e528](https://github.com/xfiveco/generator-chisel/commit/f48e528))
- scripts enqueueing fixes ([5a8badf](https://github.com/xfiveco/generator-chisel/commit/5a8badf))
- theme gitignore update ([9ef8d60](https://github.com/xfiveco/generator-chisel/commit/9ef8d60))
- twig cs adjustments ([84493cd](https://github.com/xfiveco/generator-chisel/commit/84493cd))

## 2.0.0-alpha.3 (2024-09-13)

- refactor, adjustments, css spliting, comments, 3rd party integration classes ([e1fe3cd](https://github.com/xfiveco/generator-chisel/commit/e1fe3cd))
- update blocks path, add action hooks ([e20d184](https://github.com/xfiveco/generator-chisel/commit/e20d184))

## 2.0.0-alpha.2 (2024-09-10)

- correct gitignore ([22542dc](https://github.com/xfiveco/generator-chisel/commit/22542dc))

## 2.0.0-alpha.1 (2024-09-10)

- adjust commands ([b289bd8](https://github.com/xfiveco/generator-chisel/commit/b289bd8))
- Cleanup coding standards, minor adjustments, install ACF automatically ([816eada](https://github.com/xfiveco/generator-chisel/commit/816eada))
- fix whitespace ([9d58dba](https://github.com/xfiveco/generator-chisel/commit/9d58dba))
- theme acf adjustments ([27016f7](https://github.com/xfiveco/generator-chisel/commit/27016f7))
- theme adjustments and bug fixes ([1253e18](https://github.com/xfiveco/generator-chisel/commit/1253e18))

## 2.0.0-alpha.0 (2024-09-08)

- acf block json custom arg to load css only ([0659521](https://github.com/xfiveco/generator-chisel/commit/0659521))
- add block creator ([ea0e956](https://github.com/xfiveco/generator-chisel/commit/ea0e956))
- Add Coding Standards, Minor Improvements ([cfcb017](https://github.com/xfiveco/generator-chisel/commit/cfcb017))
- add prettier override ([c86cf4d](https://github.com/xfiveco/generator-chisel/commit/c86cf4d))
- add styles indexing ([192b71d](https://github.com/xfiveco/generator-chisel/commit/192b71d))
- cleanup ([e78d5d4](https://github.com/xfiveco/generator-chisel/commit/e78d5d4))
- cleanup layout ([b0d5b5e](https://github.com/xfiveco/generator-chisel/commit/b0d5b5e))
- cleanup, working start and build ([0f82f3b](https://github.com/xfiveco/generator-chisel/commit/0f82f3b))
- composer json update ([81ac720](https://github.com/xfiveco/generator-chisel/commit/81ac720))
- create design styles ([a395fb5](https://github.com/xfiveco/generator-chisel/commit/a395fb5))
- fix dependencies ([9997915](https://github.com/xfiveco/generator-chisel/commit/9997915))
- fix package template ([eb476f4](https://github.com/xfiveco/generator-chisel/commit/eb476f4))
- Merge branch 'v2' of github.com:xfiveco/generator-chisel into v2 ([02bda4e](https://github.com/xfiveco/generator-chisel/commit/02bda4e))
- more cleanup, use default command ([e1fcf10](https://github.com/xfiveco/generator-chisel/commit/e1fcf10))
- move coding standards ([faecb0d](https://github.com/xfiveco/generator-chisel/commit/faecb0d))
- New chisel theme ([a05665b](https://github.com/xfiveco/generator-chisel/commit/a05665b))
- remove engines, cleanup ([d562e69](https://github.com/xfiveco/generator-chisel/commit/d562e69))
- remove wordpress plugin and move code to chisel scripts ([bb90260](https://github.com/xfiveco/generator-chisel/commit/bb90260))
- separate docs dependencies, cleanup ([d5cf033](https://github.com/xfiveco/generator-chisel/commit/d5cf033))
- update timber ([1f4d08c](https://github.com/xfiveco/generator-chisel/commit/1f4d08c))
- WiP ([802891c](https://github.com/xfiveco/generator-chisel/commit/802891c))
- working setup with composer ([abd16db](https://github.com/xfiveco/generator-chisel/commit/abd16db))
