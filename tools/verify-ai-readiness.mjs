import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const pass = [];
const fail = [];
const ok = (m) => pass.push(m);
const bad = (m) => fail.push(m);

function decode(s) {
  return s
    .replace(/<[^>]+>/g, ' ')
    .replace(/&nbsp;/g, ' ')
    .replace(/&amp;/g, '&')
    .replace(/&quot;/g, '"')
    .replace(/&#39;|&apos;|&rsquo;/g, "'")
    .replace(/\s+/g, ' ')
    .trim();
}
function visibleText(html) {
  return decode(html.replace(/<script[\s\S]*?<\/script>/gi, ' ').replace(/<style[\s\S]*?<\/style>/gi, ' '));
}
function read(p) {
  const full = path.join(root, p);
  if (!fs.existsSync(full)) { bad('missing file: ' + p); return ''; }
  return fs.readFileSync(full, 'utf8');
}

const robots = read('robots.txt');
for (const bot of ['OAI-SearchBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended']) {
  robots.includes('User-agent: ' + bot) ? ok('robots: ' + bot) : bad('robots: missing ' + bot);
}
robots.includes('Sitemap: https://www.msrtentmart.com/sitemap.xml') ? ok('robots: sitemap line') : bad('robots: sitemap line missing');

const faqHtml = read('faq/index.html');
const blocks = [...faqHtml.matchAll(/<script[^>]*application\/ld\+json[^>]*>([\s\S]*?)<\/script>/gi)].map((m) => m[1]);
let questions = [];
for (const block of blocks) {
  let data;
  try { data = JSON.parse(block); } catch { continue; }
  const nodes = Array.isArray(data) ? data : [data];
  for (const node of nodes) {
    const graph = node['@graph'] ? node['@graph'] : [node];
    for (const item of graph) {
      if (item['@type'] === 'FAQPage' && Array.isArray(item.mainEntity)) {
        for (const q of item.mainEntity) {
          questions.push({ q: String(q.name || '').trim(), a: String((q.acceptedAnswer && q.acceptedAnswer.text) || '').trim() });
        }
      }
    }
  }
}
questions.length === 11 ? ok('faq: 11 questions in JSON-LD') : bad('faq: JSON-LD has ' + questions.length + ' questions');

const faqVisible = visibleText(faqHtml);
let mismatch = 0;
for (const { q, a } of questions) {
  const qv = faqVisible.includes(decode(q));
  const av = faqVisible.includes(decode(a));
  if (!qv || !av) { mismatch++; bad('faq mismatch: ' + q.slice(0, 50) + ' (question visible: ' + qv + ', answer visible: ' + av + ')'); }
}
if (questions.length && mismatch === 0) ok('faq: every JSON-LD question and answer appears in the visible text');

const aboutVisible = visibleText(read('about/index.html'));
aboutVisible.includes('79 event decoration items across 7 collections') ? ok('about: 79 items / 7 collections in intro') : bad('about: intro numbers missing');
aboutVisible.includes('We reply within 1 day.') ? ok('about: reply time in How to Enquire') : bad('about: reply time missing');
aboutVisible.includes('since 2017') ? ok('about: since 2017') : bad('about: since 2017 missing');

const productsHtml = read('products/index.html');
const things = (productsHtml.match(/"@type"\s*:\s*"Thing"/g) || []).length;
const listItems = (productsHtml.match(/"@type"\s*:\s*"ListItem"/g) || []).length;
console.log('products page JSON-LD: ' + things + ' Thing entries, ' + listItems + ' ListItem entries (ListItem includes breadcrumbs)');
things === 79 ? ok('products: 79 product entries in the ItemList, matches About') : bad('products: ' + things + ' product entries, About says 79');

const sitemap = read('sitemap.xml');
for (const m of sitemap.matchAll(/<loc>([^<]+)<\/loc>\s*<lastmod>([^<]+)<\/lastmod>/g)) {
  console.log('sitemap: ' + m[1] + '  ' + m[2]);
}

console.log('');
for (const p of pass) console.log('PASS  ' + p);
for (const f of fail) console.log('FAIL  ' + f);
console.log('');
console.log('RESULT: ' + pass.length + ' passed, ' + fail.length + ' failed');
process.exit(fail.length ? 1 : 0);
