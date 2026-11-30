/**
 * Global Toast Notification & Session Flash Alert Utility
 * Supports Light Mode & Dark Mode seamlessly.
 */
export function showToast(message, type = 'info', duration = 4500) {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.setAttribute('role', 'region');
        container.setAttribute('aria-label', 'Notifikasi');
        container.setAttribute('aria-live', 'polite');
        document.body.appendChild(container);
    }

    const variantMap = {
        success: {
            cls: 'toast-success',
            label: 'Berhasil',
            icon: '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
        },
        warning: {
            cls: 'toast-warning',
            label: 'Peringatan',
            icon: '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
        },
        error: {
            cls: 'toast-error',
            label: 'Gagal',
            icon: '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>',
        },
        info: {
            cls: 'toast-info',
            label: 'Informasi',
            icon: '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        },
    };

    const variant = variantMap[type] || variantMap.info;

    const toast = document.createElement('div');
    toast.className = `toast-message toast-card ${variant.cls}`;
    toast.setAttribute('role', 'status');

    toast.innerHTML = `
        <div class="toast-icon-badge">${variant.icon}</div>
        <div class="toast-content">
            <div class="toast-title">${variant.label}</div>
            <div class="toast-body"></div>
        </div>
        <button type="button" class="toast-close" aria-label="Tutup notifikasi">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    `;

    toast.querySelector('.toast-body').textContent = message;

    const dismiss = () => {
        if (!toast.isConnected) return;
        toast.classList.add('toast-leaving');
        setTimeout(() => toast.remove(), 220);
    };

    toast.querySelector('.toast-close').addEventListener('click', dismiss);

    container.appendChild(toast);

    let timerId = null;
    const startTimer = () => {
        if (duration <= 0) return;
        timerId = setTimeout(() => {
            if (toast.matches(':hover') || toast.contains(document.activeElement)) {
                return;
            }
            dismiss();
        }, duration);
    };

    const clearTimer = () => {
        if (timerId) {
            clearTimeout(timerId);
            timerId = null;
        }
    };

    toast.addEventListener('mouseenter', clearTimer);
    toast.addEventListener('mouseleave', startTimer);
    toast.addEventListener('focusin', clearTimer);
    toast.addEventListener('focusout', startTimer);

    startTimer();
}

/**
 * Initialize dismissible behavior on server-rendered session flash alerts.
 */
export function initFlashAlerts() {
    document.querySelectorAll('.session-flash-alert').forEach((alertEl) => {
        const closeBtn = alertEl.querySelector('.flash-close-btn');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                alertEl.classList.add('flash-leaving');
                setTimeout(() => alertEl.remove(), 200);
            });
        }
    });
}
