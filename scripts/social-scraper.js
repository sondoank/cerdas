/**
 * social-scraper.js
 * Headless social media link extractor using Puppeteer.
 * Usage: node scripts/social-scraper.js "http://example.com"
 * Output: JSON object to stdout
 */

import puppeteer from 'puppeteer';

const url = process.argv[2];
if (!url) {
    process.stderr.write('ERROR: URL argument is required\n');
    process.exit(1);
}

const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

(async () => {
    const browser = await puppeteer.launch({
        headless: true,
        args: [
            '--no-sandbox',
            '--disable-setuid-sandbox',
            '--disable-dev-shm-usage',
            '--disable-gpu'
        ]
    });

    const page = await browser.newPage();
    await page.setUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
    await page.setViewport({ width: 1024, height: 768 });

    const results = {
        instagram: null,
        facebook: null,
        tiktok: null
    };

    try {
        // Standardize URL protocol
        let targetUrl = url;
        if (!targetUrl.startsWith('http://') && !targetUrl.startsWith('https://')) {
            targetUrl = 'https://' + targetUrl;
        }

        await page.goto(targetUrl, { waitUntil: 'domcontentloaded', timeout: 12000 });
        await sleep(1500); // Allow brief moment for client-side JS rendering

        // Extract all absolute/relative href links
        const hrefs = await page.evaluate(() => {
            return Array.from(document.querySelectorAll('a[href]')).map(a => a.href);
        });

        for (const rawUrl of hrefs) {
            if (!rawUrl) continue;
            let lowerUrl = rawUrl.toLowerCase();

            // Instagram
            if (lowerUrl.includes('instagram.com') && !results.instagram) {
                if (!/instagram\.com\/(developer|about|directory|explore|press|legal|terms|privacy)\b/i.test(lowerUrl)) {
                    results.instagram = rawUrl;
                }
            }

            // Facebook
            if ((lowerUrl.includes('facebook.com') || lowerUrl.includes('fb.com')) && !results.facebook) {
                if (!/facebook\.com\/(sharer|pages|groups|policies|about|privacy|business|legal)\b/i.test(lowerUrl)) {
                    results.facebook = rawUrl;
                }
            }

            // TikTok
            if (lowerUrl.includes('tiktok.com') && !results.tiktok) {
                if (!/tiktok\.com\/(about|legal|privacy|terms)\b/i.test(lowerUrl)) {
                    results.tiktok = rawUrl;
                }
            }
        }

        // Clean up paths (remove query parameters like ?igsh=... and trailing slashes)
        for (const key of ['instagram', 'facebook', 'tiktok']) {
            if (results[key]) {
                results[key] = results[key].replace(/\?.*/, '');
                results[key] = results[key].replace(/\/+$/, '');
            }
        }

    } catch (e) {
        process.stderr.write(`WARN: Social crawl failed for ${url}: ${e.message}\n`);
    } finally {
        await page.close().catch(() => {});
        await browser.close().catch(() => {});
    }

    process.stdout.write(JSON.stringify(results));
    process.exit(0);
})();
