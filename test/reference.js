const assert = require('assert');
const fs_path_join = require('@vbarbarosh/node-helpers/src/fs_path_join');
const fs_read_utf8 = require('@vbarbarosh/node-helpers/src/fs_read_utf8');

const dir = fs_path_join(__dirname, '..', 'src', 'docs', 'reference');

describe('reference', function () {

    it('the contents has a link for every section', async function () {
        const index = await fs_read_utf8(fs_path_join(dir, 'index.php'));
        const links = Array.from(index.matchAll(/<a href="#([\w-]+)"/g), v => v[1]);
        const files = Array.from(index.matchAll(/include '([\w-]+\.php)'/g), v => v[1]);
        const pages = await Promise.all(files.map(v => fs_read_utf8(fs_path_join(dir, v))));
        const headings = Array.from(pages.join('').matchAll(/<h3 id="([\w-]+)"/g), v => v[1]);
        assert.deepStrictEqual(links, headings);
    });

});
