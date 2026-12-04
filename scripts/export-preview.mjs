import { mkdir, readdir, unlink, writeFile } from 'node:fs/promises';

const source = new URL(process.argv[2] ?? 'http://localhost/ict-ecommerce-groupX/');
if (!['localhost', '127.0.0.1', '[::1]'].includes(source.hostname) || source.protocol !== 'http:') {
    throw new Error('Export from the local XAMPP storefront.');
}
if (!source.pathname.endsWith('/')) source.pathname += '/';

const directory = new URL('../preview/', import.meta.url);
const pages = ['index', 'shop', 'about', 'blog', 'contact'];

async function readPage(path) {
    const response = await fetch(new URL(path, source), { redirect: 'error' });
    const html = await response.text();
    if (!response.ok || !html.startsWith('<!doctype html>') || !html.includes('</html>')) {
        throw new Error(`XAMPP did not render ${path}. Check that Apache and MySQL are running.`);
    }

    // The public preview has no sign-in or server-side forms.
    return html.replace(/^ *<a class="(?:mobile-account|account-link)"[^>]*>[\s\S]*?<\/a>\r?\n/gm, '');
}

function previewLinks(html) {
    return html.replace(/\b(href|src|action)="([^"]+)"/g, (attribute, name, value) => {
        if (value.startsWith('#')) return attribute;
        const url = new URL(value.replaceAll('&amp;', '&'), source);
        if (url.origin !== source.origin) return attribute;

        const path = url.pathname.startsWith(source.pathname)
            ? url.pathname.slice(source.pathname.length)
            : url.pathname.slice(1);
        if (path === 'blog.php' && url.searchParams.has('id')) {
            return `${name}="/journal-${url.searchParams.get('id')}.html"`;
        }
        return `${name}="/${path.replace(/\.php$/, '.html')}${url.search.replaceAll('&', '&amp;')}${url.hash}"`;
    });
}

const filters = `<script>
    const params = new URLSearchParams(window.location.search);
    const filters = document.querySelector('[data-shop-filters]');
    filters.elements.q.value = (params.get('q') || '').slice(0, 80);
    for (const name of ['category', 'sort']) {
        const select = filters.elements[name];
        if ([...select.options].some(option => option.value === params.get(name))) {
            select.value = params.get(name);
        }
    }
</script>`;

const checkout = `<main id="main">
    <header class="container page-head">
        <p class="eyebrow">Checkout</p>
        <h1>Almost cuddle time.</h1>
        <p>You can try the shopping cart here. Placing orders is available in the XAMPP version of the shop.</p>
        <a class="button primary" href="/shop.html#cart">Back to your cart</a>
    </header>
</main>`;

const exported = new Map();
for (const page of pages) exported.set(page, await readPage(`${page}.php`));

const postIds = new Set(Array.from(exported.get('blog').matchAll(/href="[^"\n]*blog\.php\?id=(\d+)"/g), match => match[1]));
if (!exported.get('shop').includes('data-shop-product') || !postIds.size) {
    throw new Error('Import the class database before exporting the catalog and Journal.');
}
for (const id of postIds) exported.set(`journal-${id}`, await readPage(`blog.php?id=${id}`));

exported.set('shop', exported.get('shop').replace('</body>', `${filters}\n</body>`));
exported.set('contact', exported.get('contact').replace(/<form class="panel form-panel"[^>]*>([\s\S]*?)<\/form>/, (_, content) => {
    const fields = content.replace(/<input type="hidden"[^>]*>/g, '')
        .replace(/<(input|textarea|button)\b/g, '<$1 disabled');
    return `<section class="panel form-panel">
        <p class="muted">Sending messages is available in the XAMPP version of the shop.</p>${fields}</section>`;
}));
exported.set('checkout', exported.get('index')
    .replace(/<title>[^<]*<\/title>/, '<title>Checkout | Mochi &amp; Mittens</title>')
    .replace(' aria-current="page"', '')
    .replace(/<main id="main">[\s\S]*?<\/main>/, checkout));

for (const [page, html] of exported) {
    const preview = previewLinks(html);
    if (/<\?php|type="hidden"|method="post"|\/login\.html/.test(preview)) {
        throw new Error(`Unexpected server-side markup on ${page}.`);
    }
    exported.set(page, preview);
}

await mkdir(directory, { recursive: true });
for (const [page, html] of exported) {
    const formatted = html.replaceAll('\r\n', '\n').replace(/[ \t]+$/gm, '');
    await writeFile(new URL(`${page}.html`, directory), formatted);
}
for (const filename of await readdir(directory)) {
    if (/^journal-\d+\.html$/.test(filename) && !exported.has(filename.slice(0, -5))) {
        await unlink(new URL(filename, directory));
    }
}
console.log(`Exported ${exported.size} public storefront pages.`);
