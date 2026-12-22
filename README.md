A way to organize and write CSS https://smcss.vbarbarosh.com

![](img/cover.png)

    <div class="abs-f ma hsplit w800 h200 bs10 rainbow">
        <div class="w200"></div>
        <div class="fluid"></div>
        <div class="w200"></div>
    </div>

A small set of utility classes for prototyping layouts. Each class does one
thing, so the class list reads as a description of the element: the snippet
above is an 800×200 box centered on the screen, split horizontally into two
200px columns and a fluid middle.

## Installation

    $ npm i @vbarbarosh/smcss

## Using from browser

    <link href="https://unpkg.com/@vbarbarosh/smcss@2.0.1/dist/reset.css" rel="stylesheet" />
    <link href="https://unpkg.com/@vbarbarosh/smcss@2.0.1/dist/sm.css" rel="stylesheet" />

A minified build is available as
[dist/sm.min.css](https://unpkg.com/@vbarbarosh/smcss@2.0.1/dist/sm.min.css).

## Using from sass

Requires dart-sass 1.33 or newer. The public API is `sm()` (apply tokens to
the current selector) and `smx()` (emit classes).

    // standalone sass >= 1.71: sass --pkg-importer=node
    @use 'pkg:@vbarbarosh/smcss' as *; // exports only sm() and smx()
    .card { @include sm('w200 p10 bbox'); }

    // vite / webpack sass-loader resolve the package name directly
    @use '@vbarbarosh/smcss' as *; // exports only sm() and smx()

    // legacy @import still works, until Dart Sass 3.0 removes it
    @import '@vbarbarosh/smcss';
    .card { @include sm('w200 p10 bbox'); }

## Examples

### Numbers

A size is a number of pixels. A letter after it changes that: `p` is percent,
`m` is tenths of an em, `n` is minus. Zero takes no letter.

    w200     width: 200px
    w50p     width: 50%
    lh15m    line-height: 1.5em
    mt10n    margin-top: -10px

The ready sheet has the numbers listed in [demos/sm.sass](demos/sm.sass);
`sm()` takes any number.

### Splitting space

`hsplit` and `vsplit` split a container horizontally or vertically (but not
both). Children are inflexible by default: they keep their `wN`/`hN` size,
and `fluid` takes whatever is left. A classic app shell:

    <body class="abs-f vsplit">
        <div class="h50">header</div>
        <div class="fluid hsplit">
            <div class="w200 oa">sidebar</div>
            <div class="fluid oa">content</div>
        </div>
        <div class="h50">footer</div>
    </body>

### Distributing space among children

Margin groups set the gap between immediate children — no margin after the
last one. `mgN` is for blocks (margin-bottom), `miN` is for inline rows
(margin-right).

    <ul class="mg10">
        <li>first</li>
        <li>second</li>
        <li>third</li>
    </ul>

    <div class="flex-row mi10">
        <button>Save</button>
        <button>Cancel</button>
    </div>

A flex or grid container can use `gapN` instead — the CSS `gap` property,
which also spaces wrapped rows.

    <div class="flex-row flex-wrap gap10">
        <button>Save</button>
        <button>Cancel</button>
    </div>

### Centering

    <!-- center a fixed-size box inside the nearest positioned ancestor -->
    <div class="abs-f ma w400 h300">modal</div>

    <!-- center children of a flex row; also: cl, cr, ct, cb, tl, tr, bl, br -->
    <div class="w300 h100 flex-row-c">...</div>

### Placing one point on another

    <!-- one point, the same of both: a button in the top right corner -->
    <div class="rel">
        <button class="abs-tr">×</button>
    </div>

    <!-- two points, the element's, then the parent's: a menu under its button -->
    <div class="rel">
        <button>Menu</button>
        <div class="abs-tl-bl">...</div>
    </div>

The points are `tl ct tr`, `cl c cr` and `bl cb br`. The same point is never
written twice: `abs-cb`, not `abs-cb-cb`. `fix-*` does the same in the window.

### Truncating text

    <div class="w200 ellipsis">one line, then …</div>
    <div class="w200 ellipsis2">at most two lines, then …</div>
    <div class="w200 ellipsis3">at most three lines, then …</div>

## More

* [Concepts](https://smcss.vbarbarosh.com/concepts) — container, margin group, hsplit
* [Reference](https://smcss.vbarbarosh.com/reference) — every class with its CSS
* [Demos](https://smcss.vbarbarosh.com/demos) — live pages, also in the [demos](demos) directory of this repo

## Development

    $ bin/configure   # npm install
    $ bin/test        # mocha test suite
    $ bin/build       # rebuild dist/ and demos/demo.css
    $ bin/update-docs # regenerate docs/ (requires php)
    $ bin/release     # major|minor|patch — bump, rebuild, tag; CI tests and publishes the tag

## Interesting Projects

* [TACHYONS - Functional CSS for humans](https://github.com/tachyons-css/tachyons/)
* [Easy Toggle State](https://twikito.github.io/easy-toggle-state)
* [Responsive Font Sizes](https://github.com/MartijnCuppens/rfs)
* [Tailwind CSS](https://github.com/tailwindcss/tailwindcss)
* [PaperCSS - The less formal CSS framework, with a quick and easy integration](https://github.com/papercss/papercss)
* [Construct.css - Focus on the content and structure of your HTML](https://github.com/t7/construct.css/)
* [rscss - Reasonable System for CSS Stylesheet Structure](https://github.com/rstacruz/rscss)

## Links

* [CSS only Responsive Tables](https://codepen.io/dbushell/pen/wGaamR)

## License

[MIT](LICENSE)
