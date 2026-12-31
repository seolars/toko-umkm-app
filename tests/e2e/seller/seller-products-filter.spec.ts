import { test, expect } from '../fixtures/auth.fixture';

test.describe('Seller - Pencarian & Filter Katalog Produk', () => {
    test('mendukung berbagai kombinasi pencarian nama, kategori, dan rentang harga', async ({ sellerPage }) => {
        await sellerPage.goto('/seller/products');
        await expect(sellerPage.getByRole('heading', { name: 'Katalog Produk' })).toBeVisible();

        // Pastikan produk awal tampil
        const allRows = sellerPage.locator('tbody tr');
        const initialCount = await allRows.count();
        expect(initialCount).toBeGreaterThan(0);

        // 1. Cari berdasarkan nama produk (Kopi)
        await sellerPage.locator('input[name="search"]').fill('Kopi');
        await sellerPage.getByRole('button', { name: 'Terapkan Filter' }).click();
        await expect(sellerPage).toHaveURL(/search=Kopi/);
        const kopiCount = await sellerPage.locator('tbody tr').count();
        expect(kopiCount).toBeGreaterThan(0);
        await expect(sellerPage.locator('tbody')).toContainText(/Kopi/i);

        // 2. Kombinasi nama + rentang harga (min & max)
        await sellerPage.locator('input[name="min_price"]').fill('50000');
        await sellerPage.locator('input[name="max_price"]').fill('150000');
        await sellerPage.getByRole('button', { name: 'Terapkan Filter' }).click();
        await expect(sellerPage).toHaveURL(/min_price=50000/);
        await expect(sellerPage).toHaveURL(/max_price=150000/);

        // 3. Filter dengan kata kunci yang tidak ada -> empty state tampil
        await sellerPage.locator('input[name="search"]').fill('PRODUK_TIDAK_ADA_XYZ999');
        await sellerPage.getByRole('button', { name: 'Terapkan Filter' }).click();
        await expect(sellerPage.locator('tbody')).toContainText(/Tidak ada produk yang sesuai/i);

        // 4. Reset filter -> seluruh produk kembali tampil
        await sellerPage.getByRole('link', { name: 'Reset' }).click();
        await expect(sellerPage).toHaveURL(/\/seller\/products$/);
        expect(await sellerPage.locator('tbody tr').count()).toBe(initialCount);

        // 5. Filter berdasarkan kategori
        const categorySelect = sellerPage.locator('select[name="category_id"]');
        await categorySelect.selectOption({ index: 1 });
        await sellerPage.getByRole('button', { name: 'Terapkan Filter' }).click();
        await expect(sellerPage).toHaveURL(/category_id=\d+/);
    });
});
