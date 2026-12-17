import { test as base, expect } from '@playwright/test';

/**
 * Pasang penjaga otomatis pada setiap Playwright Page:
 * - Menolak kemunculan native browser dialog (alert/confirm/prompt)
 * - Menolak uncaught JS exception (pageerror)
 * - Mencatat response server >= 500
 */
export function attachPageGuards(page, trackers = null) {
    const state = trackers || {
        nativeDialogs: [],
        pageErrors: [],
        serverErrors: [],
    };

    page.on('dialog', async (dialog) => {
        state.nativeDialogs.push({
            url: page.url(),
            type: dialog.type(),
            message: dialog.message(),
        });
        await dialog.dismiss();
    });

    page.on('pageerror', (err) => {
        state.pageErrors.push({
            url: page.url(),
            message: err.message,
        });
    });

    page.on('response', (res) => {
        if (res.status() >= 500) {
            state.serverErrors.push({
                url: res.url(),
                status: res.status(),
            });
        }
    });

    return state;
}

export function assertCleanPageGuards(state) {
    expect(state.nativeDialogs, `Native dialog terdeteksi: ${JSON.stringify(state.nativeDialogs)}`).toEqual([]);
    expect(state.pageErrors, `Uncaught pageerror terdeteksi: ${JSON.stringify(state.pageErrors)}`).toEqual([]);
    expect(state.serverErrors, `Server 5xx terdeteksi: ${JSON.stringify(state.serverErrors)}`).toEqual([]);
}

export const test = base.extend({
    page: async ({ page }, use) => {
        const state = attachPageGuards(page);
        await use(page);
        assertCleanPageGuards(state);
    },
});

export { expect };
