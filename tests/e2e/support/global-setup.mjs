import { spawnSync } from 'node:child_process';
import path from 'node:path';

export default async function globalSetup() {
    const rootDir = process.cwd();
    const scriptPath = path.join(rootDir, 'tests', 'e2e', 'support', 'bootstrap-e2e-db.php');
    const res = spawnSync('php', [scriptPath], {
        cwd: rootDir,
        encoding: 'utf-8',
        stdio: 'pipe',
    });

    if (res.status !== 0) {
        console.error(res.stdout);
        console.error(res.stderr);
        throw new Error(`bootstrap-e2e-db.php failed with exit code ${res.status}`);
    }
    console.log(res.stdout.trim());
}
