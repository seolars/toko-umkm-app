import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - Navigasi & Modul Manajemen Lainnya', () => {
    test('admin dapat mengakses seluruh halaman manajemen utama', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);

        const pages: Array<{ menu: string; url: RegExp; heading: RegExp }> = [
            { menu: 'Banner Promo', url: /\/admin\/banners$/, heading: /Banner Promo/i },
            { menu: 'Tarif Ongkir', url: /\/admin\/shipping-rates$/, heading: /Tarif Ongkos Kirim/i },
            { menu: 'Toko UMKM', url: /\/admin\/stores$/, heading: /Toko UMKM/i },
            { menu: 'Pengguna', url: /\/admin\/users$/, heading: /Kelola Pengguna/i },
            { menu: 'Pencairan Dana', url: /\/admin\/payout-requests$/, heading: /Pengajuan Pencairan Dana/i },
            { menu: 'Pengaturan Platform', url: /\/admin\/platform-settings$/, heading: /Pengaturan Platform/i },
            { menu: 'Log Audit', url: /\/admin\/audit-logs$/, heading: /Log Audit Aktivitas/i },
        ];

        for (const item of pages) {
            await dashboard.clickSidebarMenu(item.menu);
            await expect(adminPage).toHaveURL(item.url);
            await expect(adminPage.getByRole('heading', { name: item.heading })).toBeVisible();
        }
    });
});
