const path = require('node:path');

const playwrightModule = process.env.PLAYWRIGHT_MODULE;
if (!playwrightModule) {
    throw new Error('Set PLAYWRIGHT_MODULE to the installed Playwright module directory.');
}

const {chromium} = require(playwrightModule);

const baseUrl = (process.env.WP_CAPTURE_URL || '').replace(/\/$/, '');
const username = process.env.WP_CAPTURE_USER || '';
const password = process.env.WP_CAPTURE_PASSWORD || '';
const productId = process.env.WP_CAPTURE_PRODUCT_ID || '30';
const pageId = process.env.WP_CAPTURE_PAGE_ID || '';
const outputDirectory = process.env.WP_CAPTURE_OUTPUT || path.join(__dirname, '..', 'screenshots');

if (!baseUrl || !username || !password || !pageId) {
    throw new Error('WP_CAPTURE_URL, WP_CAPTURE_USER, WP_CAPTURE_PASSWORD, and WP_CAPTURE_PAGE_ID are required.');
}

const hideNoise = `
    #wpadminbar,
    .notice:not(.settings-error),
    .update-nag,
    .woocommerce-layout__header,
    .woocommerce-store-alerts,
    .components-snackbar-list { display: none !important; }
    html.wp-toolbar { padding-top: 0 !important; }
`;

(async () => {
    const browser = await chromium.launch({channel: 'chrome', headless: true});
    const context = await browser.newContext({
        ignoreHTTPSErrors: true,
        viewport: {width: 1440, height: 1050},
        deviceScaleFactor: 1,
        colorScheme: 'light',
    });
    const page = await context.newPage();

    await page.goto(`${baseUrl}/wp-login.php`, {waitUntil: 'domcontentloaded'});
    await page.locator('#user_login').fill(username);
    await page.locator('#user_pass').fill(password);
    await page.locator('#wp-submit').click();
    await page.waitForURL(/\/wp-admin\//);

    await page.goto(`${baseUrl}/wp-admin/admin.php?page=berrypath-flow`, {waitUntil: 'networkidle'});
    await page.addStyleTag({content: hideNoise});
    await page.locator('.berrypath-flow-admin__hero').waitFor();
    await page.screenshot({path: path.join(outputDirectory, 'settings-onboarding.png')});

    await page.goto(`${baseUrl}/wp-admin/post.php?post=${productId}&action=edit`, {waitUntil: 'networkidle'});
    await page.addStyleTag({content: hideNoise + `
        #general_product_data > .options_group:not(:has(#_berrypath_flow_uuid)) { display: none !important; }
        #woocommerce-product-data .panel-wrap { min-height: 575px !important; }
    `});
    await page.locator('a[href="#general_product_data"]').click();
    await page.locator('#_berrypath_flow_uuid').waitFor();
    await page.locator('#woocommerce-product-data').screenshot({path: path.join(outputDirectory, 'product-settings.png')});

    await page.goto(`${baseUrl}/wp-admin/post.php?post=${pageId}&action=edit`, {waitUntil: 'domcontentloaded'});
    await page.waitForTimeout(2500);
    await page.addStyleTag({content: hideNoise});

    let preview = page.locator('.berrypath-flow-block-preview');
    const editorFrame = page.locator('iframe[name="editor-canvas"]');
    if (await editorFrame.count()) {
        preview = editorFrame.contentFrame().locator('.berrypath-flow-block-preview');
    }

    await preview.waitFor({timeout: 15000});

    const welcomeModal = page.locator('.components-modal__screen-overlay');
    if (await welcomeModal.isVisible().catch(() => false)) {
        await welcomeModal.evaluateAll((elements) => elements.forEach((element) => element.remove()));
    }

    if (await editorFrame.count()) {
        const canvasModal = editorFrame.contentFrame().locator('.components-modal__screen-overlay');
        await canvasModal.evaluateAll((elements) => elements.forEach((element) => element.remove()));
    }

    await preview.click({force: true});

    const sidebar = page.locator('.interface-complementary-area');
    if (!(await sidebar.isVisible().catch(() => false))) {
        const settingsButton = page.locator('button[aria-label="Settings"]').last();
        if (await settingsButton.isVisible().catch(() => false)) {
            await settingsButton.click();
        }
    }

    const blockTab = page.getByRole('tab', {name: 'Block'});
    if (await blockTab.isVisible().catch(() => false)) {
        await blockTab.click();
    }

    await page.waitForTimeout(500);
    await page.screenshot({path: path.join(outputDirectory, 'block-editor.png')});
    await browser.close();
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
