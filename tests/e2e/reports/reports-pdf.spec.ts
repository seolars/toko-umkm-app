import fs from 'node:fs';
import path from 'node:path';
import { test, expect } from '../fixtures/auth.fixture';

const PDF_OUTPUT_DIR = path.resolve(process.cwd(), 'docs/testing/pdf-output');

test.describe('Verifikasi Seluruh Fitur Cetak Laporan PDF', () => {
    test.beforeAll(() => {
        fs.mkdirSync(PDF_OUTPUT_DIR, { recursive: true });
    });

    test('penjual dapat membuka pusat laporan dan mencetak RPT-01 s.d. RPT-09 ke PDF', async ({ sellerPage }) => {
        await sellerPage.goto('/seller/reports');
        await expect(sellerPage.getByRole('heading', { name: /Pusat Laporan PDF Toko UMKM/i })).toBeVisible();

        const startDate = '2026-10-01';
        const endDate = '2026-12-31';

        for (let i = 1; i <= 9; i++) {
            const code = `RPT-0${i}`;
            const url = `/seller/reports/${code}/pdf?start_date=${startDate}&end_date=${endDate}`;
            const response = await sellerPage.request.get(url);

            expect(response.status(), `${code} harus mengembalikan HTTP 200`).toBe(200);
            expect(response.headers()['content-type']).toContain('application/pdf');

            const disposition = response.headers()['content-disposition'] || '';
            const match = disposition.match(/filename="?([^"]+)"?/i);
            const filename = match ? match[1] : `${code.toLowerCase()}.pdf`;

            expect(filename.toLowerCase()).toContain(code.toLowerCase());
            expect(filename.toLowerCase().endsWith('.pdf')).toBe(true);

            const body = await response.body();
            expect(body.subarray(0, 5).toString('ascii')).toBe('%PDF-');
            expect(body.length).toBeGreaterThan(1000);

            fs.writeFileSync(path.join(PDF_OUTPUT_DIR, filename), body);
        }
    });

    test('admin dapat membuka pusat laporan dan mencetak RPT-10 s.d. RPT-12 ke PDF', async ({ adminPage }) => {
        await adminPage.goto('/admin/reports');
        await expect(adminPage.getByRole('heading', { name: /Pusat Laporan PDF Platform/i })).toBeVisible();

        const startDate = '2026-10-01';
        const endDate = '2026-12-31';

        for (const code of ['RPT-10', 'RPT-11', 'RPT-12']) {
            const url = `/admin/reports/${code}/pdf?start_date=${startDate}&end_date=${endDate}`;
            const response = await adminPage.request.get(url);

            expect(response.status(), `${code} harus mengembalikan HTTP 200`).toBe(200);
            expect(response.headers()['content-type']).toContain('application/pdf');

            const disposition = response.headers()['content-disposition'] || '';
            const match = disposition.match(/filename="?([^"]+)"?/i);
            const filename = match ? match[1] : `${code.toLowerCase()}.pdf`;

            expect(filename.toLowerCase()).toContain(code.toLowerCase());
            expect(filename.toLowerCase().endsWith('.pdf')).toBe(true);

            const body = await response.body();
            expect(body.subarray(0, 5).toString('ascii')).toBe('%PDF-');
            expect(body.length).toBeGreaterThan(1000);

            fs.writeFileSync(path.join(PDF_OUTPUT_DIR, filename), body);
        }
    });

    test('penjual dapat mencetak Invoice PDF dan Label Pengiriman PDF dari detail pesanan', async ({ sellerPage }) => {
        await sellerPage.goto('/seller/orders');
        const firstProcessLink = sellerPage.locator('tbody tr').first().getByRole('link', { name: 'Proses' });
        await expect(firstProcessLink).toBeVisible();
        await firstProcessLink.click();

        const invoiceHref = await sellerPage.getByRole('link', { name: 'Cetak Invoice PDF' }).getAttribute('href');
        const slipHref = await sellerPage.getByRole('link', { name: 'Cetak Label Pengiriman PDF' }).getAttribute('href');

        expect(invoiceHref).toBeTruthy();
        expect(slipHref).toBeTruthy();

        const invoiceRes = await sellerPage.request.get(invoiceHref!);
        expect(invoiceRes.status()).toBe(200);
        expect(invoiceRes.headers()['content-type']).toContain('application/pdf');
        const invName = (invoiceRes.headers()['content-disposition'] || '').match(/filename="?([^"]+)"?/i)?.[1] || 'invoice.pdf';
        expect(invName.toLowerCase()).toContain('invoice-');
        expect(invName.toLowerCase().endsWith('.pdf')).toBe(true);
        const invBody = await invoiceRes.body();
        expect(invBody.subarray(0, 5).toString('ascii')).toBe('%PDF-');
        fs.writeFileSync(path.join(PDF_OUTPUT_DIR, `seller-${invName}`), invBody);

        const slipRes = await sellerPage.request.get(slipHref!);
        expect(slipRes.status()).toBe(200);
        expect(slipRes.headers()['content-type']).toContain('application/pdf');
        const slipName = (slipRes.headers()['content-disposition'] || '').match(/filename="?([^"]+)"?/i)?.[1] || 'label-pengiriman.pdf';
        expect(slipName.toLowerCase()).toContain('label-pengiriman-');
        expect(slipName.toLowerCase().endsWith('.pdf')).toBe(true);
        const slipBody = await slipRes.body();
        expect(slipBody.subarray(0, 5).toString('ascii')).toBe('%PDF-');
        fs.writeFileSync(path.join(PDF_OUTPUT_DIR, slipName), slipBody);
    });

    test('pembeli dapat mencetak Invoice PDF dari detail pesanan miliknya', async ({ buyerPage }) => {
        await buyerPage.goto('/buyer/orders');
        const firstDetailLink = buyerPage.locator('tbody tr').first().getByRole('link', { name: 'Detail' });
        await expect(firstDetailLink).toBeVisible();
        await firstDetailLink.click();

        const invoiceHref = await buyerPage.getByRole('link', { name: 'Cetak Invoice PDF' }).getAttribute('href');
        expect(invoiceHref).toBeTruthy();

        const invoiceRes = await buyerPage.request.get(invoiceHref!);
        expect(invoiceRes.status()).toBe(200);
        expect(invoiceRes.headers()['content-type']).toContain('application/pdf');
        const invName = (invoiceRes.headers()['content-disposition'] || '').match(/filename="?([^"]+)"?/i)?.[1] || 'buyer-invoice.pdf';
        expect(invName.toLowerCase()).toContain('invoice-');
        expect(invName.toLowerCase().endsWith('.pdf')).toBe(true);
        const invBody = await invoiceRes.body();
        expect(invBody.subarray(0, 5).toString('ascii')).toBe('%PDF-');
        fs.writeFileSync(path.join(PDF_OUTPUT_DIR, `buyer-${invName}`), invBody);
    });
});
