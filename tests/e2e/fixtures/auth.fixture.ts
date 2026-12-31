import { test as base, expect, type Page } from '@playwright/test';
import { getSeededAccount, type UserRole } from '../helpers/seeder-accounts';
import { LoginPage } from '../pages/login.page';

type AuthFixtures = {
    adminPage: Page;
    sellerPage: Page;
    buyerPage: Page;
};

async function loginAs(page: Page, role: UserRole): Promise<Page> {
    const account = getSeededAccount(role);
    const loginPage = new LoginPage(page);

    await loginPage.goto();
    await loginPage.login(account.email, account.password);
    await expect(page).not.toHaveURL(/\/login$/);

    return page;
}

export const test = base.extend<AuthFixtures>({
    adminPage: async ({ page }, use) => {
        await use(await loginAs(page, 'admin'));
    },
    sellerPage: async ({ page }, use) => {
        await use(await loginAs(page, 'seller'));
    },
    buyerPage: async ({ page }, use) => {
        await use(await loginAs(page, 'buyer'));
    },
});

export { expect };
