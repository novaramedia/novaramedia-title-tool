Novara Media Title Tool
-----------------------

A WordPress plugin that applies Novara headline capitalisation to the title field of a post as it is typed.

The rules are not in this plugin. They come from [nm-title-style](https://github.com/novaramedia/nm-title-style), a shared module that the style guide site also uses, so the website and every other tool give the same result. The built file is copied into `vendor/`.

To take a new version of the rules:

```sh
bin/update-title-style.sh v0.1.0
```

then set `NM_TITLE_STYLE_VERSION` in `novaramedia-title-tool.php` to the same version.

The plugin acts on the classic editor's title field (`#title`). It does nothing in the block editor.

## Changelog

### 0.2.0

- Capitalisation now comes from nm-title-style 0.1.0 instead of a 2017 port of the npm package `ap-style-title-case`. Changes editors will see: the first word after a colon or full stop is capitalised; `as`, `if`, `off`, `per`, `via` and `vs` are lowercase; a small word with punctuation attached stays lowercase (`Not to,`); each part of a hyphenated word is capitalised (`Mid-Terms`); a word that starts with a quotation mark is capitalised
- The title field is no longer rewritten when nothing changes
- Script handles renamed (they were copied from another plugin)

### 0.1.0

- Initial version
