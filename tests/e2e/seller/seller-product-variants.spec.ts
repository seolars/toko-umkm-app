import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Seller - CRUD Varian Produk', () => {
    test('penjual dapat menambah, melihat detail, mengubah, dan menghapus varian produk', async ({ sellerPage }) => {
        const dashboard = new DashboardPage(sellerPage);
        const suffix = Date.now().toString().slice(-6);
        const variantName = `Varian E2E ${suffix}`;
        const updatedName = `Varian E2E Edit ${suffix}`;
        const sku = `VAR-E2E-${suffix}`;

        await dashboard.clickSidebarMenu('Varian Produk');
        await expect(sellerPage).toHaveURL(/\/seller\/product-variants$/);

        // CREATE
        await sellerPage.getByRole('link', { name: '+ Tambah Varian' }).click();
        await sellerPage.locator('select[name="product_id"]').selectOption({ index: 1 });
        await sellerPage.locator('input[name="name"]').fill(variantName);
        await sellerPage.locator('input[name="sku"]').fill(sku);
        await sellerPage.locator('input[name="sell_price"]').fill('55000');
        await sellerPage.locator('input[name="cost_price"]').fill('30000');
        await sellerPage.locator('input[name="stock"]').fill('15');
        await sellerPage.getByRole('button', { name: 'Simpan' }).click();
        await dashboard.expectFlashMessage(/Varian produk berhasil ditambahkan/i);

        const row = sellerPage.locator('tr', { hasText: variantName });
        await expect(row).toBeVisible();

        // READ / SHOW
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(sellerPage.getByRole('heading', { name: new RegExp(variantName) })).toBeVisible();

        // UPDATE
        await sellerPage.getByRole('link', { name: 'Ubah' }).click();
        await sellerPage.locator('input[name="name"]').fill(updatedName);
        await sellerPage.locator('input[name="stock"]').fill('25');
        await sellerPage.getByRole('button', { name: 'Perbarui' }).click();
        await dashboard.expectFlashMessage(/Varian produk berhasil diperbarui/i);

        const updatedRow = sellerPage.locator('tr', { hasText: updatedName });
        await expect(updatedRow).toBeVisible();

        // DELETE
        sellerPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Varian produk berhasil dihapus/i);
        await expect(sellerPage.locator('tr', { hasText: updatedName })).toHaveCount(0);
    });
});
