import { test, expect, attachPageGuards, assertCleanPageGuards } from '../support/test-fixtures.mjs';
import {
    loginAsAdmin,
    loginAsSuperadmin,
    loginAsGuest,
    readSeedMeta,
    expectNoHorizontalOverflow,
} from '../support/ui-helpers.mjs';

async function collectAndVerifyRouteUi(page, urlPath) {
    await page.setViewportSize({ width: 1440, height: 900 });
    const resp = await page.goto(urlPath, { waitUntil: 'load' });
    expect(resp?.status(), `Status tidak valid pada ${urlPath}`).toBeLessThan(400);
    await expectNoHorizontalOverflow(page, `${urlPath} (desktop)`);

    const audit = await page.evaluate(() => {
        // 1. Cek elemen input/select native yang masih terlihat oleh user
        const visibleNativeSelects = Array.from(document.querySelectorAll('select')).filter((el) => {
            const cs = getComputedStyle(el);
            return el.offsetParent !== null && cs.display !== 'none' && cs.visibility !== 'hidden';
        }).length;

        const visibleNativePickers = Array.from(
            document.querySelectorAll('input[type="date"], input[type="time"], input[type="datetime-local"], input[type="color"], dialog')
        ).filter((el) => {
            const cs = getComputedStyle(el);
            return el.offsetParent !== null && cs.display !== 'none' && cs.visibility !== 'hidden';
        }).length;

        // 2. Kumpulkan seluruh anchor untuk dicek keaktifannya
        const links = Array.from(document.querySelectorAll('a')).map((a) => ({
            href: (a.getAttribute('href') || '').trim(),
            resolved: a.href || '',
            hasOnclick: !!a.getAttribute('onclick'),
            text: (a.innerText || a.getAttribute('aria-label') || '').trim().slice(0, 50),
        }));

        return { visibleNativeSelects, visibleNativePickers, links };
    });

    expect(audit.visibleNativeSelects, `Native <select> terlihat pada ${urlPath}`).toBe(0);
    expect(audit.visibleNativePickers, `Native date/time picker terlihat pada ${urlPath}`).toBe(0);

    await page.setViewportSize({ width: 390, height: 844 });
    await page.waitForTimeout(150);
    await expectNoHorizontalOverflow(page, `${urlPath} (mobile)`);

    return audit.links;
}

async function assertAllInternalLinksHealthy(page, collectedLinks, origin, alreadyVisited = new Set()) {
    const internalTargets = new Set();
    for (const l of collectedLinks) {
        if (l.href === '' || l.href === '#') {
            throw new Error(`Ditemukan link kosong/mati ("${l.href}") pada teks "${l.text}"`);
        }
        if (l.href.toLowerCase().startsWith('javascript:')) {
            throw new Error(`Ditemukan href javascript: ("${l.href}") pada teks "${l.text}"`);
        }
        if (l.href.startsWith('#') || l.href.startsWith('mailto:') || l.href.startsWith('tel:')) {
            continue;
        }
        try {
            const parsed = new URL(l.resolved);
            const pathWithQuery = parsed.pathname + parsed.search;
            if (
                parsed.origin === origin &&
                !parsed.pathname.includes('/logout') &&
                !parsed.pathname.includes('/auth/google') &&
                !alreadyVisited.has(pathWithQuery)
            ) {
                internalTargets.add(pathWithQuery);
            }
        } catch {}
    }

    for (const target of internalTargets) {
        const res = await page.request.get(target, { timeout: 15_000 });
        expect(res.status(), `Broken internal link ${target} -> HTTP ${res.status()}`).toBeLessThan(400);
        alreadyVisited.add(target);
    }
}

