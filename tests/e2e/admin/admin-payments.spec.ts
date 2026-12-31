import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - Verifikasi Pembayaran', () => {
    test('admin dapat membuka daftar transaksi pembayaran dan melihat detail pembayaran', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);

        await dashboard.clickSidebarMenu('Pembayaran');
        await expect(adminPage).toHaveURL(/\/admin\/payments$/);
        await expect(adminPage.getByRole('heading', { name: /Transaksi Pembayaran/i })).toBeVisible();

        // Pastikan daftar pembayaran seeder tampil
        const firstDetailLink = adminPage.locator('tbody tr').first().getByRole('link', { name: 'Detail' });
        await expect(firstDetailLink).toBeVisible();
        await firstDetailLink.click();

        await expect(adminPage).toHaveURL(/\/admin\/payments\/\d+$/);
        await expect(adminPage.getByRole('heading', { level: 1, name: /Pembayaran/i })).toBeVisible();
        await expect(adminPage.getByText('Informasi Pembayaran')).toBeVisible();
        await expect(adminPage.getByText('Verifikasi Admin')).toBeVisible();
    });
});
