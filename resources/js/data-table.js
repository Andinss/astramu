

const DEFAULT_PAGE_SIZES = [10, 25, 50, 100];
const DEFAULT_VISIBLE_PAGES = 5;

/* ------------------------------------------------------------------
   Reusable by-text search helper — satu fungsi "Cari" yang dipakai
   oleh semua tabel yang adornited oleh data-table.js (users,
   schedule, ...). Fungsi ini membaca teks dari baris tabel
   (textContent) lalu pencarian substring case-insensitive.

   Dipasangkan sebagai window.TableTextSearch supaya tabel/script
   lain juga bisa memakainya (matchesTextQuery, filterRowsByText,
   normalizeQuery).
------------------------------------------------------------------ */

function normalizeQuery(value) {
    return String(value == null ? '' : value).trim().toLowerCase();
}

function matchesTextQuery(row, query) {
    if (!row) return false;
    const q = normalizeQuery(query);
    if (!q) return true;
    return String(row.textContent || '').toLowerCase().includes(q);
}

function filterRowsByText(rows, query) {
    const q = normalizeQuery(query);
    if (!q) return rows.slice();
    return rows.filter((row) => matchesTextQuery(row, q));
}

window.TableTextSearch = {
    normalizeQuery,
    matchesTextQuery,
    filterRowsByText,
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('table[data-table]').forEach(enhanceTable);
});

function enhanceTable(table) {
    const tbody = table.querySelector('tbody');
    if (!tbody) return;

    // Snapshot baris data asli (baris <tr> yang punya minimal satu <td>).
    // Baris pesan/empty-state dari Blade (sel memakai colspan) dikecualikan
    // supaya tidak ikut dihitung sebagai data — "Total: 1" padahal kosong.
    const rows = Array.from(tbody.querySelectorAll('tr')).filter(
        (tr) => tr.querySelector('td') && !tr.querySelector('td[colspan]')
    );

    const parseSizes = (raw) =>
        String(raw || '')
            .split(',')
            .map((n) => parseInt(n, 10))
            .filter((n) => Number.isFinite(n) && n > 0);

    const cfg = {
        label: table.dataset.label || 'data',
        totalLabel: table.dataset.totalLabel || table.dataset.label || 'data',
        placeholder: table.dataset.searchPlaceholder || 'Cari data...',
        pageSize:
            parseInt(table.dataset.pageSize, 10) ||
            DEFAULT_PAGE_SIZES[0],
        pageSizes: parseSizes(table.dataset.pageSizes).length
            ? parseSizes(table.dataset.pageSizes)
            : DEFAULT_PAGE_SIZES,
    };

    const filters = table.parentNode
        ? table.parentNode.querySelector('[data-table-filters]')
        : null;

    const filterSelects = filters
        ? Array.from(filters.querySelectorAll('select[data-table-filter]'))
        : [];

    const state = {
        query: '',
        page: 1,
        pageSize: cfg.pageSize,
        filters: {},
    };

    // Nilai awal filter mengikuti opsi yang sedang terpilih.
    filterSelects.forEach((select) => {
        state.filters[select.dataset.tableFilter] = select.value;
    });

    const els = {};

    const searchBar = createSearchBar(cfg, state, els, filters);
    const footer = createFooter(cfg, state, els);

    const render = () => draw(tbody, table, rows, cfg, state, els, render);

    // Setelah baris dihapus via AJAX, keluarkan dari snapshot supaya
    // total & pagination langsung ikut berubah tanpa reload halaman.
    table.addEventListener("data-table:row-removed", (event) => {
        const removed = event.detail?.row;

        if (!removed) return;

        const index = rows.indexOf(removed);

        if (index !== -1) {
            rows.splice(index, 1);
        }

        render();
    });

    // Event wiring setelah `render` tersedia.
    els.input.addEventListener('input', () => {
        state.query = els.input.value;
        state.page = 1;
        render();
    });

    els.clearBtn.addEventListener('click', () => {
        els.input.value = '';
        state.query = '';
        state.page = 1;
        render();
    });

    els.perPage.addEventListener('change', () => {
        state.pageSize = parseInt(els.perPage.value, 10) || cfg.pageSize;
        state.page = 1;
        render();
    });

    // Filter dropdown bekerja seperti kolom pencarian: langsung menyaring
    // baris tanpa submit form / reload halaman.
    filterSelects.forEach((select) => {
        select.addEventListener('change', () => {
            state.filters[select.dataset.tableFilter] = select.value;
            state.page = 1;
            render();
        });
    });

    // Rakit UI di sekeliling tabel.
    const host = table.parentNode; // posisi tabel semula

    // Biarkan tabel menyesuaikan lebar mengikuti isinya: di layar sempit
    // muncul scroll horizontal otomatis, di layar lebar tabel tetap penuh.
    table.classList.add('min-w-max');

    const scrollWrap = document.createElement('div');
    scrollWrap.className = 'w-full overflow-x-auto table-scroll';

    const card = document.createElement('div');
    card.className =
        'bg-white rounded-xl border border-slate-200/80 shadow-sm flex flex-col overflow-hidden';
    card.appendChild(searchBar);
    card.appendChild(scrollWrap);
    card.appendChild(footer);

    // Letakkan kartu di posisi tabel semula, lalu pindahkan tabel
    // ke dalam wadah scroll di dalam kartu.
    host.insertBefore(card, table);
    scrollWrap.appendChild(table);

    render();
}

