import { test, expect } from '../fixtures/auth.fixture';

test.describe('Verifikasi Ekspor Laporan Excel (.xlsx)', () => {
    test('penjual dapat mengunduh RPT-02 s.d. RPT-09 dalam format .xlsx valid', async ({ sellerPage }) => {
        await sellerPage.goto('/seller/reports');
        await expect(sellerPage.getByRole('heading', { name: /Pusat Laporan PDF Toko UMKM/i })).toBeVisible();

        for (let i = 2; i <= 9; i++) {
            const code = `RPT-0${i}`;
            const response = await sellerPage.request.get(`/seller/reports/${code}/excel?start_date=2026-10-01&end_date=2026-12-31`);

            expect(response.status(), `${code} harus HTTP 200`).toBe(200);
            const disposition = response.headers()['content-disposition'] || '';
            expect(disposition.toLowerCase()).toContain(code.toLowerCase());
            expect(disposition.toLowerCase()).toContain('.xlsx');

            const body = await response.body();
            // File .xlsx diawali magic bytes ZIP "PK"
            expect(body.subarray(0, 2).toString('ascii')).toBe('PK');
        }
    });

    test('admin dapat mengunduh RPT-10 s.d. RPT-12 dalam format .xlsx valid', async ({ adminPage }) => {
        await adminPage.goto('/admin/reports');
        await expect(adminPage.getByRole('heading', { name: /Pusat Laporan PDF Platform/i })).toBeVisible();

        for (const code of ['RPT-10', 'RPT-11', 'RPT-12']) {
            const response = await adminPage.request.get(`/admin/reports/${code}/excel?start_date=2026-10-01&end_date=2026-12-31`);

            expect(response.status(), `${code} harus HTTP 200`).toBe(200);
            const disposition = response.headers()['content-disposition'] || '';
            expect(disposition.toLowerCase()).toContain(code.toLowerCase());
            expect(disposition.toLowerCase()).toContain('.xlsx');

            const body = await response.body();
            expect(body.subarray(0, 2).toString('ascii')).toBe('PK');
        }
    });
});
