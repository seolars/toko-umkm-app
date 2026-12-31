---
name: laravel-e2e-testing
description: >-
  Panduan penulisan test end-to-end (E2E) menggunakan Playwright TypeScript untuk
  proyek TokoKita: struktur folder tests/e2e/, konvensi penamaan .spec.ts per
  modul, fixture login per role (admin, seller, buyer), helper pengambilan akun
  seeder dari database, serta pola Page Object Model (POM) untuk LoginPage dan
  DashboardPage.
---

# Skill: Playwright E2E Testing untuk TokoKita

Gunakan skill ini setiap kali membuat atau memelihara pengujian end-to-end (E2E) berbasis **Playwright (TypeScript)** di proyek **TokoKita**.

Konfigurasi utama berada di [`playwright.config.ts`](../../../playwright.config.ts):
- `testDir`: `./tests/e2e`
- Browser: **Chromium (`Desktop Chrome`)** saja
- `baseURL`: `process.env.APP_URL || 'http://127.0.0.1:8000'`
- Artefak: `trace: 'on'`, `screenshot: 'only-on-failure'`, `video: 'on'`
- Laporan HTML: `docs/testing/playwright-report/`
- Output test: `docs/testing/test-results/`

---

## 1. Struktur Folder `tests/e2e/`

Pisahkan pengujian berdasarkan peran/modul, serta kelompokkan kode yang dapat dipakai ulang ke dalam `fixtures/`, `helpers/`, dan `pages/`:

```text
tests/e2e/
├── fixtures/
│   └── auth.fixture.ts          # Fixture login otomatis per role (adminPage, sellerPage, buyerPage)
├── helpers/
│   └── seeder-accounts.ts       # Helper mengambil akun dummy seeder dari DB / PHP Artisan
├── pages/
│   ├── login.page.ts            # Page Object untuk halaman /login
│   └── dashboard.page.ts        # Page Object untuk halaman /dashboard & navigasi sidebar
├── auth/
│   └── auth-login.spec.ts       # Test login, logout, validasi gagal login
├── admin/
│   ├── admin-categories.spec.ts
│   ├── admin-banners.spec.ts
│   ├── admin-couriers.spec.ts
│   ├── admin-shipping-rates.spec.ts
│   ├── admin-stores.spec.ts
│   ├── admin-users.spec.ts
│   ├── admin-payout-requests.spec.ts
│   └── admin-audit-logs.spec.ts
├── seller/
│   ├── seller-store.spec.ts
│   ├── seller-products.spec.ts
│   ├── seller-vouchers.spec.ts
│   ├── seller-expenses.spec.ts
│   ├── seller-stock-movements.spec.ts
│   ├── seller-orders.spec.ts
│   ├── seller-complaints.spec.ts
│   └── seller-wallet.spec.ts
├── buyer/
│   ├── buyer-addresses.spec.ts
│   ├── buyer-cart.spec.ts
│   ├── buyer-wishlists.spec.ts
│   ├── buyer-orders.spec.ts
│   ├── buyer-complaints.spec.ts
│   └── buyer-reviews.spec.ts
└── smoke.spec.ts                # Smoke test ketersediaan aplikasi
```

---

## 2. Konvensi Penamaan File `.spec.ts`

1. Gunakan format **`{role}-{modul-kebab-case}.spec.ts`** agar selaras dengan URL `kebab-case` di [`routes/web.php`](../../../routes/web.php).
   - Contoh benar: `admin-shipping-rates.spec.ts`, `seller-stock-movements.spec.ts`, `buyer-addresses.spec.ts`.
   - Hindari spasi, huruf kapital, atau nama umum seperti `test1.spec.ts`.
2. Gunakan `test.describe()` dalam Bahasa Indonesia yang jelas menyebut modul & skenario.
   ```ts
   test.describe('Admin - CRUD Kategori Produk', () => {
       test('dapat menambah, mengubah, dan menghapus kategori', async ({ adminPage }) => {
           // ...
       });
   });
   ```
3. Gunakan selector yang tangguh dan semantik:
   - Prioritas 1: `getByRole()`, `getByLabel()`, `getByPlaceholder()`, `getByText()`.
   - Prioritas 2: `locator('input[name="..."]')` untuk form Laravel Blade.
   - Hindari selector rapuh berbasis urutan CSS dalam (`div > div > span:nth-child(3)`).

---

## 3. Helper Pengambilan Akun Seeder (`helpers/seeder-accounts.ts`)

Ambil akun seeder (`admin`, `seller`, `buyer`) secara dinamis dari database `tokokita` melalui `php artisan tinker` atau gunakan akun default seeder (`password` untuk semua akun dummy).

