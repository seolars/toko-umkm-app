import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - CRUD Kota & Zona Pengiriman', () => {
    test('admin dapat menambah, mencari, melihat detail, mengubah, dan menghapus kota', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);
        const suffix = Date.now().toString().slice(-6);
        const cityName = `Kota E2E ${suffix}`;
        const updatedName = `Kota E2E Edit ${suffix}`;

        await dashboard.clickSidebarMenu('Kota & Zona');
        await expect(adminPage).toHaveURL(/\/admin\/cities$/);

        // CREATE
        await adminPage.getByRole('link', { name: '+ Tambah Kota' }).click();
        await adminPage.locator('input[name="province"]').fill('Provinsi Uji');
        await adminPage.locator('input[name="name"]').fill(cityName);
        await adminPage.locator('input[name="zone_code"]').fill('JAWA');
        await adminPage.getByRole('button', { name: 'Simpan' }).click();
        await dashboard.expectFlashMessage(/Kota berhasil ditambahkan/i);

        // SEARCH agar pasti tampil pada halaman pertama
        await adminPage.locator('input[name="search"]').fill(cityName);
        await adminPage.getByRole('button', { name: 'Cari' }).click();

        const row = adminPage.locator('tr', { hasText: cityName });
        await expect(row).toBeVisible();

        // READ / SHOW
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(adminPage.getByRole('heading', { name: new RegExp(cityName) })).toBeVisible();

        // UPDATE
        await adminPage.getByRole('link', { name: 'Ubah' }).click();
        await adminPage.locator('input[name="name"]').fill(updatedName);
        await adminPage.getByRole('button', { name: 'Perbarui' }).click();
        await dashboard.expectFlashMessage(/Kota berhasil diperbarui/i);

        // SEARCH hasil ubah lalu DELETE
        await adminPage.locator('input[name="search"]').fill(updatedName);
        await adminPage.getByRole('button', { name: 'Cari' }).click();

        const updatedRow = adminPage.locator('tr', { hasText: updatedName });
        await expect(updatedRow).toBeVisible();

        adminPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Kota berhasil dihapus/i);
        await expect(adminPage.locator('tr', { hasText: updatedName })).toHaveCount(0);
    });
});
