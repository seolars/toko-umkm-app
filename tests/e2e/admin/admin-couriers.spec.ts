import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - CRUD Kurir & Ekspedisi', () => {
    test('admin dapat menambah, melihat detail, mengubah, dan menghapus kurir', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);
        const suffix = Date.now().toString().slice(-6);
        const code = `E2E${suffix}`;
        const name = `Kurir Uji ${suffix}`;
        const updatedName = `Kurir Uji Edit ${suffix}`;

        await dashboard.clickSidebarMenu('Kurir & Ekspedisi');
        await expect(adminPage).toHaveURL(/\/admin\/couriers$/);

        // CREATE
        await adminPage.getByRole('link', { name: '+ Tambah Kurir' }).click();
        await adminPage.locator('input[name="code"]').fill(code);
        await adminPage.locator('input[name="name"]').fill(name);
        await adminPage.getByRole('button', { name: 'Simpan' }).click();
        await dashboard.expectFlashMessage(/Kurir berhasil ditambahkan/i);

        const row = adminPage.locator('tr', { hasText: name });
        await expect(row).toBeVisible();

        // READ
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(adminPage.getByRole('heading', { name: new RegExp(name) })).toBeVisible();

        // UPDATE
        await adminPage.getByRole('link', { name: 'Ubah' }).click();
        await adminPage.locator('input[name="name"]').fill(updatedName);
        await adminPage.getByRole('button', { name: 'Perbarui' }).click();
        await dashboard.expectFlashMessage(/Kurir berhasil diperbarui/i);

        const updatedRow = adminPage.locator('tr', { hasText: updatedName });
        await expect(updatedRow).toBeVisible();

        // DELETE
        adminPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Kurir berhasil dihapus/i);
        await expect(adminPage.locator('tr', { hasText: updatedName })).toHaveCount(0);
    });
});
