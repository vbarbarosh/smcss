const assert = require('assert');
const fs_path_join = require('@vbarbarosh/node-helpers/src/fs_path_join');
const fs_read_utf8 = require('@vbarbarosh/node-helpers/src/fs_read_utf8');
const fs_readdir = require('@vbarbarosh/node-helpers/src/fs_readdir');
const sass = require('sass');

const root = fs_path_join(__dirname, '..');
const dir = fs_path_join(root, 'src', 'docs', 'reference');

describe('reference', function () {

    it('the contents has a link for every section', async function () {
        const index = await fs_read_utf8(fs_path_join(dir, 'index.php'));
        const links = Array.from(index.matchAll(/<a href="#([\w-]+)"/g), v => v[1]);
        const files = Array.from(index.matchAll(/include '([\w-]+\.php)'/g), v => v[1]);
        const pages = await Promise.all(files.map(v => fs_read_utf8(fs_path_join(dir, v))));
        const headings = Array.from(pages.join('').matchAll(/<h3 id="([\w-]+)"/g), v => v[1]);
        assert.deepStrictEqual(links, headings);
    });

    it('has a row for every class', async function () {
        const names = await reference_names();
        const known = new RegExp(`^(${names.map(v => v.replace(/[NDAB]\b/g, '\\d+[npm]?')).join('|')})$`);
        const css = await fs_read_utf8(fs_path_join(root, 'dist', 'sm.css'));
        const classes = Array.from(new Set(css.match(/\.[a-z][\w-]*/g)), v => v.slice(1));
        const missing = classes.filter(v => !known.test(v));
        // colN is told in the row of gridN; hov-* is not finished yet, see demos/sm.sass
        assert.deepStrictEqual(missing.filter(v => !/^(col\d+|hov-[uos])$/.test(v)), []);
    });

    it('has no row the parser does not know', async function () {
        this.timeout(30000);
        const names = await reference_names();
        const tokens = names.map(v => v.replace(/[NDAB]\b/g, '5'));
        sass.compileString(`@use "index" as *; @include smx('${tokens.join(' ')}');`, {loadPaths: [root]});
    });

});

// The names in the first column: `flex-row`, `mtN`, `expand-A-B`
async function reference_names()
{
    const files = await fs_readdir(dir);
    const pages = await Promise.all(files.map(v => fs_read_utf8(fs_path_join(dir, v))));
    const names = pages.join('').matchAll(/<tr><th>((?:(?!<\/?th>).)+)<\/th>(?!<th>)/g);
    return Array.from(names, v => v[1].replace(/<[^>]*>/g, ''));
}
