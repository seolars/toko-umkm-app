import { expect, type Locator, type Page } from '@playwright/test';

export class DashboardPage {
    readonly page: Page;
    readonly brandLink: Locator;
    readonly sidebar: Locator;
    readonly alertBox: Locator;

    constructor(page: Page) {
        this.page = page;
        this.brandLink = page.getByRole('link', { name: /TokoKita/i });
        this.sidebar = page.locator('aside');
        this.alertBox = page.locator('[role="alert"]');
    }

    async goto(): Promise<void> {
        await this.page.goto('/dashboard');
        await expect(this.brandLink).toBeVisible();
    }

    async clickSidebarMenu(label: string): Promise<void> {
        await this.sidebar.getByRole('link', { name: label, exact: true }).click();
    }

    async expectFlashMessage(text: string | RegExp): Promise<void> {
        await expect(this.alertBox.first()).toContainText(text);
    }
}
