const base = 'http://localhost:3000';
const seen = new Set();

async function fetchHtml(path) {
  const response = await fetch(base + path);
  return response.ok ? response.text() : '';
}

function extractLinks(html) {
  return [...html.matchAll(/href="([^"]+)"/g)]
    .map((match) => match[1])
    .filter((href) => href.startsWith('/') && !href.startsWith('/_next'))
    .map((href) => href.split('#')[0])
    .filter(Boolean);
}

function cleanText(value) {
  return value
    .replace(/<script[\s\S]*?<\/script>/g, ' ')
    .replace(/<style[\s\S]*?<\/style>/g, ' ')
    .replace(/<svg[\s\S]*?<\/svg>/g, ' ')
    .replace(/<[^>]+>/g, '\n')
    .replace(/&nbsp;/g, ' ')
    .replace(/&amp;/g, '&')
    .replace(/\s+/g, ' ')
    .trim();
}

function titleOf(html) {
  return html.match(/<title>(.*?)<\/title>/)?.[1]?.trim() || '';
}

function imagesOf(html) {
  return [...html.matchAll(/<img\b[^>]*>/g)].map((match) => {
    const tag = match[0];
    return {
      src: tag.match(/\bsrc="([^"]+)"/)?.[1] || '',
      alt: tag.match(/\balt="([^"]*)"/)?.[1] || '',
    };
  }).filter((image) => image.src);
}

const queue = ['/'];
const pages = [];

for (let index = 0; index < queue.length; index += 1) {
  const path = queue[index];
  if (seen.has(path)) {
    continue;
  }

  seen.add(path);
  const html = await fetchHtml(path);
  if (!html) {
    continue;
  }

  for (const link of extractLinks(html)) {
    if (!seen.has(link) && !queue.includes(link)) {
      queue.push(link);
    }
  }

  pages.push({
    path,
    slug: path === '/' ? 'home' : path.replace(/^\/+/, '').replace(/\/+$/, '').replace(/\//g, '-'),
    title: titleOf(html),
    text: cleanText(html).slice(0, 12000),
    images: imagesOf(html),
    links: [...new Set(extractLinks(html))],
  });
}

console.log(JSON.stringify(pages, null, 2));
