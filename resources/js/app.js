import { initSharedShell } from './modules/shared-shell';

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSharedShell);
} else {
    initSharedShell();
}