/* ------------------------------------------------------------------
   UI: Search bar
------------------------------------------------------------------ */

function createSearchBar(cfg, state, els, filters) {
    const bar = document.createElement('div');
    bar.className =
        'p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100';

    // Input pencarian
    const wrap = document.createElement('div');
    wrap.className = 'relative flex-1 min-w-[280px] max-w-md';

    // Ikon kiri — pakai <i> Remix langsung
    const icon = document.createElement('i');
    icon.className =
        'ri-search-2-line absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-[19px]';
    wrap.appendChild(icon);

    const input = document.createElement('input');
    input.type = 'text';
    input.placeholder = cfg.placeholder;
    input.setAttribute('aria-label', 'Cari data');
    input.className =
        'w-full h-10 pl-10 pr-10 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all';
    wrap.appendChild(input);

    // Tombol clear — pakai <i> Remix langsung
    const clearBtn = document.createElement('button');
    clearBtn.type = 'button';
    clearBtn.setAttribute('aria-label', 'Bersihkan pencarian');
    clearBtn.className =
        'hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer';
    clearBtn.innerHTML = '<i class="ri-close-line text-[16px]"></i>';
    wrap.appendChild(clearBtn);

    // Badge "Total: N label"
    const totalBox = document.createElement('div');
    totalBox.className =
        'text-xs text-slate-500 font-medium flex items-center gap-2 whitespace-nowrap self-start md:self-auto';

    const totalInner = document.createElement('div');
    totalInner.className =
        'flex items-center gap-2 text-sm text-slate-600 font-medium';

    const dot = document.createElement('span');
    dot.className = 'w-2 h-2 rounded-full bg-amber-500 inline-block';
    totalInner.appendChild(dot);

    const totalText = document.createElement('span');
    totalText.className = '';
    totalInner.appendChild(totalText);

    totalBox.appendChild(totalInner);

    // Kelompokkan filter halaman + total di kanan, sejajar dengan
    // kolom pencarian (bukan baris terpisah di atas tabel).
    const right = document.createElement('div');
    right.className = 'flex flex-wrap items-center gap-3 md:justify-end';

    if (filters) {
        filters.classList.add('flex', 'flex-wrap', 'items-center', 'gap-3');
        right.appendChild(filters);
    }

    right.appendChild(totalBox);

    bar.appendChild(wrap);
    bar.appendChild(right);

    els.input = input;
    els.clearBtn = clearBtn;
    els.totalText = totalText;

    return bar;
}

/* ------------------------------------------------------------------
   UI: Footer pagination
------------------------------------------------------------------ */

function createFooter(cfg, state, els) {
    const footer = document.createElement('div');
    footer.className =
        'px-5 py-4 bg-slate-50/70 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4';

    // Info record + dropdown per halaman
    const left = document.createElement('div');
    left.className =
        'flex items-center gap-4 text-xs text-slate-500 font-medium';

    const info = document.createElement('span');
    info.className = '';
    left.appendChild(info);

    const sizeGroup = document.createElement('div');
    sizeGroup.className = 'hidden sm:flex items-center gap-1.5';

    const label = document.createElement('label');
    label.textContent = 'Tampilkan:';
    label.className = 'text-slate-500';
    sizeGroup.appendChild(label);

    const perPageWrap = document.createElement('div');
    perPageWrap.className = 'relative inline-flex items-center';

    const perPage = document.createElement('select');
    perPage.className =
        'appearance-none h-8  pl-2 pr-5 bg-white text-slate-700 rounded-md border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer';

    cfg.pageSizes.forEach((size) => {
        const opt = document.createElement('option');
        opt.value = String(size);
        opt.textContent = size ;
        if (size === cfg.pageSize) opt.selected = true;
        perPage.appendChild(opt);
    });

    const chevron = document.createElement('span');
    chevron.className =
        'pointer-events-none absolute inset-y-0 right-1 flex items-center text-slate-400';
    chevron.innerHTML =
        '<span class="material-symbols-outlined text-[16px]"><i class="ri-arrow-down-s-line"></i></span>';

    perPageWrap.appendChild(perPage);
    perPageWrap.appendChild(chevron);

    // Sesuaikan lebar select agar rapat dengan teks pilihan yang aktif
    // sehingga panah menempel tepat setelah teks, tidak melayang jauh.
    const fitWidth = () => {
        const probe = document.createElement('span');
        probe.style.cssText =
            'position:absolute;visibility:hidden;white-space:nowrap;font-size:12px;top:0;left:-9999px;';
        probe.textContent =
            perPage.options[perPage.selectedIndex].textContent;
        document.body.appendChild(probe);
        perPage.style.width = probe.offsetWidth + 34 + 'px';
        document.body.removeChild(probe);
    };

    fitWidth();
    perPage.addEventListener('change', fitWidth);

    sizeGroup.appendChild(perPageWrap);

    left.appendChild(sizeGroup);

    // Tombol pagination
    const pagination = document.createElement('div');
    pagination.className = 'flex items-center gap-1';

    footer.appendChild(left);
    footer.appendChild(pagination);

    els.info = info;
    els.perPage = perPage;
    els.pagination = pagination;

    return footer;
}

