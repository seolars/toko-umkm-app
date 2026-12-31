import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - Analisis Ulasan & Moderasi Rating', () => {
    test('admin dapat melihat grafik distribusi bintang, tabel rating produk, dan memoderasi ulasan', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);

        await dashboard.clickSidebarMenu('Analisis Ulasan');
        await expect(adminPage).toHaveURL(/\/admin\/review-analytics$/);
        await expect(adminPage.getByRole('heading', { name: /Analisis Ulasan & Moderasi Rating/i })).toBeVisible();

        // Bar chart distribusi 1-5 bintang tampil
        await expect(adminPage.locator('#rating-distribution-chart')).toBeVisible();

        // Tabel rata-rata rating per produk tampil
        await expect(adminPage.getByRole('heading', { name: /Rata-rata Rating per Produk/i })).toBeVisible();
        expect(await adminPage.locator('table tbody tr').count()).toBeGreaterThan(0);

        // Toggle moderasi (sembunyikan lalu tampilkan kembali) pada ulasan pertama
        const firstHideBtn = adminPage.getByRole('button', { name: 'Sembunyikan' }).first();
        await expect(firstHideBtn).toBeVisible();
        await firstHideBtn.click();
        await dashboard.expectFlashMessage(/Ulasan berhasil disembunyikan/i);

        // Filter hanya yang disembunyikan lalu tampilkan kembali agar data seeder tetap rapi
        await adminPage.locator('select[name="status"]').selectOption('hidden');
        await adminPage.getByRole('button', { name: 'Filter' }).click();
        await expect(adminPage).toHaveURL(/status=hidden/);

        const showBtn = adminPage.getByRole('button', { name: 'Tampilkan' }).first();
        await expect(showBtn).toBeVisible();
        await showBtn.click();
        await dashboard.expectFlashMessage(/Ulasan berhasil ditampilkan kembali/i);
    });
});
