import puppeteer from 'puppeteer';

const sleep = ms => new Promise(r => setTimeout(r, ms));

(async () => {
    const browser = await puppeteer.launch({
        headless: true,
        args: ['--no-sandbox','--disable-setuid-sandbox','--disable-dev-shm-usage']
    });
    const page = await browser.newPage();
    const query = 'service AC semarang';
    console.log("Navigating to: " + `https://www.google.com/maps/search/${encodeURIComponent(query)}`);
    await page.goto(`https://www.google.com/maps/search/${encodeURIComponent(query)}`, { waitUntil: 'domcontentloaded', timeout: 20000 });
    await sleep(3000);

    const items = await page.$$eval('div[role="feed"] > div > div', nodes => {
        return nodes.map(n => {
            const a = n.querySelector('a');
            return {
                name: a ? a.getAttribute('aria-label') : null,
                href: a ? a.href : null,
                text: n.innerText.replace(/\n/g, ' | ')
            };
        }).filter(x => x.name || x.href);
    });

    console.log(JSON.stringify(items, null, 2));
    await browser.close();
})();
