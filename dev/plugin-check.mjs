// Runs the official Plugin Check (wordpress.org/plugins/plugin-check) on this plugin inside
// WordPress Playground and prints every error and warning. Exit code 1 when there are errors.
// Checks the release folder (run dev/dist.sh first), so dev files and node_modules are not scanned.
import { spawn } from 'node:child_process';
import { chromium } from 'playwright-core';

const PORT = Number(process.env.PORT || 9401);
const SITE = `http://127.0.0.1:${PORT}`;
const cwd = new URL('..', import.meta.url).pathname;
const server = spawn(
  'npx',
  ['-y', '@wp-playground/cli@3.1.62', 'server', `--port=${PORT}`, '--php=8.3', '--workers=1',
    `--mount=${cwd}dist/vitrolet-mini-shop-for-telegram:/wordpress/wp-content/plugins/vitrolet-mini-shop-for-telegram`, '--blueprint=dev/blueprint-plugin-check.json'],
  { cwd, stdio: ['ignore', 'pipe', 'inherit'], detached: true },
);
await new Promise((resolve, reject) => {
  server.stdout.on('data', (d) => /Ready!/.test(String(d)) && resolve());
  server.on('exit', (code) => reject(new Error(`playground exited with ${code}`)));
});

let errors = 0;
const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || '/usr/bin/google-chrome', args: ['--no-sandbox'] });
try {
  const page = await browser.newPage();
  page.setDefaultTimeout(300000);
  await page.goto(`${SITE}/wp-admin/tools.php?page=plugin-check`);
  // WooCommerce may still bounce the first admin visit to its setup wizard: ask again once.
  if (!page.url().includes('page=plugin-check')) await page.goto(`${SITE}/wp-admin/tools.php?page=plugin-check`);
  if (!(await page.$('#plugin-check__plugins-dropdown'))) {
    throw new Error(`Plugin Check page did not load:\n${(await page.innerText('body')).slice(0, 1500)}`);
  }
  await page.selectOption('#plugin-check__plugins-dropdown', 'vitrolet-mini-shop-for-telegram/vitrolet-mini-shop-for-telegram.php');
  // Tick every check category, not only the default ones.
  for (const box of await page.$$('input[name="categories"]')) await box.check();
  await page.click('#plugin-check__submit');
  // The button is disabled while the checks run; the summary line appears when all of them are done.
  await page.waitForFunction(() => {
    const done = /\bfound\./i.test(document.querySelector('#plugin-check__results')?.innerText || '');
    return done && !document.querySelector('#plugin-check__submit').disabled;
  }, null, { timeout: 300000 });
  const rows = await page.$$eval('#plugin-check__results table tbody tr', (trs) => trs.map((tr) => [...tr.querySelectorAll('td')].map((td) => td.innerText.trim())));
  const files = await page.$$eval('#plugin-check__results h4', (hs) => hs.map((h) => h.innerText));
  console.log('files:', files.join(', '));
  for (const r of rows) {
    if (r.some((c) => c === 'ERROR')) errors++;
    console.log(r.join(' | '));
  }
  console.log((await page.textContent('#plugin-check__results')).trim().slice(0, 500));
} finally {
  await browser.close();
  process.kill(-server.pid);
}
console.log(`\nPlugin Check: ${errors} error(s)`);
process.exit(errors ? 1 : 0);
