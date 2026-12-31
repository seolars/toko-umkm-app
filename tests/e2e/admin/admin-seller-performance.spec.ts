import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - Performa Penjual (3 Bulan Terakhir)', () => {
    test('admin dapat melihat bar chart perbandingan omzet dan tabel ringkasan penjual', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);

        await dashboard.clickSidebarMenu('Performa Penjual');
        await expect(adminPage).toHaveURL(/\/admin\/seller-performance$/);
        await expect(adminPage.getByRole('heading', { name: /Performa Penjual \(3 Bulan Terakhir\)/i })).toBeVisible();

        // Bar chart Chart.js tampil
        await expect(adminPage.locator('#seller-performance-chart')).toBeVisible();

        // Tabel ringkasan menampilkan toko UMKM
        await expect(adminPage.getByRole('heading', { name: /Tabel Ringkasan Performa Penjual/i })).toBeVisible();
        expect(await adminPage.locator('table tbody tr').count()).toBeGreaterThan(0);
    });
});
