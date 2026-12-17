import fs from 'node:fs';
import { defineConfig } from '@playwright/test';

const E2E_PORT = Number(process.env.PLAYWRIGHT_PORT || 8788);
const BASE_URL = process.env.PLAYWRIGHT_BASE_URL || `http://127.0.0.1:${E2E_PORT}`;

function resolveExecutablePath() {
    if (process.env.PLAYWRIGHT_EXECUTABLE_PATH && fs.existsSync(process.env.PLAYWRIGHT_EXECUTABLE_PATH)) {
        return process.env.PLAYWRIGHT_EXECUTABLE_PATH;
    }
    const localAppData = process.env.LOCALAPPDATA || '';
    const candidates = [
        `${localAppData}\\ms-playwright\\chromium-1243\\chrome-win64\\chrome.exe`,
        `${localAppData}\\ms-playwright\\chromium_headless_shell-1243\\chrome-headless-shell-win64\\chrome-headless-shell.exe`,
        'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
        'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
    ];
    for (const c of candidates) {
        if (c && fs.existsSync(c)) {
            return c;
        }
    }
    return undefined;
}

const executablePath = resolveExecutablePath();

export default defineConfig({
    testDir: './tests/e2e/specs',
    fullyParallel: false,
    workers: 1,
    forbidOnly: !!process.env.CI,
    retries: process.env.CI ? 1 : 0,
    timeout: 120_000,
    expect: {
        timeout: 15_000,
    },
    reporter: [
        ['list'],
        ['html', { open: 'never', outputFolder: 'playwright-report' }],
    ],
    globalSetup: './tests/e2e/support/global-setup.mjs',
    use: {
        baseURL: BASE_URL,
        viewport: { width: 1440, height: 900 },
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
        video: 'off',
        launchOptions: executablePath ? { executablePath } : {},
    },
    projects: [
        {
            name: 'chromium',
            use: {
                browserName: 'chromium',
            },
        },
    ],
    webServer: {
        command: 'node tests/e2e/support/e2e-server.mjs',
        url: `${BASE_URL}/up`,
        reuseExistingServer: false,
        timeout: 30_000,
        env: {
            ...process.env,
            PLAYWRIGHT_PORT: String(E2E_PORT),
            PLAYWRIGHT_BASE_URL: BASE_URL,
        },
    },
});
