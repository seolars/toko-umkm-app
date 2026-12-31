import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Seller - CRUD Biaya Operasional', () => {
    test('penjual dapat mencatat, melihat detail, mengubah, dan menghapus biaya operasional', async ({ sellerPage }) => {
        const dashboard = new DashboardPage(sellerPage);
        const suffix = Date.now().toString().slice(-6);
        const description = `Pembelian kardus E2E ${suffix}`;
        const updatedDesc = `Pembelian lakban E2E ${suffix}`;

        await dashboard.clickSidebarMenu('Biaya Operasional');
        await expect(sellerPage).toHaveURL(/\/seller\/expenses$/);

        // CREATE
        await sellerPage.getByRole('link', { name: '+ Catat Biaya' }).click();
        await sellerPage.locator('select[name="category"]').selectOption('packaging');
        await sellerPage.locator('input[name="amount"]').fill('75000');
        await sellerPage.locator('textarea[name="description"]').fill(description);
        await sellerPage.getByRole('button', { name: 'Simpan' }).click();
        await dashboard.expectFlashMessage(/Biaya operasional berhasil dicatat/i);

        const row = sellerPage.locator('tr', { hasText: description });
        await expect(row).toBeVisible();

        // READ
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(sellerPage.getByText(description)).toBeVisible();

        // UPDATE
        await sellerPage.getByRole('link', { name: 'Ubah' }).click();
        await sellerPage.locator('textarea[name="description"]').fill(updatedDesc);
        await sellerPage.getByRole('button', { name: 'Perbarui' }).click();
        await dashboard.expectFlashMessage(/Biaya operasional berhasil diperbarui/i);

        const updatedRow = sellerPage.locator('tr', { hasText: updatedDesc });
        await expect(updatedRow).toBeVisible();

        // DELETE
        sellerPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Biaya operasional berhasil dihapus/i);
        await expect(sellerPage.locator('tr', { hasText: updatedDesc })).toHaveCount(0);
    });
});
