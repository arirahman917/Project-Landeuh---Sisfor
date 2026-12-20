import { spawn } from 'node:child_process';
import path from 'node:path';

const rootDir = process.cwd();
const port = process.env.PLAYWRIGHT_PORT || '8788';
const baseUrl = process.env.PLAYWRIGHT_BASE_URL || `http://127.0.0.1:${port}`;
const dbPath = path.join(rootDir, 'tests', 'e2e', '.tmp', 'e2e.sqlite');

const server = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', 'public'], {
    cwd: rootDir,
    env: {
        ...process.env,
        APP_ENV: 'local',
        APP_URL: baseUrl,
        DB_CONNECTION: 'sqlite',
        DB_DATABASE: dbPath,
        SESSION_DRIVER: 'file',
        CACHE_STORE: 'array',
        QUEUE_CONNECTION: 'sync',
        MAIL_MAILER: 'array',
        CLOUDINARY_URL: '',
        FONNTE_TOKEN: '',
        MIDTRANS_IS_PRODUCTION: 'false',
        MIDTRANS_SERVER_KEY: '',
        MIDTRANS_CLIENT_KEY: '',
    },
    stdio: 'inherit',
});

function shutdown() {
    if (!server.killed) {
        server.kill('SIGTERM');
    }
    process.exit(0);
}

process.on('SIGINT', shutdown);
process.on('SIGTERM', shutdown);
server.on('exit', (code) => process.exit(code ?? 0));
