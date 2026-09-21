import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
const posts = JSON.parse(readFileSync('includes/blog-posts.json', 'utf8'));
const e = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const link = p => `blog-yazi.php?yazi=${p.slug}`;
const time = p => Math.max(1, Math.ceil(p.sections.flat().join(' ').split(/\s+/).length / 180));
const home = readFileSync('static/index.html', 'utf8');
function page(content, title, description) {
  const header = home.slice(0, home.indexOf('<main'))
    .replace(/<title>.*?<\/title>/, `<title>${e(title)} — Açıkhavada</title>`)
    .replace(/<meta name="description" content="[^"]*">/, `<meta name="description" content="${e(description)}">`)
    .replace(/<meta property="og:title" content="[^"]*">/, `<meta property="og:title" content="${e(title)} — Açıkhavada">`)
    .replace(/<meta property="og:description" content="[^"]*">/, `<meta property="og:description" content="${e(description)}">`)
    .replace('<body>', '<body class="blog-page-body">')
    .replace('href="blog.html"', 'href="blog.html" aria-current="page"');
  let result = header + content + '\n' + home.slice(home.indexOf('<footer'));
  posts.forEach(p => { result = result.replaceAll(link(p), `blog-${p.slug}.html`); });
  return result.replaceAll('href="blog.php', 'href="blog.html').replaceAll('href="iletisim.php', 'href="iletisim.html');
}
const featured = posts[0];
const categories = [...new Set(posts.map(p => p.category))];
const content = `<main id="main" class="blog-index">
<section class="blog-hero" id="top" data-header-tone="dark"><div class="blog-kicker"><span>AÇIKHAVADA / DÜŞÜNCE ALANI</span><span>ŞEHRİN İÇİNDEN NOTLAR ↙</span></div><div class="blog-hero-title"><h1>BLOG<span>.</span></h1><p>Şehre bakıyoruz.<br>Fikirleri konuşuyoruz.</p></div></section>
<section class="blog-feature" data-header-tone="dark" aria-label="Öne çıkan yazı"><a class="blog-feature-image" href="${link(featured)}" tabindex="-1" aria-hidden="true"><img src="${featured.image}" alt="" width="1280" height="720" fetchpriority="high"><span>ÖNE ÇIKAN / 01</span></a><div class="blog-feature-copy"><p class="blog-meta">${e(featured.category)} <span>${time(featured)} DK OKUMA</span></p><h2><a href="${link(featured)}">${e(featured.title)}</a></h2><p>${e(featured.summary)}</p><a class="blog-read" href="${link(featured)}">Yazıyı oku <span aria-hidden="true">↗</span></a></div></section>
<section class="blog-library" id="yazilar" data-header-tone="light" aria-labelledby="blog-library-title"><div class="blog-library-head"><h2 id="blog-library-title">Bakış açıları<span>.</span></h2><span id="blog-count" role="status" aria-live="polite">${posts.length} YAZI</span></div><div class="blog-tools"><div class="blog-filters" role="group" aria-label="Yazı kategorisi"><button type="button" data-blog-category="" aria-pressed="true">Tümü</button>${categories.map(c=>`<button type="button" data-blog-category="${e(c)}" aria-pressed="false">${e(c)}</button>`).join('')}</div><label class="blog-search"><span>Yazılarda ara</span><input type="search" id="blog-search" placeholder="Bir konu ara…" autocomplete="off"></label></div><div class="blog-list">${posts.map((p,i)=>`<article class="blog-story" data-category="${e(p.category)}" data-search="${e(p.title+' '+p.summary+' '+p.sections.flat().join(' '))}"><a class="blog-story-image" href="${link(p)}" tabindex="-1" aria-hidden="true"><img src="${p.image}" alt="" loading="lazy" width="1280" height="720"></a><div><p class="blog-meta">${e(p.category)} <span>${time(p)} DK OKUMA</span></p><h3><a href="${link(p)}">${e(p.title)}</a></h3><p class="blog-story-summary">${e(p.summary)}</p><a class="blog-read" href="${link(p)}">Yazıyı oku <span aria-hidden="true">↗</span></a></div><span class="blog-story-number" aria-hidden="true">0${i+1}</span></article>`).join('\n')}</div><div class="blog-empty" hidden><p>Bu aramada bir yazı bulamadık.</p><button type="button" id="blog-reset">Tüm yazıları göster ↗</button></div></section>
<section class="blog-outro" data-header-tone="dark"><p class="eyebrow">FİKİRDEN SOKAĞA.</p><a href="iletisim.php">Sıradaki hikâyeyi<br>birlikte yazalım<span>↗</span></a></section>
</main>`;
writeFileSync('includes/blog-content.html', content, 'utf8');
writeFileSync('static/blog.html', page(content, 'Blog', 'Şehir, yaratıcılık ve açıkhava üzerine Açıkhavada notları.'), 'utf8');
mkdirSync('includes/blog-articles', { recursive: true });
for (const [index, p] of posts.entries()) {
 const next = posts[(index + 1) % posts.length];
 const article = `<main id="main" class="blog-article"><header class="blog-article-heading" id="top" data-header-tone="dark"><a class="blog-back" href="blog.php#yazilar">← TÜM YAZILAR</a><p class="blog-meta">${e(p.category)} <span>${time(p)} DK OKUMA</span></p><h1>${e(p.title)}</h1><p class="blog-article-lead">${e(p.summary)}</p><p class="blog-byline">AÇIKHAVADA / EDİTORYAL</p></header><figure class="blog-article-visual" data-header-tone="dark"><img src="${p.image}" alt="${e(p.alt)}" width="1280" height="720"><figcaption>AÇIKHAVADA / GÖRSEL KONSEPT</figcaption></figure><div class="blog-reading" data-header-tone="light"><aside><p class="eyebrow">BU YAZIDA</p><nav aria-label="Yazı içindekiler">${p.sections.map((s,i)=>`<a href="#bolum-${i+1}">${e(s[0])}</a>`).join('')}</nav></aside><article>${p.sections.map((s,i)=>`<section id="bolum-${i+1}"><h2>${e(s[0])}</h2>${s.slice(1).map(t=>`<p>${e(t)}</p>`).join('')}</section>`).join('')}<a class="blog-read" href="blog.php#yazilar">Tüm yazılara dön <span>↗</span></a></article></div><section class="blog-next" data-header-tone="dark"><p class="eyebrow">SIRADAKİ YAZI / ${e(next.category)}</p><a href="${link(next)}">${e(next.title)} <span>↗</span></a></section></main>`;
 writeFileSync(`includes/blog-articles/${p.slug}.html`, article, 'utf8');
 writeFileSync(`static/blog-${p.slug}.html`, page(article, p.title, p.summary), 'utf8');
}
