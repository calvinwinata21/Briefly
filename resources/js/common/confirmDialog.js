/**
 * Custom Confirm Dialog — Native <dialog> modal replacement for window.confirm().
 *
 * Usage:
 *   import { confirmAction } from './common/confirmDialog.js';
 *
 *   confirmAction({
 *       title: 'Hapus Riwayat?',
 *       message: 'Semua data draf terkait akan dihapus permanen.',
 *       confirmText: 'Ya, Hapus',
 *       cancelText: 'Batal',
 *       variant: 'danger',  // 'danger' | 'warning' | 'info'
 *   }).then(confirmed => { if (confirmed) form.submit(); });
 */

let dialog = null;

function getOrCreateDialog() {
    if (dialog) return dialog;

    dialog = document.createElement('dialog');
    dialog.id = 'briefly-confirm-dialog';
    dialog.setAttribute('closedby', 'any');
    dialog.setAttribute('aria-labelledby', 'confirm-dialog-title');
    dialog.setAttribute('aria-describedby', 'confirm-dialog-message');

    dialog.innerHTML = `
        <div class="confirm-dialog-panel">
            <div class="confirm-dialog-icon-wrapper" id="confirm-dialog-icon-wrapper">
                <svg id="confirm-dialog-icon" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="confirm-dialog-body">
                <h1 id="confirm-dialog-title" class="confirm-dialog-title">Konfirmasi</h1>
                <p id="confirm-dialog-message" class="confirm-dialog-message">Apakah Anda yakin?</p>
            </div>
            <form method="dialog" class="confirm-dialog-actions">
                <button type="submit" value="cancel" id="confirm-dialog-cancel" class="confirm-dialog-btn confirm-dialog-btn-cancel" autofocus>
                    Batal
                </button>
                <button type="submit" value="confirm" id="confirm-dialog-confirm" class="confirm-dialog-btn confirm-dialog-btn-confirm">
                    Konfirmasi
                </button>
            </form>
        </div>
    `;

    document.body.appendChild(dialog);

    if (!('closedBy' in HTMLDialogElement.prototype)) {
        const outside = (e, dlg) => {
            const r = dlg.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        };
        let pressedOutside = false;
        dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e, dialog); });
        dialog.addEventListener('pointerup', (e) => {
            if (pressedOutside && outside(e, dialog)) dialog.close();
        });
    }

    return dialog;
}

/**
 * Show a custom confirm dialog.
 *
 * @param {object} options
 * @param {string} options.title
 * @param {string} options.message
 * @param {string} [options.confirmText='Ya, Hapus']
 * @param {string} [options.cancelText='Batal']
 * @param {'danger'|'warning'|'info'} [options.variant='danger']
 * @returns {Promise<boolean>}
 */
export function confirmAction({
    title = 'Konfirmasi',
    message = 'Apakah Anda yakin?',
    confirmText = 'Ya, Hapus',
    cancelText = 'Batal',
    variant = 'danger',
} = {}) {
    const el = getOrCreateDialog();

    // Set content
    el.querySelector('#confirm-dialog-title').textContent = title;
    el.querySelector('#confirm-dialog-message').textContent = message;
    el.querySelector('#confirm-dialog-confirm').textContent = confirmText;
    el.querySelector('#confirm-dialog-cancel').textContent = cancelText;

    // Set variant
    const iconWrapper = el.querySelector('#confirm-dialog-icon-wrapper');
    const icon = el.querySelector('#confirm-dialog-icon');
    const confirmBtn = el.querySelector('#confirm-dialog-confirm');

    // Reset classes
    iconWrapper.className = 'confirm-dialog-icon-wrapper';
    confirmBtn.className = 'confirm-dialog-btn confirm-dialog-btn-confirm';

    if (variant === 'danger') {
        iconWrapper.classList.add('confirm-icon-danger');
        confirmBtn.classList.add('confirm-btn-danger');
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />';
    } else if (variant === 'warning') {
        iconWrapper.classList.add('confirm-icon-warning');
        confirmBtn.classList.add('confirm-btn-warning');
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />';
    } else {
        iconWrapper.classList.add('confirm-icon-info');
        confirmBtn.classList.add('confirm-btn-info');
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />';
    }

    return new Promise((resolve) => {
        el.returnValue = '';
        el.showModal();

        el.addEventListener('close', function handler() {
            el.removeEventListener('close', handler);
            const confirmed = el.returnValue === 'confirm';
            el.returnValue = '';
            resolve(confirmed);
        });
    });
}

/**
 * Initialize all delete forms to use the custom confirm dialog.
 * Replaces inline onsubmit="return confirm(...)".
 */
export function initConfirmDialogs() {
    document.querySelectorAll('[data-confirm]').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const title = form.dataset.confirmTitle || 'Hapus Riwayat?';
            const message = form.dataset.confirm;
            const confirmText = form.dataset.confirmButton || 'Ya, Hapus';
            const variant = form.dataset.confirmVariant || 'danger';

            confirmAction({ title, message, confirmText, variant }).then(confirmed => {
                if (confirmed) {
                    form.submit();
                }
            });
        });
    });
}
