import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Buyer - CRUD Alamat Pengiriman', () => {
    test('pembeli dapat menambah, mengubah, dan menghapus alamat pengiriman', async ({ buyerPage }) => {
        const dashboard = new DashboardPage(buyerPage);
        const suffix = Date.now().toString().slice(-6);
        const label = `Rumah E2E ${suffix}`;
        const updatedLabel = `Kantor E2E ${suffix}`;

        await buyerPage.getByRole('link', { name: 'Alamat', exact: true }).click();
        await expect(buyerPage).toHaveURL(/\/buyer\/user-addresses$/);

        // CREATE
        await buyerPage.getByRole('link', { name: '+ Tambah Alamat' }).click();
        await buyerPage.locator('input[name="label"]').fill(label);
        await buyerPage.locator('input[name="recipient_name"]').fill('Budi Tester');
        await buyerPage.locator('input[name="phone"]').fill('081234567890');
        await buyerPage.locator('select[name="city_id"]').selectOption({ index: 1 });
        await buyerPage.locator('input[name="province"]').fill('Jawa Barat');
        await buyerPage.locator('input[name="district"]').fill('Coblong');
        await buyerPage.locator('input[name="postal_code"]').fill('40132');
        await buyerPage.locator('textarea[name="address_line"]').fill('Jl. Pengujian E2E No. 12');
        await buyerPage.getByRole('button', { name: 'Simpan Alamat' }).click();

        await dashboard.expectFlashMessage(/Alamat pengiriman berhasil ditambahkan/i);
        await expect(buyerPage.getByText(label)).toBeVisible();

        // UPDATE
        const card = buyerPage.locator('div.bg-white', { hasText: label }).first();
        await card.getByRole('link', { name: 'Ubah' }).click();
        await buyerPage.locator('input[name="label"]').fill(updatedLabel);
        await buyerPage.getByRole('button', { name: 'Perbarui Alamat' }).click();

        await dashboard.expectFlashMessage(/Alamat pengiriman berhasil diperbarui/i);
        await expect(buyerPage.getByText(updatedLabel)).toBeVisible();

        // DELETE
        const updatedCard = buyerPage.locator('div.bg-white', { hasText: updatedLabel }).first();
        buyerPage.once('dialog', (dialog) => dialog.accept());
        await updatedCard.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Alamat pengiriman berhasil dihapus/i);
        await expect(buyerPage.getByText(updatedLabel)).toHaveCount(0);
    });
});