test.describe('06. Audit Keaktifan Hyperlink, Otorisasi Role, Responsivitas & Anti-Default Style', () => {
    test('TC-06.1: Semua hyperlink aktif, nol style default sistem, dan nol overflow di seluruh role', async ({ browser }) => {
        test.setTimeout(180_000);
        const meta = readSeedMeta();
        const origin = new URL(test.info().project.use.baseURL || 'http://127.0.0.1:8788').origin;

        // 1. GUEST ROUTES
        const guestCtx = await browser.newContext();
        const gp = await guestCtx.newPage();
        const gGuards = attachPageGuards(gp);
        try {
            await loginAsGuest(gp);
            const guestRoutes = [
                '/',
                '/akomodasi',
                '/paket-corporate',
                '/pesanan',
                `/reservasi/overview/${meta.cabinPinusId}`,
                `/reservasi/metode-pembayaran/${meta.cabinPinusId}`,
                '/reservasi/konfirmasi?booking_no=LND-E2E-PENDING',
                '/payment/qris?no_pesanan=LND-E2E-PENDING',
                '/payment/virtual-account?no_pesanan=LND-E2E-PENDING',
                '/payment/e-wallet?no_pesanan=LND-E2E-PENDING',
                '/payment/atm?no_pesanan=LND-E2E-PENDING',
                '/payment/minimarket?no_pesanan=LND-E2E-PENDING',
                '/admin/login',
                '/admin/register',
                '/superadmin/login',
            ];
            const guestVisited = new Set(guestRoutes);
            const guestLinks = [];
            for (const route of guestRoutes) {
                guestLinks.push(...(await collectAndVerifyRouteUi(gp, route)));
            }
            await assertAllInternalLinksHealthy(gp, guestLinks, origin, guestVisited);
        } finally {
            assertCleanPageGuards(gGuards);
            await guestCtx.close();
        }

        // 2. ADMIN ROUTES
        const adminCtx = await browser.newContext();
        const ap = await adminCtx.newPage();
        const aGuards = attachPageGuards(ap);
        try {
            await loginAsAdmin(ap);
            const adminRoutes = [
                '/admin/dashboard',
                '/admin/unit',
                '/admin/corporate',
                '/admin/pesanan',
                '/admin/reschedule',
                '/admin/pelanggan',
                '/admin/tanggal',
            ];
            const adminVisited = new Set(adminRoutes);
            const adminLinks = [];
            for (const route of adminRoutes) {
                adminLinks.push(...(await collectAndVerifyRouteUi(ap, route)));
            }
            await assertAllInternalLinksHealthy(ap, adminLinks, origin, adminVisited);
        } finally {
            assertCleanPageGuards(aGuards);
            await adminCtx.close();
        }

        // 3. SUPERADMIN ROUTES
        const superCtx = await browser.newContext();
        const sp = await superCtx.newPage();
        const sGuards = attachPageGuards(sp);
        try {
            await loginAsSuperadmin(sp);
            const superRoutes = ['/superadmin/dashboard'];
            const superVisited = new Set(superRoutes);
            const superLinks = await collectAndVerifyRouteUi(sp, '/superadmin/dashboard');
            await assertAllInternalLinksHealthy(sp, superLinks, origin, superVisited);
        } finally {
            assertCleanPageGuards(sGuards);
            await superCtx.close();
        }
    });

    test('TC-06.2: Otorisasi lintas role (Guest & Admin tidak bisa mengakses portal Superadmin; Guest tidak bisa mengakses portal Admin)', async ({ browser }) => {
        const guestCtx = await browser.newContext();
        const adminCtx = await browser.newContext();
        const gp = await guestCtx.newPage();
        const ap = await adminCtx.newPage();

        try {
            // Guest dilarang masuk /admin/* & /superadmin/dashboard
            await gp.goto('/admin/pesanan', { waitUntil: 'load' });
            await expect(gp).toHaveURL(/\/admin\/login/);

            await gp.goto('/superadmin/dashboard', { waitUntil: 'load' });
            await expect(gp).toHaveURL(/\/superadmin\/login/);

            // Admin biasa login -> dilarang masuk /superadmin/dashboard
            await loginAsAdmin(ap);
            await ap.goto('/superadmin/dashboard', { waitUntil: 'load' });
            await expect(ap).not.toHaveURL(/\/superadmin\/dashboard/);
        } finally {
            await guestCtx.close();
            await adminCtx.close();
        }
    });
});
