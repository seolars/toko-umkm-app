import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Seller - Navigasi Modul Operasional', () => {
    test('penjual dapat mengakses seluruh menu sidebar toko', async ({ sellerPage }) => {
        const dashboard = new DashboardPage(sellerPage);

        const pages: Array<{ menu: string; url: RegExp; heading: RegExp }> = [
            { menu: 'Profil Toko', url: /\/seller\/store$/, heading: /Profil Toko UMKM/i },
            { menu: 'Mutasi Stok', url: /\/seller\/stock-movements$/, heading: /Riwayat Mutasi Stok/i },
            { menu: 'Pesanan Masuk', url: /\/seller\/orders$/, heading: /Pesanan Masuk/i },
            { menu: 'Komplain', url: /\/seller\/complaints$/, heading: /Komplain & Retur Pembeli/i },
            { menu: 'Saldo & Payout', url: /\/seller\/wallet$/, heading: /Saldo Wallet & Pencairan Dana/i },
        ];

        for (const item of pages) {
            await dashboard.clickSidebarMenu(item.menu);
            await expect(sellerPage).toHaveURL(item.url);
            await expect(sellerPage.getByRole('heading', { name: item.heading })).toBeVisible();
        }
    });
});
