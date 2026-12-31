import { test, expect } from '../fixtures/auth.fixture';
import { getSeededAccount } from '../helpers/seeder-accounts';
import { LoginPage } from '../pages/login.page';

test.describe('Autentikasi & Otorisasi RBAC TokoKita', () => {
    test('menolak login dengan password yang salah', async ({ page }) => {
        const admin = getSeededAccount('admin');
        const loginPage = new LoginPage(page);

        await loginPage.goto();
        await loginPage.login(admin.email, 'password-salah-123');
        await loginPage.expectLoginFailed();
    });

    test('admin dapat login dan melihat menu sidebar admin', async ({ adminPage }) => {
        await expect(adminPage).toHaveURL(/\/dashboard$/);
        await expect(adminPage.locator('aside')).toContainText('Menu Admin');
        await expect(adminPage.locator('aside')).toContainText('Kategori Produk');
    });

    test('seller dapat login dan melihat menu sidebar toko', async ({ sellerPage }) => {
        await expect(sellerPage).toHaveURL(/\/dashboard$/);
        await expect(sellerPage.locator('aside')).toContainText('Menu Toko UMKM');
        await expect(sellerPage.locator('aside')).toContainText('Produk');
    });

    test('buyer tidak dapat mengakses halaman admin (403)', async ({ buyerPage }) => {
        const response = await buyerPage.goto('/admin/categories');
        expect(response?.status()).toBe(403);
    });
});
