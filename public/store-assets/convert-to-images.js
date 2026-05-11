const puppeteer = require('puppeteer');
const path = require('path');
const fs = require('fs');

const screenshots = [
    { file: 'icon-128.html', output: 'images/icon-128.png', width: 128, height: 128 },
    { file: 'screenshot-1.html', output: 'images/screenshot-1.png', width: 1280, height: 800 },
    { file: 'screenshot-2.html', output: 'images/screenshot-2.png', width: 1280, height: 800 },
    { file: 'screenshot-3.html', output: 'images/screenshot-3.png', width: 1280, height: 800 },
    { file: 'screenshot-4.html', output: 'images/screenshot-4.png', width: 1280, height: 800 },
    { file: 'screenshot-5.html', output: 'images/screenshot-5.png', width: 1280, height: 800 },
    { file: 'promo-small.html', output: 'images/promo-small.png', width: 440, height: 280 },
    { file: 'promo-marquee.html', output: 'images/promo-marquee.png', width: 1400, height: 560 },
];

(async () => {
    console.log('🚀 Iniciando conversão de HTML para PNG...\n');
    
    const browser = await puppeteer.launch();
    
    for (const screenshot of screenshots) {
        try {
            console.log(`📸 Gerando: ${screenshot.output}`);
            
            const page = await browser.newPage();
            await page.setViewport({
                width: screenshot.width,
                height: screenshot.height,
                deviceScaleFactor: 2 // Retina/High DPI
            });
            
            const filePath = path.join(__dirname, screenshot.file);
            await page.goto(`file://${filePath}`, { waitUntil: 'networkidle0' });
            
            const outputPath = path.join(__dirname, screenshot.output);
            await page.screenshot({
                path: outputPath,
                type: 'png',
                omitBackground: false
            });
            
            const stats = fs.statSync(outputPath);
            const fileSizeKB = (stats.size / 1024).toFixed(2);
            console.log(`   ✅ Salvo: ${screenshot.output} (${fileSizeKB} KB)`);
            
            await page.close();
        } catch (error) {
            console.error(`   ❌ Erro ao gerar ${screenshot.output}:`, error.message);
        }
    }
    
    await browser.close();
    console.log('\n🎉 Conversão concluída!');
    console.log('📂 Imagens salvas em: public/store-assets/images/');
})();
