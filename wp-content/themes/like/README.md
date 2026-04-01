# Like Theme — Build Setup

## Requirements
- Node via nvm (v24, see `.nvmrc`)
- Docker running WordPress on `localhost:8081`

## First time setup

```bash
nvm use           # picks Node 24 from .nvmrc
npm install
```

## Development

```bash
npm run watch     # compile + watch for changes (manual browser refresh)
npm run dev       # compile + watch + auto browser reload via BrowserSync
```

BrowserSync proxies `localhost:8081` → opens at `localhost:3000`

## Production

```bash
npm run build     # minified output → dist/
```

## Lint & Format

```bash
npm run lint      # ESLint + Stylelint
npm run format    # Prettier
```

## Folder structure

```
like/
├── src/
│   ├── js/
│   │   ├── app.js              ← JS entry point
│   │   └── modules/            ← JS modules
│   ├── scss/
│   │   ├── app.scss            ← SCSS entry point
│   │   ├── base/
│   │   │   ├── _variables.scss
│   │   │   ├── _mixins.scss
│   │   │   └── _reset.scss
│   │   └── components/
│   │       └── _components.scss
│   └── css/
│       └── vendor.css          ← third-party CSS
├── dist/                       ← compiled output (gitignored)
│   ├── css/
│   └── js/
├── vite.config.js
├── package.json
├── .nvmrc
└── .gitignore
```
