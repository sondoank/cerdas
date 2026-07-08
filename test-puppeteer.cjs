const puppeteer = require('puppeteer');
(async () => {
  const browser = await puppeteer.launch({ args: ['--no-sandbox', '--disable-setuid-sandbox'] });
  const page = await browser.newPage();
  
  await page.evaluateOnNewDocument(() => {
    window.onerror = function (msg, url, line, col, error) {
      console.log("ONERROR:", msg, "AT", url, line, col);
      if (error && error.stack) console.log("ONERROR STACK:", error.stack);
    };
    window.addEventListener('unhandledrejection', function(event) {
      console.log("UNHANDLED REJECTION:", event.reason);
    });
  });

  page.on('console', msg => console.log('CONSOLE:', msg.text()));
  
  await page.goto('https://aiwhat.in/bypass-login-test', {waitUntil: 'networkidle2'});
  
  await browser.close();
})();
