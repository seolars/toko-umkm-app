import { test, expect } from './fixtures/auth.fixture';

test.describe('Dashboard KPI Real-Time & Grafik Chart.js', () => {
    test('admin melihat 6 KPI, 3 canvas grafik, endpoint metrics, dan tombol Refresh Data', async ({ adminPage }) => {
        await expect(adminPage).toHaveURL(/\/dashboard$/);
        await expect(adminPage.locator('#kpi-grid > div')).toHaveCount(6);
        await expect(adminPage.locator('canvas')).toHaveCount(3);

        const res = await adminPage.request.get('/dashboard/metrics');
        expect(res.status()).toBe(200);
        const json = await res.json();
        expect(json.kpis).toHaveLength(6);
        expect(Object.keys(json.charts)).toHaveLength(3);

        const refreshBtn = adminPage.getByRole('button', { name: 'Refresh Data' });
        await expect(refreshBtn).toBeVisible();
        await Promise.all([
            adminPage.waitForResponse((r) => r.url().includes('/dashboard/refresh') && r.status() === 200),
            refreshBtn.click(),
        ]);
        await expect(refreshBtn).toHaveText('Refresh Data');
    });

    test('seller melihat 6 KPI dan 3 canvas grafik toko', async ({ sellerPage }) => {
        await expect(sellerPage).toHaveURL(/\/dashboard$/);
        await expect(sellerPage.locator('#kpi-grid > div')).toHaveCount(6);
        await expect(sellerPage.locator('canvas')).toHaveCount(3);
    });

    test('buyer melihat 6 KPI dan 1 canvas grafik pesanan', async ({ buyerPage }) => {
        await expect(buyerPage).toHaveURL(/\/dashboard$/);
        await expect(buyerPage.locator('#kpi-grid > div')).toHaveCount(6);
        await expect(buyerPage.locator('canvas')).toHaveCount(1);
    });
});
