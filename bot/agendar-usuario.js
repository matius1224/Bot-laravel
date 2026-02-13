const puppeteer = require('puppeteer');

const nombre = process.argv[2];
const documento = process.argv[3];
const correo = process.argv[4];
const telefono = process.argv[5];

(async () => {
  console.log("📄 Abriendo página de citas...");

  const browser = await puppeteer.launch({
    headless: false,
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();

  const url = "https://passports.appoloatiende.com/home/agendar";
  await page.goto(url, { waitUntil: 'networkidle2' });

  await page.waitForSelector('#nombre');
  await page.type('#nombre', nombre);

  await page.type('#documento', documento);
  await page.type('#correo', correo);
  await page.type('#telefono', telefono);

  console.log("✨ Formulario llenado correctamente");

})();
