# Contributing to nova-report-generator

Thanks for taking the time to contribute! Bug reports, ideas and pull requests are all welcome.

## Branches

| Branch    | Purpose                                                           |
| --------- | ----------------------------------------------------------------- |
| `master`  | Stable releases. This is what users install. Do not target it.    |
| `develop` | Active development. **Open all pull requests against `develop`.** |

When `develop` is ready for a release, the maintainer merges it into `master` and tags a new version.

## Reporting bugs and requesting features

Please search the [existing issues](https://github.com/SalekurPolas/nova-report-generator/issues) first. For bugs, include the versions you use, the steps to reproduce, what you expected, and any error messages.

## Making a pull request

1. **Fork** the repository and clone your fork.
2. **Create a branch from `develop`** with a descriptive name (see below):

   ```bash
   git checkout develop
   git pull
   git checkout -b fix/short-description
   ```

3. **Make your change.** Keep each pull request focused on one fix or feature.
4. **Check that everything passes:**

   ```bash
   composer install
   composer validate && find src -name '*.php' -print0 | xargs -0 -n1 php -l
   ```

5. **Update the docs.** If you add or change behaviour or options, update `README.md` (including the default configuration if you add config options).
6. **Push and open a pull request against `develop`**, and fill in the pull request template.

### Branch names

Use `type/short-description` in lowercase, with words separated by hyphens:

| Prefix      | Use for                                  | Example                  |
| ----------- | ---------------------------------------- | ------------------------ |
| `feat/`     | New features or options                  | `feat/export-svg`        |
| `fix/`      | Bug fixes                                | `fix/missing-option`     |
| `docs/`     | Documentation only                       | `docs/usage-examples`    |
| `style/`    | Formatting, no behaviour change          | `style/indentation`      |
| `refactor/` | Code changes that don't change behaviour | `refactor/option-lookup` |
| `test/`     | Adding or improving tests                | `test/edge-cases`        |
| `chore/`    | Dependencies, CI, tooling                | `chore/update-deps`      |

### Commit messages

Commits follow [Conventional Commits](https://www.conventionalcommits.org/), using the same types as branch names:

```
feat: add an option to export as SVG
fix: handle a missing key without crashing
docs: add usage examples
```

Use the imperative mood ("add", not "added") and keep the subject line under about 72 characters.

## Code style

- Follow the existing style: 4-space indentation, braces on the same line.
- Rebuild the front-end assets (`npm run prod`) when you change `resources/js` or `resources/css`, and commit the updated `dist/` files.
- Test your change in a real Laravel Nova app if you can, and mention the Laravel, Nova and PHP versions in the pull request.
- New options should keep the current behaviour by default, so existing users aren't affected by an update.
