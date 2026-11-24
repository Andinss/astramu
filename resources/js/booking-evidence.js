/* ------------------------------------------------------------------
   Unggah bukti peminjaman tanpa reload
   ------------------------------------------------------------------
   Berlaku untuk dua form di halaman detail booking:
   - sisi admin   : data-evidence-form="handover" (foto serah terima)
   - sisi peminjam: data-evidence-form="return"   (foto pengembalian)

   Server membalas JSON berisi potongan HTML baris yang sudah diperbarui,
   lalu JS mengganti baris itu di tempat (tanpa location.reload()).
------------------------------------------------------------------ */

const EVIDENCE_BADGE_STYLES = {
    done: 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200',
    pending:
        'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-800 border border-amber-200',
};

function showEvidenceNotice(message, ok = true) {
    document.querySelectorAll('[data-evidence-notice]').forEach((el) => el.remove());

    const box = document.createElement('div');
    box.dataset.evidenceNotice = '1';
    box.className =
        'fixed bottom-5 right-5 z-[10000] max-w-sm rounded-xl px-4 py-3 text-[12px] font-medium text-white shadow-xl ' +
        (ok ? 'bg-emerald-600' : 'bg-red-600');
    box.textContent = message;
    document.body.appendChild(box);

    window.setTimeout(() => box.remove(), 3500);
}

function refreshReturnNotice() {
    const card = document.getElementById('evidenceCard');
    const notice = document.getElementById('returnVerificationNotice');
    if (!card || !notice) {
        return;
    }

    const rows = Array.from(card.querySelectorAll('[data-detail-row]'));
    const allReturned = rows.length > 0 && rows.every((row) => row.dataset.returned === '1');

    notice.classList.toggle('hidden', !(card.dataset.bookingStatus === 'approved' && allReturned));
}

function refreshGroupBadges() {
    document.querySelectorAll('[data-date-group]').forEach((group) => {
        const rows = Array.from(group.querySelectorAll('[data-detail-row]'));
        const badge = group.querySelector('[data-group-badge]');
        if (!badge) {
            return;
        }

        const allReturned = rows.length > 0 && rows.every((row) => row.dataset.returned === '1');

        badge.textContent = allReturned ? 'Selesai' : 'Belum Selesai';
        badge.className = allReturned ? EVIDENCE_BADGE_STYLES.done : EVIDENCE_BADGE_STYLES.pending;
    });
}

document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-evidence-form')) {
        return;
    }

    event.preventDefault();

    const button = form.querySelector('button[type="submit"]');
    const originalHtml = button ? button.innerHTML : '';

    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="ri-loader-4-line animate-spin text-[15px]"></i><span>Mengunggah…</span>';
    }

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok || !data.ok) {
            showEvidenceNotice(data.message || 'Gagal mengunggah bukti. Coba lagi.', false);
            return;
        }

        const row = form.closest('[data-detail-row]');
        if (row && data.html) {
            row.outerHTML = data.html;
        }

        refreshGroupBadges();
        refreshReturnNotice();
        showEvidenceNotice(data.message || 'Bukti berhasil diunggah.', true);
    } catch (error) {
        showEvidenceNotice('Gagal mengunggah bukti. Periksa koneksi lalu coba lagi.', false);
    } finally {
        if (button && button.isConnected) {
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', refreshReturnNotice);
} else {
    refreshReturnNotice();
}
