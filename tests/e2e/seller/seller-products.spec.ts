import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Seller - CRUD Katalog Produk', () => {
    test('penjual dapat menambah, melihat detail, mengubah, dan menghapus produk', async ({ sellerPage }) => {
        const dashboard = new DashboardPage(sellerPage);
        const suffix = Date.now().toString().slice(-6);
        const productName = `Produk E2E ${suffix}`;
        const updatedName = `Produk E2E Edit ${suffix}`;
        const sku = `SKU-E2E-${suffix}`;

        await dashboard.clickSidebarMenu('Produk');
        await expect(sellerPage).toHaveURL(/\/seller\/products$/);

        // CREATE
        await sellerPage.getByRole('link', { name: '+ Tambah Produk' }).click();
        await sellerPage.locator('input[name="name"]').fill(productName);
        await sellerPage.locator('input[name="sku"]').fill(sku);
        await sellerPage.locator('select[name="category_ids[]"] option').first().evaluate((el) => {
            (el as HTMLOptionElement).selected = true;
        });
        await sellerPage.locator('textarea[name="description"]').fill('Deskripsi produk pengujian E2E TokoKita.');
        await sellerPage.locator('input[name="sell_price"]').fill('45000');
        await sellerPage.locator('input[name="cost_price"]').fill('25000');
        await sellerPage.locator('input[name="stock"]').fill('20');
        await sellerPage.locator('input[name="weight_grams"]').fill('300');
        await sellerPage.getByRole('button', { name: 'Simpan Produk' }).click();

        await expect(sellerPage).toHaveURL(/\/seller\/products$/);
        await dashboard.expectFlashMessage(/Produk berhasil ditambahkan/i);

        const row = sellerPage.locator('tr', { hasText: productName });
        await expect(row).toBeVisible();

        // READ / SHOW
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(sellerPage.getByRole('heading', { name: productName })).toBeVisible();

        // UPDATE / EDIT
        await sellerPage.getByRole('link', { name: 'Ubah' }).click();
        await sellerPage.locator('input[name="name"]').fill(updatedName);
        await sellerPage.locator('input[name="sell_price"]').fill('50000');
        await sellerPage.getByRole('button', { name: 'Perbarui Produk' }).click();

        await expect(sellerPage).toHaveURL(/\/seller\/products$/);
        await dashboard.expectFlashMessage(/Produk berhasil diperbarui/i);

        const updatedRow = sellerPage.locator('tr', { hasText: updatedName });
        await expect(updatedRow).toBeVisible();

        // DELETE
        sellerPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Produk berhasil dihapus/i);
        await expect(sellerPage.locator('tr', { hasText: updatedName })).toHaveCount(0);
    });
});