/* ------------------------------------------------------------------
   Logic render: filter, pagination, footer, tombol halaman
------------------------------------------------------------------ */

function draw(tbody, table, rows, cfg, state, els, render) {
    const q = normalizeQuery(state.query);
    const hasActiveFilter = Object.values(state.filters).some(Boolean);

    // Filter dengan membaca teks yang tampil di seluruh baris —
    // pakai fungsi pencarian by-text yang reusable (satu fungsi
    // untuk semua tabel).
    let filtered = filterRowsByText(rows, q);

    // Filter dropdown: cocokkan nilai dengan atribut data-filter-<key>
    // pada setiap baris (mis. data-filter-period / data-filter-unit).
    Object.entries(state.filters).forEach(([key, value]) => {
        if (!value) return;

        filtered = filtered.filter(
            (tr) => tr.getAttribute('data-filter-' + key) === value
        );
    });

    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / state.pageSize));

    if (state.page > totalPages) state.page = totalPages;
    if (state.page < 1) state.page = 1;

    const start = (state.page - 1) * state.pageSize;
    const slice = filtered.slice(start, start + state.pageSize);

    // Tampilkan / sembunyikan baris asli (event di dalam sel tetap hidup).
    rows.forEach((tr) => {
        tr.hidden = true;
    });
    slice.forEach((tr) => {
        tr.hidden = false;
    });

    removeEmptyRow(tbody);

    // Empty state khusus halaman (mis. <tr data-table-empty>) selalu ada di DOM.
    const customEmpty = tbody.querySelector('[data-table-empty]');
    // Baris empty statis dari Blade @empty (colspan, bukan data row, bukan JS).
    const staticEmptyRows = Array.from(tbody.querySelectorAll('tr')).filter(
        (tr) =>
            tr.querySelector('td[colspan]') &&
            !tr.hasAttribute('data-table-empty') &&
            tr.dataset.emptyRow !== 'true'
    );
    const isSearchOrFilterActive = Boolean(q || hasActiveFilter);

    if (customEmpty) {
        customEmpty.hidden = total !== 0;
        staticEmptyRows.forEach((tr) => {
            tr.hidden = true;
        });
    } else if (total === 0) {
        if (isSearchOrFilterActive) {
            // Search/filter aktif: sembunyikan empty statis "Belum ada data"
            // agar tidak dobel dengan pesan "tidak ditemukan".
            staticEmptyRows.forEach((tr) => {
                tr.hidden = true;
            });
            tbody.appendChild(buildEmptyRow(table));
        } else {
            staticEmptyRows.forEach((tr) => {
                tr.hidden = false;
            });
        }
    } else {
        staticEmptyRows.forEach((tr) => {
            tr.hidden = true;
        });
    }

    const from = total === 0 ? 0 : start + 1;
    const to = start + slice.length;

    els.totalText.innerHTML =
        'Total: <strong class="text-slate-900 font-semibold">' +
        total +
        ' ' +
        esc(cfg.totalLabel) +
        '</strong>';

    els.info.innerHTML =
        'Menampilkan <strong class="text-slate-800 font-semibold">' +
        from +
        '-' +
        to +
        '</strong> dari <strong class="text-slate-800 font-semibold">' +
        total +
        '</strong> ' +
        esc(cfg.label);

    els.clearBtn.classList.toggle('hidden', q.length === 0);

    renderPagination(els.pagination, totalPages, state.page, (page) => {
        state.page = page;
        render();
    });
}

