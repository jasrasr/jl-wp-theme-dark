# JL Theme

A custom WordPress theme for Jason Lamb sites. Dark is the default. Choose Light under Appearance → Customize → Colors → Color palette. To add another palette, register its key in `jl_theme_palettes()` and override the shared CSS variables for that key in `style.css`.

- Website: https://jasonlamb.me
- GitHub repository for this theme: https://github.com/jasrasr/jl-wp-theme-dark
- Git Updater project: https://github.com/afragen/git-updater
- Git Updater website: https://git-updater.com/
- Changelog: `CHANGELOG.md`

## Update artwork

The root `assets/` folder contains `icon-128x128.png` and `icon-256x256.png` for Git Updater update notices and the View details window. The `screenshot.png` file remains the WordPress Themes screen preview.

## Design direction

This theme is intended to feel like Jason rather than a generic WordPress theme.

Core identity:

- Helping people with technology
- PowerShell notes and practical scripts
- GitHub-backed projects
- Fun projects with AI
- WordPress experiments
- Dark background with bright readable text
- Typewriter/terminal typography
- A small Comic Sans accent, because apparently we are choosing violence carefully

## Repository layout

```text
jl-wp-theme-dark/
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── single.php
├── page.php
├── archive.php
├── search.php
├── 404.php
├── sidebar.php
├── searchform.php
├── screenshot.png
├── README.md
├── assets/
│   ├── images/
│   │   └── jl-logo.png
│   └── js/
│       └── theme.js
└── template-parts/
    └── content-card.php
```

## Required WordPress/Git Updater header

The `style.css` theme header includes this line so Git Updater can identify the GitHub repository:

```css
GitHub Theme URI: https://github.com/jasrasr/jl-wp-theme-dark
Primary Branch: main
```

Git Updater expects a `GitHub Plugin URI` or `GitHub Theme URI` style header that points to the owner/repository URL.

## New website install - manual upload

Use this for the first install on a new site.

1. Download the latest theme ZIP from GitHub releases or from your local build.
2. In WordPress admin, go to:

```text
Appearance -> Themes -> Add New -> Upload Theme
```

3. Upload `jl-wp-theme-dark.zip`.
4. Click **Live Preview** first.
5. Confirm the homepage, post pages, pages, archives, search, categories, and tags look sane.
6. Activate the theme.
7. Assign menus under:

```text
Appearance -> Menus
```

8. Add widgets, if desired, under:

```text
Appearance -> Widgets
```

## New website install - SSH/Git method

Use this if the host gives you SSH access.

```bash
cd public_html/wp-content/themes
git clone https://github.com/jasrasr/jl-wp-theme-dark.git jl-wp-theme-dark
```

Then activate the theme from WordPress admin.

To update later through SSH:

```bash
cd public_html/wp-content/themes/jl-wp-theme-dark
git pull
```

## New website install - Git Updater method

1. Install Git Updater from the official project:

```text
https://github.com/afragen/git-updater
```

2. Activate Git Updater.
3. In WordPress admin, use Git Updater's install screen to install this theme from:

```text
https://github.com/jasrasr/jl-wp-theme-dark
```

4. Confirm the installed folder is:

```text
wp-content/themes/jl-wp-theme-dark
```

5. Preview the theme before activating.
6. Future theme updates should appear in the normal WordPress updates flow after you bump the version in `style.css` and push changes to GitHub.

## Recommended GitHub workflow

After the release workflow is merged into `main`, publish theme updates this way:

1. Make and review changes locally.
2. Bump the `Version:` value in `style.css` and update `CHANGELOG.md`.
3. Update this README if behavior or install steps changed.
4. Run relevant checks, commit, and push the changes to `main`.
5. Create and push a matching version tag. For example, after preparing version `1.0.13` in PowerShell:

```powershell
git add .
git commit -m "Prepare theme version 1.0.13"
git push
git tag v1.0.13
git push origin v1.0.13
```

Pushing a `v*` tag starts **Actions -> Build and publish theme release**. It checks that the tag matches the `style.css` version, builds `jl-wp-theme-dark.zip` with the required `jl-wp-theme-dark/style.css` path, and publishes a GitHub Release with generated notes and that ZIP attached. The theme ZIP excludes repository and development files. If the version check or packaging fails, no release is published. Do not reuse a published version number.

Review the release page and test the ZIP on the local WordPress site before production. JL WP Updater requires a stable release with the exact asset name `jl-wp-theme-dark.zip`.

## Updating in WordPress admin

After Git Updater is installed and this theme is connected to the GitHub repo, theme updates should appear in the normal WordPress update flow after you push a higher `Version:` in `style.css`.

Check either of these screens:

- `Dashboard -> Updates`
- `Appearance -> Themes`

If a new version does not appear, confirm the pushed `Version:` is higher than the installed version and that the theme header still includes:

```css
Theme URI: https://github.com/jasrasr/jl-wp-theme-dark
GitHub Theme URI: https://github.com/jasrasr/jl-wp-theme-dark
Primary Branch: main
```

## Follow-up checks

- Revisit Git Updater detection after cache refresh with live theme version `1.0.7` and repo version `1.0.8`.
- Confirm whether the update appears in `Dashboard -> Updates` and/or `Appearance -> Themes`.
- Test auto-update behavior only after manual update detection is confirmed working.

## New-site implementation checklist

Before activating on a new WordPress site:

- Confirm WordPress is current.
- Confirm PHP is compatible with your host and theme.
- Back up the site.
- Upload or install the theme.
- Preview before activating.
- Assign the primary menu.
- Confirm categories and tags display.
- Confirm search results work.
- Confirm single posts display featured images, excerpts, categories, and tags.
- Confirm the homepage still feels like Jason, not a beige theme with a flashlight.

## Safety notes

- Keep theme repos public only if you are comfortable with the source being public.
- Do not commit API keys, passwords, tokens, or local config files.
- Test theme updates before production activation.
- A bad theme update can break the public front end, so keep a known-good release tag.

## Suggested `.gitignore`

```gitignore
.env
.env.*
*.log
.DS_Store
Thumbs.db
node_modules/
vendor/
.codex/
```

Do not ignore `.agents/` if you use it for shared Codex/agent project instructions.

## Jason Lamb Links

- Website: https://jasonlamb.me
- GitHub Repository: https://github.com/jasrasr/jl-wp-theme-dark
- Git Updater: https://github.com/afragen/git-updater
