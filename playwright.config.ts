import { defineConfig, devices } from '@playwright/test';

/**
 * Konfigurasi Playwright E2E untuk aplikasi TokoKita.
 * - Menggunakan browser Chromium saja.
 * - Trace, screenshot saat gagal, dan video diaktifkan untuk setiap test.
 * - Laporan HTML disimpan di docs/testing/playwright-report/.
 */
export default defineConfig({
    testDir: './tests/e2e',
    timeout: 60000,
    expect: {
        timeout: 15000,
    },
    fullyParallel: true,
    forbidOnly: !!process.env.CI,
    retries: process.env.CI ? 2 : 0,
    workers: process.env.CI ? 1 : undefined,
    reporter: [
        ['list'],
        [
            'html',
            {
                outputFolder: 'docs/testing/playwright-report',
                open: 'never',
            },
        ],
    ],
    outputDir: 'docs/testing/test-results',
    use: {
        baseURL: process.env.APP_URL || 'http://127.0.0.1:8000',
        trace: 'on',
        screenshot: 'only-on-failure',
        video: 'on',
    },
    projects: [
        {
            name: 'chromium',
            use: { ...devices['Desktop Chrome'] },
        },
    ],
});