function renderPagination(container, totalPages, current, onGo) {
    container.innerHTML = '';

    // Tombol "Sebelumnya"
    const prev = document.createElement('button');
    prev.type = 'button';
    prev.setAttribute('aria-label', 'Halaman Sebelumnya');
    if (current === 1) {
        prev.disabled = true;
        prev.setAttribute('disabled', '');
        prev.className =
            'flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 opacity-60 cursor-not-allowed';
    } else {
        prev.className =
            'flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:bg-slate-100 transition-colors';
        prev.addEventListener('click', () => onGo(current - 1));
    }
    prev.innerHTML =
        '<span class="material-symbols-outlined text-[18px]"><i class="ri-arrow-left-s-line"></i></span>';
    container.appendChild(prev);

    // Nomor halaman (dengan elipsis).
    const pages = pageWindow(totalPages, current, DEFAULT_VISIBLE_PAGES);
    pages.forEach((entry) => {
        if (entry === '...') {
            const dot = document.createElement('span');
            dot.className =
                'w-8 h-8 flex items-center justify-center text-slate-400 text-xs font-medium';
            dot.textContent = '...';
            container.appendChild(dot);
            return;
        }

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = String(entry);
        if (entry === current) {
            btn.className =
                'w-8 h-8 rounded-lg bg-blue-600 text-white text-xs font-semibold flex items-center justify-center shadow-xs';
        } else {
            btn.className =
                'w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium flex items-center justify-center transition-colors';
            btn.addEventListener('click', () => onGo(entry));
        }
        container.appendChild(btn);
    });

    // Tombol "Berikutnya"
    const next = document.createElement('button');
    next.type = 'button';
    next.setAttribute('aria-label', 'Halaman Berikutnya');
    if (current === totalPages) {
        next.disabled = true;
        next.setAttribute('disabled', '');
        next.className =
            'flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 opacity-60 cursor-not-allowed';
    } else {
        next.className =
            'flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:bg-slate-100 transition-colors';
        next.addEventListener('click', () => onGo(current + 1));
    }
    next.innerHTML =
        '<span class="material-symbols-outlined text-[18px]"><i class="ri-arrow-right-s-line"></i></span>';
    container.appendChild(next);
}

/* Buat daftar halaman yang tampil, mis. [1, 2, 3, '...', 21]. */
function pageWindow(totalPages, current, maxVisible) {
    if (totalPages <= maxVisible) {
        return range(1, totalPages);
    }

    const wanted = new Set([
        1,
        totalPages,
        current - 1,
        current,
        current + 1,
    ]);

    const nums = Array.from(wanted)
        .filter((n) => n >= 1 && n <= totalPages)
        .sort((a, b) => a - b);

    const out = [];
    let prev = 0;
    nums.forEach((n) => {
        if (n - prev > 1) out.push('...');
        out.push(n);
        prev = n;
    });
    return out;
}

function range(start, end) {
    const out = [];
    for (let i = start; i <= end; i++) out.push(i);
    return out;
}

function buildEmptyRow(table) {
    const cols = table.querySelector('thead')
        ? table.querySelectorAll('thead th').length || 1
        : 1;

    const tr = document.createElement('tr');
    tr.dataset.emptyRow = 'true';

    const td = document.createElement('td');
    td.colSpan = cols;
    td.className = 'py-16 px-5';

    const wrap = document.createElement('div');
    wrap.className = 'flex flex-col items-center justify-center text-center gap-3';

    const iconCircle = document.createElement('div');
    iconCircle.className = 'w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center';
    iconCircle.innerHTML = '<i class="ri-search-line text-[32px] text-slate-400"></i>';

    const textWrap = document.createElement('div');
    textWrap.className = 'flex flex-col';

    const title = document.createElement('span');
    title.className = 'text-[14px] font-semibold text-slate-900';
    title.textContent = 'Data tidak ditemukan';

    const subtitle = document.createElement('span');
    subtitle.className = 'text-[12px] text-slate-500';
    subtitle.textContent = 'Coba ubah kata kunci atau filter yang digunakan.';

    textWrap.appendChild(title);
    textWrap.appendChild(subtitle);
    wrap.appendChild(iconCircle);
    wrap.appendChild(textWrap);
    td.appendChild(wrap);
    tr.appendChild(td);
    return tr;
}

function removeEmptyRow(tbody) {
    const empty = tbody.querySelector('tr[data-empty-row]');
    if (empty) empty.remove();
}

function esc(value) {
    const div = document.createElement('div');
    div.textContent = String(value);
    return div.innerHTML;
}