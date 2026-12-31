import { test, expect } from '../fixtures/auth.fixture';

test.describe('Buyer - Navigasi Modul Belanja', () => {
    test('pembeli dapat mengakses keranjang, wishlist, pesanan, komplain, dan ulasan', async ({ buyerPage }) => {
        const routes: Array<{ url: string; heading: RegExp }> = [
            { url: '/buyer/cart-items', heading: /Keranjang Belanja/i },
            { url: '/buyer/wishlists', heading: /Wishlist Saya/i },
            { url: '/buyer/orders', heading: /Pesanan Saya/i },
            { url: '/buyer/complaints', heading: /Komplain Saya/i },
            { url: '/buyer/reviews', heading: /Ulasan Saya/i },
        ];

        for (const item of routes) {
            await buyerPage.goto(item.url);
            await expect(buyerPage.getByRole('heading', { name: item.heading })).toBeVisible();
        }
    });
});
