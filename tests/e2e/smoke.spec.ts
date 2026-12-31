import { test, expect } from '@playwright/test';

test.describe('Smoke Test TokoKita', () => {
    test('halaman login tampil dengan benar', async ({ page }) => {
        await page.goto('/login');
        await expect(page.locator('input[name="email"]')).toBeVisible();
        await expect(page.locator('input[name="password"]')).toBeVisible();
    });
});
