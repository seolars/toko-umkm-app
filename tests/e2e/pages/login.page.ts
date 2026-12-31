import { expect, type Locator, type Page } from '@playwright/test';

export class LoginPage {
    readonly page: Page;
    readonly emailInput: Locator;
    readonly passwordInput: Locator;
    readonly submitButton: Locator;

    constructor(page: Page) {
        this.page = page;
        this.emailInput = page.locator('input[name="email"]');
        this.passwordInput = page.locator('input[name="password"]');
        this.submitButton = page.locator('button[type="submit"]');
    }

    async goto(): Promise<void> {
        await this.page.goto('/login');
        await expect(this.emailInput).toBeVisible();
    }

    async login(email: string, password: string): Promise<void> {
        await this.emailInput.fill(email);
        await this.passwordInput.fill(password);
        await this.submitButton.click();
    }

    async expectLoginFailed(): Promise<void> {
        await expect(this.page).toHaveURL(/\/login$/);
        await expect(this.page.locator('form')).toContainText(/do not match|salah|credentials|tidak sesuai/i);
    }
}
