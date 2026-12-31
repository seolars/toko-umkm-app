import { test, expect } from '@playwright/test';
import { LoginPage } from '../pages/login.page';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Buyer - CRUD Ulasan & Rating Produk', () => {
    test('pembeli dapat memberi ulasan pada pesanan selesai dan memverifikasi tampil di halaman detail produk', async ({ page }) => {
        const loginPage = new LoginPage(page);
        const dashboard = new DashboardPage(page);
        const suffix = Date.now().toString().slice(-6);
        const comment = `Produk sangat bagus dan pengemasan rapi E2E ${suffix}.`;
        const updatedComment = `Sangat direkomendasikan untuk UMKM E2E Edit ${suffix}.`;

        // Login sebagai pembeli yang memiliki pesanan completed/delivered belum diulas
        await loginPage.goto();
        await loginPage.login('agus.pratama@mail.id', 'password');
        await expect(page).toHaveURL(/\/dashboard$/);

        // CREATE: buka form tulis ulasan
        await page.goto('/buyer/reviews/create');
        await expect(page.getByRole('heading', { name: /Tulis Ulasan & Rating/i })).toBeVisible();

        const orderItemSelect = page.locator('select[name="order_item_id"]');
        await orderItemSelect.selectOption({ index: 1 });
        await page.locator('select[name="rating"]').selectOption('5');
        await page.locator('textarea[name="comment"]').fill(comment);
        await page.getByRole('button', { name: 'Kirim Ulasan' }).click();

        // Verifikasi redirect ke detail ulasan & flash message
        await expect(page).toHaveURL(/\/buyer\/reviews\/\d+$/);
        await dashboard.expectFlashMessage(/ulasan produk berhasil dikirim/i);
        await expect(page.getByText(comment)).toBeVisible();

        const reviewDetailUrl = page.url();

        // VERIFIKASI DI HALAMAN DETAIL PRODUK
        await page.getByRole('link', { name: 'Lihat Detail Produk' }).click();
        await expect(page).toHaveURL(/\/products\/\d+$/);
        await expect(page.getByRole('heading', { name: /Ulasan Pembeli/i })).toBeVisible();
        await expect(page.getByText(comment)).toBeVisible();

        // UPDATE ulasan
        await page.goto(reviewDetailUrl);
        await page.getByRole('link', { name: 'Ubah' }).click();
        await page.locator('select[name="rating"]').selectOption('4');
        await page.locator('textarea[name="comment"]').fill(updatedComment);
        await page.getByRole('button', { name: 'Perbarui Ulasan' }).click();

        await dashboard.expectFlashMessage(/ulasan produk berhasil diperbarui/i);
        await expect(page.getByText(updatedComment)).toBeVisible();

        // Verifikasi perubahan juga tampil di halaman detail produk
        await page.getByRole('link', { name: 'Lihat Detail Produk' }).click();
        await expect(page.getByText(updatedComment)).toBeVisible();

        // DELETE ulasan uji agar database tetap bersih
        await page.goto('/buyer/reviews');
        const reviewCard = page.locator('div.bg-white', { hasText: updatedComment }).first();
        await expect(reviewCard).toBeVisible();
        page.once('dialog', (dialog) => dialog.accept());
        await reviewCard.getByRole('button', { name: 'Hapus' }).click();
        await dashboard.expectFlashMessage(/ulasan produk berhasil dihapus/i);
        await expect(page.getByText(updatedComment)).toHaveCount(0);
    });
});
