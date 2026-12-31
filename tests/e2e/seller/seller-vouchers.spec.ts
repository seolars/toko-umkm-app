import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Seller - CRUD Voucher Promo', () => {
    test('penjual dapat menambah, melihat detail, mengubah, dan menghapus voucher', async ({ sellerPage }) => {
        const dashboard = new DashboardPage(sellerPage);
        const suffix = Date.now().toString().slice(-6);
        const code = `E2EV${suffix}`;

        await dashboard.clickSidebarMenu('Voucher Promo');
        await expect(sellerPage).toHaveURL(/\/seller\/vouchers$/);

        // CREATE
        await sellerPage.getByRole('link', { name: '+ Tambah Voucher' }).click();
        await sellerPage.locator('input[name="code"]').fill(code);
        await sellerPage.locator('select[name="discount_type"]').selectOption('percentage');
        await sellerPage.locator('input[name="value"]').fill('10');
        await sellerPage.locator('input[name="quota"]').fill('25');
        await sellerPage.locator('input[name="start_at"]').fill('2026-12-01T08:00');
        await sellerPage.locator('input[name="end_at"]').fill('2027-01-31T23:59');
        await sellerPage.getByRole('button', { name: 'Simpan' }).click();

        await dashboard.expectFlashMessage(/Voucher berhasil dibuat/i);

        const row = sellerPage.locator('tr', { hasText: code });
        await expect(row).toBeVisible();

        // READ
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(sellerPage.getByRole('heading', { name: new RegExp(code) })).toBeVisible();

        // UPDATE
        await sellerPage.getByRole('link', { name: 'Ubah' }).click();
        await sellerPage.locator('input[name="value"]').fill('15');
        await sellerPage.getByRole('button', { name: 'Perbarui' }).click();
        await dashboard.expectFlashMessage(/Voucher berhasil diperbarui/i);

        // DELETE
        const updatedRow = sellerPage.locator('tr', { hasText: code });
        sellerPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Voucher berhasil dihapus/i);
        await expect(sellerPage.locator('tr', { hasText: code })).toHaveCount(0);
    });
});
