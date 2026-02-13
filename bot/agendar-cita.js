import puppeteer from 'puppeteer';

(async () => {
  console.log("🕓 Iniciando bot de citas...");

  const browser = await puppeteer.launch({
    headless: false,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });

  const page = await browser.newPage();

  const url = 'https://passports.appoloatiende.com/home/agendar';
  await page.goto(url, { waitUntil: 'networkidle2' });

  await page.waitForSelector('#databundle_passportschedulingrequest_nameApplicant');

  const usuario = {
    nombre: 'Juan Pérez',
    documento: '123456789',
    correo: 'juan@correo.com',
    telefono: '3001234567'
  };

  await page.type('#databundle_passportschedulingrequest_nameApplicant', usuario.nombre);
  await page.type('#databundle_passportschedulingrequest_dniSolicitante', usuario.documento);
  await page.type('#databundle_passportschedulingrequest_email', usuario.correo);
  await page.type('#databundle_passportschedulingrequest_cellPhone', usuario.telefono);

  console.log('🧠 Datos llenados correctamente');

  let citasDisponibles = false;
  try {
    await page.waitForSelector('.btn-custom-siguiente', { timeout: 5000 });
    citasDisponibles = true;
  } catch (err) {
    citasDisponibles = false;
  }

  if (citasDisponibles) {
    console.log('✅ Citas disponibles');
    // process.exit(0);
  } else {
    console.log('⏳ No hay citas disponibles aún');
    process.exit(1);
  }
})();
