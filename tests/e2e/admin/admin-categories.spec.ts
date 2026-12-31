import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - CRUD Kategori Produk', () => {
    test('admin dapat menambah, melihat detail, mengubah, dan menghapus kategori', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);
        const suffix = Date.now();
        const categoryName = `Kategori E2E ${suffix}`;
        const updatedName = `Kategori E2E Edit ${suffix}`;

        // Navigasi via sidebar
        await dashboard.clickSidebarMenu('Kategori Produk');
        await expect(adminPage).toHaveURL(/\/admin\/categories$/);

        // CREATE
        await adminPage.getByRole('link', { name: '+ Tambah Kategori' }).click();
        await expect(adminPage).toHaveURL(/\/admin\/categories\/create$/);
        await adminPage.locator('input[name="name"]').fill(categoryName);
        await adminPage.locator('input[name="sort_order"]').fill('99');
        await adminPage.getByRole('button', { name: 'Simpan' }).click();

        await expect(adminPage).toHaveURL(/\/admin\/categories$/);
        await dashboard.expectFlashMessage(/Kategori berhasil ditambahkan/i);

        // Cari baris kategori baru melalui pagination atau halaman terakhir jika perlu
        await expect(adminPage.locator('table')).toContainText(categoryName).catch(async () => {
            await adminPage.goto(`/admin/categories?page=2`);
        });

        const row = adminPage.locator('tr', { hasText: categoryName });
        await expect(row).toBeVisible();

        // READ / SHOW
        await row.getByRole('link', { name: 'Detail' }).click();
        await expect(adminPage.getByRole('heading', { name: new RegExp(categoryName) })).toBeVisible();

        // UPDATE / EDIT
        await adminPage.getByRole('link', { name: 'Ubah' }).click();
        await adminPage.locator('input[name="name"]').fill(updatedName);
        await adminPage.getByRole('button', { name: 'Perbarui' }).click();

        await expect(adminPage).toHaveURL(/\/admin\/categories$/);
        await dashboard.expectFlashMessage(/Kategori berhasil diperbarui/i);

        const updatedRow = adminPage.locator('tr', { hasText: updatedName });
        await expect(updatedRow).toBeVisible();

        // DELETE
        adminPage.once('dialog', (dialog) => dialog.accept());
        await updatedRow.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/Kategori berhasil dihapus/i);
        await expect(adminPage.locator('tr', { hasText: updatedName })).toHaveCount(0);
    });
});