```ts
import { execSync } from 'node:child_process';

export type UserRole = 'admin' | 'seller' | 'buyer';

export interface SeededAccount {
    email: string;
    password: string;
    name: string;
    role: UserRole;
}

const DEFAULT_PASSWORD = process.env.E2E_SEED_PASSWORD || 'password';

/**
 * Mengambil satu akun aktif dari database berdasarkan role.
 * Membutuhkan PHP & MySQL (database tokokita) dalam keadaan aktif.
 */
export function getSeededAccount(role: UserRole): SeededAccount {
    const command = `php artisan tinker --execute="\\$u = App\\Models\\User::where('role','${role}')->where('is_active',true)->first(); echo json_encode(\\$u ? ['email'=>\\$u->email,'name'=>\\$u->name,'role'=>'${role}'] : null);"`;

    try {
        const raw = execSync(command, { encoding: 'utf8' }).trim();
        const lines = raw.split(/\r?\n/);
        const jsonLine = lines[lines.length - 1];
        const parsed = JSON.parse(jsonLine);

        if (parsed?.email) {
            return {
                email: parsed.email,
                name: parsed.name,
                role,
                password: DEFAULT_PASSWORD,
            };
        }
    } catch {
        // Fallback jika CLI DB tidak dapat diakses dari proses test runner
    }

    const fallbacks: Record<UserRole, SeededAccount> = {
        admin: {
            email: process.env.E2E_ADMIN_EMAIL || 'admin@tokokita.id',
            name: 'Admin TokoKita',
            role: 'admin',
            password: DEFAULT_PASSWORD,
        },
        seller: {
            email: process.env.E2E_SELLER_EMAIL || 'seller1@tokokita.id',
            name: 'Penjual UMKM',
            role: 'seller',
            password: DEFAULT_PASSWORD,
        },
        buyer: {
            email: process.env.E2E_BUYER_EMAIL || 'buyer1@tokokita.id',
            name: 'Pembeli Umum',
            role: 'buyer',
            password: DEFAULT_PASSWORD,
        },
    };

    return fallbacks[role];
}
```

> **Catatan Windows PowerShell:** Hindari menulis kredensial rahasia langsung di file test. Gunakan `process.env.E2E_*` jika ingin menimpa email/password default seeder.

---

## 4. Pola Page Object Model (`pages/`)

Bungkus halaman yang paling sering dipakai ulang agar perubahan UI (misal label tombol atau struktur layout) cukup diperbaiki di satu tempat.

### 4.1 `pages/login.page.ts`

```ts
import { expect, type Locator, type Page } from '@playwright/test';

export class LoginPage {
    readonly page: Page;
    readonly emailInput: Locator;
    readonly passwordInput: Locator;
    readonly submitButton: Locator;
    readonly rememberCheckbox: Locator;

    constructor(page: Page) {
        this.page = page;
        this.emailInput = page.locator('input[name="email"]');
        this.passwordInput = page.locator('input[name="password"]');
        this.rememberCheckbox = page.locator('input[name="remember"]');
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

    async expectValidationError(): Promise<void> {
        await expect(this.page.locator('form')).toContainText(/salah|credentials|tidak sesuai/i);
    }
}
```

### 4.2 `pages/dashboard.page.ts`

```ts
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
```

---

## 5. Fixture Login per Role (`fixtures/auth.fixture.ts`)

Gunakan custom fixture Playwright agar setiap test cukup meminta `{ adminPage }`, `{ sellerPage }`, atau `{ buyerPage }` tanpa menulis ulang alur login di setiap file `.spec.ts`.

```ts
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
```

### Contoh Penggunaan di File Test

```ts
import { test, expect } from '../fixtures/auth.fixture';
import { DashboardPage } from '../pages/dashboard.page';

test.describe('Admin - Navigasi Kategori Produk', () => {
    test('admin dapat membuka halaman daftar kategori dari sidebar', async ({ adminPage }) => {
        const dashboard = new DashboardPage(adminPage);

        await dashboard.clickSidebarMenu('Kategori Produk');
        await expect(adminPage).toHaveURL(/\/admin\/categories$/);
        await expect(adminPage.getByRole('heading', { name: 'Kategori Produk' })).toBeVisible();
    });
});
```

---

## 6. Praktik Terbaik & Perintah Eksekusi

1. **Idempotensi Data Test:**
   - Saat menguji `create`/`update`/`delete`, gunakan sufiks unik (misal `Date.now()`) pada nama/kode/SKU agar tidak bentrok dengan constraint `unique` di database.
   - Hapus data yang dibuat saat akhir test (atau jalankan `/db-reset` sebelum suite penuh).
2. **Isolasi Role (Negative Test):**
   - Pastikan menguji proteksi middleware `role:*` — misalnya `buyerPage` mengakses `/admin/categories` harus mendapat status `403`.
3. **Menjalankan Test & Melihat Laporan:**
   ```bash
   # Jalankan semua test E2E (pastikan server Laravel berjalan di http://127.0.0.1:8000)
   npm run test:e2e

   # Jalankan 1 file spesifik
   npx playwright test tests/e2e/smoke.spec.ts

   # Buka laporan HTML beserta trace, screenshot gagal, dan video
   npm run test:e2e:report
   ```
