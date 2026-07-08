const puppeteer = require('puppeteer');
(async () => {
  const browser = await puppeteer.launch({ args: ['--no-sandbox', '--disable-setuid-sandbox'] });
  const page = await browser.newPage();
  page.on('console', msg => console.log('BROWSER CONSOLE:', msg.text()));
  page.on('pageerror', error => console.log('BROWSER ERROR:', error.message));
  
  // Set cookies to mock logged in user.
  // Actually, wait, it redirects to login if not authenticated.
  // Let's just visit the page, wait for redirect, login, then visit the page.
  await page.goto('http://127.0.0.1/login');
  await page.type('input[type="email"]', 'admin@aiwhat.in'); // Assuming default admin
  // Wait, I don't know the password.
  // I will just disable authentication for the route temporarily in web.php.
  await browser.close();
})();
