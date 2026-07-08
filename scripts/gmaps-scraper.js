/**
 * gmaps-scraper.js
 * Headless Google Maps scraper using Puppeteer.
 * Usage: node scripts/gmaps-scraper.js "hotel Semarang" [maxResults]
 * Output: JSON array to stdout
 */

import puppeteer from 'puppeteer';

// Helper: ganti page.waitForTimeout yang sudah deprecated di Puppeteer v21+
const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

const isBulk = process.argv[2] === '--bulk';
const isLight = process.argv.includes('--light');
let keywords = [];
let maxResults = 20;

if (isBulk) {
    try {
        keywords = JSON.parse(process.argv[3] || '[]');
    } catch (e) {
        process.stderr.write('ERROR: Invalid JSON for bulk keywords\n');
        process.exit(1);
    }
} else {
    const keyword = process.argv[2] || '';
    maxResults = parseInt(process.argv[3] || '20', 10);
    if (!keyword) {
        process.stderr.write('ERROR: keyword argument is required\n');
        process.exit(1);
    }
    keywords = [keyword];
}

(async () => {
    let browser;
    const results = [];

    const userAgents = [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
        'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
    ];
    const getRandomUserAgent = () => userAgents[Math.floor(Math.random() * userAgents.length)];

    try {
        browser = await puppeteer.launch({
            headless: true,
            args: [
                '--no-sandbox',
                '--disable-setuid-sandbox',
                '--disable-dev-shm-usage',
                '--disable-gpu',
                '--lang=id-ID,id'
            ]
        });

        const page = await browser.newPage();
        await page.setUserAgent(getRandomUserAgent());

        // Set Indonesian locale so phone numbers appear in local format
        await page.setExtraHTTPHeaders({ 'Accept-Language': 'id-ID,id;q=0.9' });
        await page.setViewport({ width: 1280, height: 800 });

    // Helper function to extract email from a website URL
    async function extractEmailFromWebsite(url) {
        if (!url) return null;
        let emailPage = null;
        try {
            // Clean up the URL: if it's a google redirect link, extract the 'q' parameter
            if (url.includes('google.com/url?')) {
                const match = url.match(/[?&]q=([^&]+)/);
                if (match) {
                    url = decodeURIComponent(match[1]);
                }
            }

            // Standardize URL protocol
            if (!url.startsWith('http://') && !url.startsWith('https://')) {
                url = 'https://' + url;
            }

            process.stderr.write(`INFO: Attempting to extract email from website: ${url}\n`);

            emailPage = await browser.newPage();
            // Emulate a standard browser user agent to avoid bot blocks
            await emailPage.setUserAgent(getRandomUserAgent());
            await emailPage.setViewport({ width: 1024, height: 768 });
            
            // Limit timeout to 8 seconds max to keep the scraper extremely fast
            await emailPage.goto(url, { waitUntil: 'domcontentloaded', timeout: 8000 });
            await sleep(1000); // Allow brief moment for client-side JS

            const html = await emailPage.content();
            
            // Robust regex to extract email patterns
            const emailRegex = /[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/g;
            const matches = html.match(emailRegex) || [];
            
            const filterEmails = (list) => {
                return list.filter(email => {
                    const lower = email.toLowerCase();
                    // Exclude images, media assets, sentry logs, templates, common fonts/icons
                    return !lower.endsWith('.png') && 
                           !lower.endsWith('.jpg') && 
                           !lower.endsWith('.jpeg') && 
                           !lower.endsWith('.gif') &&
                           !lower.endsWith('.svg') &&
                           !lower.endsWith('.webp') &&
                           !lower.endsWith('.css') &&
                           !lower.endsWith('.js') &&
                           !lower.includes('sentry') &&
                           !lower.includes('example.com') &&
                           !lower.includes('wix.com') &&
                           !lower.includes('bootstrap') &&
                           !lower.includes('jquery');
                });
            };

            let cleanEmails = filterEmails(matches);
            if (cleanEmails.length > 0) {
                // Remove duplicates
                const uniqueEmails = [...new Set(cleanEmails)];
                process.stderr.write(`INFO: Found email on homepage: ${uniqueEmails[0]}\n`);
                return uniqueEmails[0];
            }

            // If not found on homepage, search for common "contact" or "about" page links
            const contactUrl = await emailPage.evaluate(() => {
                const anchors = Array.from(document.querySelectorAll('a'));
                const contactKeywords = ['contact', 'hubungi', 'tentang', 'about', 'support', 'bantuan', 'alamat', 'info'];
                for (const a of anchors) {
                    const text = (a.innerText || '').toLowerCase();
                    const href = a.getAttribute('href') || '';
                    if (contactKeywords.some(kw => text.includes(kw) || href.toLowerCase().includes(kw))) {
                        return a.href;
                    }
                }
                return null;
            });

            if (contactUrl && contactUrl !== url) {
                process.stderr.write(`INFO: Navigating to contact page: ${contactUrl}\n`);
                await emailPage.goto(contactUrl, { waitUntil: 'domcontentloaded', timeout: 8000 });
                await sleep(1000);
                
                const contactHtml = await emailPage.content();
                const contactMatches = contactHtml.match(emailRegex) || [];
                const contactClean = filterEmails(contactMatches);
                if (contactClean.length > 0) {
                    const uniqueContact = [...new Set(contactClean)];
                    process.stderr.write(`INFO: Found email on contact page: ${uniqueContact[0]}\n`);
                    return uniqueContact[0];
                }
            }
        } catch (e) {
            process.stderr.write(`WARN: Failed to extract email from ${url}: ${e.message}\n`);
        } finally {
            if (emailPage) {
                await emailPage.close().catch(() => {});
            }
        }
        return null;
    }

    async function enrichDetailWithEmail(detail) {
        let email = null;
        if (detail.websiteUrl) {
            email = await extractEmailFromWebsite(detail.websiteUrl);
        } else if (detail.website) {
            email = await extractEmailFromWebsite(detail.website);
        }
        return email;
    }

    // Helper function to extract place details from the active page
    async function extractPlaceDetails(p) {
        return p.evaluate(() => {
            const getText = (selector) => {
                const el = document.querySelector(selector);
                return el ? el.innerText.trim() : null;
            };

            // Name: h1 tag
            const name = getText('h1.DUwDvf') || getText('h1') || null;

            // Phone: look for button with data-tooltip containing "Salin nomor telepon"
            // or aria-label containing phone pattern
            let phone = null;

            // Method 1: data-item-id starting with "phone:"
            const phoneBtn = document.querySelector('[data-item-id^="phone:"]');
            if (phoneBtn) {
                const match = (phoneBtn.getAttribute('data-item-id') || '').match(/phone:tel:(.+)/);
                if (match) phone = match[1];
            }

            // Method 2: aria-label on buttons containing phone pattern
            if (!phone) {
                const allBtns = document.querySelectorAll('button[aria-label]');
                for (const btn of allBtns) {
                    const label = btn.getAttribute('aria-label') || '';
                    if (/(\+62|0\d{2,3})[\s\-\d]{6,}/.test(label)) {
                        const match = label.match(/(\+62[\d\s\-]+|0\d[\d\s\-]+)/);
                        if (match) { phone = match[1]; break; }
                    }
                }
            }

            // Method 3: span text matching phone pattern
            if (!phone) {
                const spans = document.querySelectorAll('span.UsdlK, span[dir="ltr"]');
                for (const span of spans) {
                    const text = span.innerText || '';
                    if (/^(\+62|0\d{2,3})[\s\-\d]{6,}$/.test(text.trim())) {
                        phone = text.trim();
                        break;
                    }
                }
            }

            // Rating
            let rating = null;
            const ratingEl = document.querySelector('div.F7nice span[aria-hidden="true"]');
            if (ratingEl) rating = parseFloat(ratingEl.innerText.replace(',', '.')) || null;

            // Address
            let address = null;
            const addrBtn = document.querySelector('[data-item-id="address"]');
            if (addrBtn) address = addrBtn.querySelector('.rogA2c')?.innerText?.trim() || null;

            // Website
            let website = null;
            let websiteUrl = null;
            const webBtn = document.querySelector('[data-item-id^="authority"]');
            if (webBtn) {
                website = webBtn.querySelector('.rogA2c')?.innerText?.trim() || null;
                const anchor = webBtn.tagName === 'A' ? webBtn : webBtn.querySelector('a');
                if (anchor) {
                    websiteUrl = anchor.getAttribute('href') || null;
                }
            }

            // Coordinates from URL
            const urlMatch = window.location.href.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
            const lat = urlMatch ? parseFloat(urlMatch[1]) : null;
            const lng = urlMatch ? parseFloat(urlMatch[2]) : null;

            // Place ID from URL
            const placeIdMatch = window.location.href.match(/place\/[^/]+\/([^/]+)\//);
            const placeId = placeIdMatch ? 'gmaps_' + placeIdMatch[1] : 'gmaps_' + Date.now();

            return { name, phone, rating, address, website, websiteUrl, lat, lng, placeId };
        });
    }

    if (isBulk) {
        // Close the default page to save memory
        await page.close().catch(() => {});

        const concurrency = 5;
        
        // Split keywords into batches of size 'concurrency'
        for (let i = 0; i < keywords.length; i += concurrency) {
            const batch = keywords.slice(i, i + concurrency);
            
            await Promise.all(batch.map(async (kw) => {
                let pageInstance = null;
                try {
                    pageInstance = await browser.newPage();
                    await pageInstance.setUserAgent(getRandomUserAgent());
                    await pageInstance.setExtraHTTPHeaders({ 'Accept-Language': 'id-ID,id;q=0.9' });
                    await pageInstance.setViewport({ width: 1280, height: 800 });
                    
                    const searchUrl = `https://www.google.com/maps/search/${encodeURIComponent(kw)}`;
                    // Use domcontentloaded for incredibly fast load times
                    await pageInstance.goto(searchUrl, { waitUntil: 'domcontentloaded', timeout: 15000 });
                    
                    // Allow short sleep for JS rendering
                    await sleep(3000);

                    // Race between single result and list result
                    const isSingleResult = await Promise.race([
                        pageInstance.waitForSelector('div[role="feed"]', { timeout: 4000 }).then(() => false),
                        pageInstance.waitForSelector('h1.DUwDvf', { timeout: 4000 }).then(() => true)
                    ]).catch(() => null);

                    if (isSingleResult === true) {
                        const detail = await extractPlaceDetails(pageInstance);
                        if (detail.name) {
                            const email = await enrichDetailWithEmail(detail);
                            results.push({
                                name:        detail.name,
                                query_key:   kw,
                                phone:       detail.phone || null,
                                email:       email || null,
                                rating:      detail.rating || null,
                                source:      'gmaps',
                                address:     detail.address || '',
                                website:     detail.websiteUrl || detail.website || null,
                                latitude:    detail.lat,
                                longitude:   detail.lng,
                                place_id:    detail.placeId
                            });
                        }
                    } else if (isSingleResult === false) {
                        // Grab the first matching card link in feed
                        const firstPlaceLink = await pageInstance.$eval(
                            'div[role="feed"] > div > div > a[href*="/maps/place/"]',
                            el => el.href
                        ).catch(() => null);

                        if (firstPlaceLink) {
                            await pageInstance.goto(firstPlaceLink, { waitUntil: 'domcontentloaded', timeout: 12000 });
                            await sleep(3000); // Allow JS to render place details
                            const detail = await extractPlaceDetails(pageInstance);
                            if (detail.name) {
                                const email = await enrichDetailWithEmail(detail);
                                results.push({
                                    name:        detail.name,
                                    query_key:   kw,
                                    phone:       detail.phone || null,
                                    email:       email || null,
                                    rating:      detail.rating || null,
                                    source:      'gmaps',
                                    address:     detail.address || '',
                                    website:     detail.websiteUrl || detail.website || null,
                                    latitude:    detail.lat,
                                    longitude:   detail.lng,
                                    place_id:    detail.placeId
                                });
                            }
                        }
                    }
                } catch (err) {
                    process.stderr.write(`WARN: Failed to scrape bulk item "${kw}": ${err.message}\n`);
                } finally {
                    if (pageInstance) {
                        await pageInstance.close().catch(() => {});
                    }
                }
            }));
        }
    } else {
        // Mode Single standard (broad search like "hotel Semarang")
        const searchUrl = `https://www.google.com/maps/search/${encodeURIComponent(keywords[0])}`;
        await page.goto(searchUrl, { waitUntil: 'domcontentloaded', timeout: 20000 });
        await sleep(3000); // Allow JS to render Google Maps UI

        try {
            const isSingleResult = await Promise.race([
                page.waitForSelector('div[role="feed"]', { timeout: 15000 }).then(() => false),
                page.waitForSelector('h1.DUwDvf', { timeout: 15000 }).then(() => true)
            ]);

            if (isSingleResult) {
                // Direct Match: Extract immediately from active page
                const detail = await extractPlaceDetails(page);
                if (detail.name) {
                    const email = await enrichDetailWithEmail(detail);
                    results.push({
                        name:        detail.name,
                        phone:       detail.phone || null,
                        email:       email || null,
                        rating:      detail.rating || null,
                        source:      'gmaps',
                        address:     detail.address || '',
                        website:     detail.websiteUrl || detail.website || null,
                        latitude:    detail.lat,
                        longitude:   detail.lng,
                        place_id:    detail.placeId
                    });
                }
            } else {
                // List Match: Scroll and loop through the list items
                let prevCount = 0;
                for (let i = 0; i < 10; i++) {
                    // Scroll inside the feed panel
                    await page.evaluate(() => {
                        const feed = document.querySelector('div[role="feed"]');
                        if (feed) feed.scrollBy(0, 2000);
                    });
                    await sleep(1500);

                    const currentItems = await page.$$('div[role="feed"] > div > div > a');
                    if (currentItems.length >= maxResults || currentItems.length === prevCount) break;
                    prevCount = currentItems.length;
                }
                if (isLight) {
                    const lightItems = await page.$$eval('div[role="feed"] > div > div', (nodes, max) => {
                        return nodes.map(n => {
                            const a = n.querySelector('a');
                            if (!a || !a.getAttribute('aria-label')) return null;
                            const name = a.getAttribute('aria-label');
                            const text = n.innerText.replace(/\n/g, ' | ');
                            const phoneMatch = text.match(/(?:\+62|0)\s*\d{2,4}[-\s]*\d{3,4}[-\s]*\d{3,5}/);
                            const phone = phoneMatch ? phoneMatch[0].replace(/[-\s]/g, '') : null;
                            const ratingMatch = text.match(/\|\s*(\d\.\d)\s*\|/);
                            const rating = ratingMatch ? parseFloat(ratingMatch[1]) : null;
                            const addressMatch = text.match(/·\s*([^\|]+)\|/);
                            let address = addressMatch ? addressMatch[1].trim() : '';
                            if (address.includes('·')) address = address.split('·').pop().trim();
                            return {
                                name: name,
                                phone: phone,
                                email: null,
                                rating: rating,
                                source: 'gmaps',
                                address: address,
                                website: null,
                                place_id: 'gmaps_light_' + Date.now() + Math.floor(Math.random()*1000)
                            };
                        }).filter(x => x !== null).slice(0, max);
                    }, maxResults);
                    results.push(...lightItems);
                } else {
                    // Get all place links
                    const placeLinks = await page.$$eval(
                        'div[role="feed"] > div > div > a[href*="/maps/place/"]',
                        (links, max) => links.slice(0, max).map(a => a.href),
                        maxResults
                    );

                    // Visit each place and extract details
                    for (const link of placeLinks) {
                        try {
                            await page.goto(link, { waitUntil: 'domcontentloaded', timeout: 15000 });
                            await sleep(3000); // Allow JS to render place details

                            const detail = await extractPlaceDetails(page);
                            if (detail.name) {
                                const email = await enrichDetailWithEmail(detail);
                                results.push({
                                    name:        detail.name,
                                    phone:       detail.phone || null,
                                    email:       email || null,
                                    rating:      detail.rating || null,
                                    source:      'gmaps',
                                    address:     detail.address || '',
                                    website:     detail.websiteUrl || detail.website || null,
                                    latitude:    detail.lat,
                                    longitude:   detail.lng,
                                    place_id:    detail.placeId
                                });
                            }
                        } catch (err) {
                            process.stderr.write(`WARN: Failed to scrape ${link}: ${err.message}\n`);
                        }
                    }
                }
            }
        } catch (err) {
            process.stderr.write(`ERROR: ${err.message}\n`);
        }
    }
} catch (err) {
    process.stderr.write(`ERROR: ${err.message}\n`);
} finally {
    if (browser) {
        await browser.close().catch(() => {});
    }
    // Output as JSON to stdout for Laravel to read
    process.stdout.write(JSON.stringify(results));
    process.exit(0);
}
})();
