import { test, expect } from '@playwright/test';

const BASE_URL = 'http://127.0.0.1:8090';

async function loginToFA(page: any) {
  await page.goto(BASE_URL + '/', { timeout: 10000 });
  await page.fill('input[name="user_name_entry_field"]', 'admin');
  await page.fill('input[name="password"]', 'admin');
  await page.selectOption('select[name="company_login_name"]', 'ksf_fa');
  await page.click('input[name="SubmitUser"]');
  await page.waitForTimeout(3000);
}

test.describe('ISP End-to-End Tests', () => {
  test('login and navigate to ISP pages', async ({ page }) => {
    await loginToFA(page);

    // Verify login succeeded
    const bodyText = await page.locator('body').textContent() || '';
    expect(bodyText).not.toContain('Please login here');
    expect(bodyText).not.toContain('Incorrect Password');
    console.log('Login successful, title:', await page.title());

    // Navigate to ISP dashboard
    await page.goto(BASE_URL + '/modules/ksf_FA_ImportStagingProcessing/ksf_import_staging.php?action=dashboard', { timeout: 10000 });
    await page.waitForTimeout(2000);

    const dashboardText = await page.locator('body').textContent() || '';
    console.log('ISP Dashboard body:', dashboardText.substring(0, 300));
    expect(dashboardText).toContain('Import Staging Dashboard');

    // Navigate to ISP processing page
    await page.goto(BASE_URL + '/modules/ksf_FA_ImportStagingProcessing/ksf_import_staging.php?action=processing', { timeout: 10000 });
    await page.waitForTimeout(2000);

    const processingText = await page.locator('body').textContent() || '';
    console.log('ISP Processing body:', processingText.substring(0, 300));
    expect(processingText).toContain('Processing Pipeline');

    // Navigate to legacy process_statements page
    await page.goto(BASE_URL + '/modules/ksf_FA_ImportStagingProcessing/process_statements.php', { timeout: 10000 });
    await page.waitForTimeout(2000);

    const processText = await page.locator('body').textContent() || '';
    console.log('Process Statements body:', processText.substring(0, 300));
    expect(processText).toContain('Process Transactions');

    // Navigate to customer_match page
    await page.goto(BASE_URL + '/modules/ksf_FA_ImportStagingProcessing/pages/customer_match.php', { timeout: 10000 });
    await page.waitForTimeout(2000);

    const matchText = await page.locator('body').textContent() || '';
    console.log('Customer Match body:', matchText.substring(0, 300));
    expect(matchText).toContain('Match Square Customers to FA Debtors');

    // Take screenshot
    await page.screenshot({ path: '/tmp/isp-e2e-final.png', fullPage: true });
    console.log('Screenshot saved to /tmp/isp-e2e-final.png');
  });
});
