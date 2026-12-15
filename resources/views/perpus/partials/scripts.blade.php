  <script>
    let ajaxSearchTimeout = null;
    let tahunAnggaranList = [];
    const TAHUN_ANGGARAN_URL = '{{ route('perpus.tahun-anggaran.json') }}';

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      initBarcode();
      initTahunAnggaran();
      updateSidebarClock();
      setInterval(updateSidebarClock, 1000);
    });

    // Kelola Tahun Anggaran BOS dari tab Pengaturan
    function initTahunAnggaran() {
      const hidden = document.getElementById('tahun-anggaran-hidden');
      if (!hidden) return;

      try {
        const parsed = JSON.parse(hidden.value || '[]');
        tahunAnggaranList = Array.isArray(parsed) ? parsed.map(String) : [];
      } catch (error) {
        tahunAnggaranList = [];
      }
      renderTahunAnggaranChips();
    }

    function renderTahunAnggaranChips() {
      const container = document.getElementById('tahun-anggaran-chips');
      const hidden = document.getElementById('tahun-anggaran-hidden');
      if (!container || !hidden) return;

      container.innerHTML = '';
      tahunAnggaranList = [...new Set(tahunAnggaranList)].sort().reverse();

      tahunAnggaranList.forEach(tahun => {
        const chip = document.createElement('span');
        chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-[11px] font-extrabold text-amber-900';

        const hapus = document.createElement('button');
        hapus.type = 'button';
        hapus.className = 'min-w-[20px] min-h-[20px] flex items-center justify-center rounded text-amber-700 hover:bg-amber-200 transition-colors';
        hapus.setAttribute('aria-label', 'Hapus tahun ' + tahun);
        hapus.innerHTML = '<i data-lucide="x" class="w-3 h-3" aria-hidden="true"></i>';
        hapus.onclick = function () { hapusTahunAnggaran(tahun); };

        chip.appendChild(document.createTextNode('T.A ' + tahun));
        chip.appendChild(hapus);
        container.appendChild(chip);
      });

      hidden.value = JSON.stringify(tahunAnggaranList);
      applyTahunAnggaranToDropdown(tahunAnggaranList);
      if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
      }
    }

    // Jaga dropdown input buku tetap sinkron dengan tahun di Pengaturan
    function applyTahunAnggaranToDropdown(list) {
      const select = document.querySelector('select[name="tahun_anggaran_bos"]');
      if (!select || !Array.isArray(list) || list.length === 0) return;

      const years = [...new Set(list.map(String))].sort().reverse();
      const selectedSebelumnya = select.value;

      select.innerHTML = years
        .map(tahun => `<option value="${tahun}" ${tahun === selectedSebelumnya ? 'selected' : ''}>T.A ${tahun}</option>`)
        .join('');

      if (!years.includes(selectedSebelumnya)) select.selectedIndex = 0;
    }

    function refreshTahunAnggaranDropdown() {
      fetch(TAHUN_ANGGARAN_URL, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(response => response.ok ? response.json() : Promise.reject())
        .then(data => {
          if (Array.isArray(data) && data.length > 0) {
            tahunAnggaranList = data.map(String);
            applyTahunAnggaranToDropdown(tahunAnggaranList);
          }
        })
        .catch(() => {
          // Biarkan dropdown memakai nilai dari halaman jika request gagal.
        });
    }

    function tambahTahunAnggaran() {
      const input = document.getElementById('tahun-anggaran-input');
      const tahun = String((input && input.value) || '').trim();

      if (!/^\d{4}$/.test(tahun) || Number(tahun) < 2000 || Number(tahun) > 2100) {
        alert('Tahun harus 4 digit, misalnya 2027.');
        if (input) input.focus();
        return;
      }

      if (tahunAnggaranList.includes(tahun)) {
        alert('Tahun ' + tahun + ' sudah ada dalam daftar.');
        if (input) input.value = '';
        return;
      }

      tahunAnggaranList.push(tahun);
      if (input) input.value = '';
      renderTahunAnggaranChips();
    }

    function hapusTahunAnggaran(tahun) {
      tahunAnggaranList = tahunAnggaranList.filter(item => item !== tahun);
      renderTahunAnggaranChips();
    }

    function updateSidebarClock() {
      const now = new Date();
      const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][now.getDay()];
      const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][now.getMonth()];
      const tgl = `${hari}, ${now.getDate()} ${bulan} ${now.getFullYear()}`;
      const jam = String(now.getHours()).padStart(2, '0');
      const mnt = String(now.getMinutes()).padStart(2, '0');

      const dateEl = document.getElementById('sidebar-date');
      const timeEl = document.getElementById('sidebar-time');
      if (dateEl) dateEl.innerText = tgl;
      if (timeEl) timeEl.innerText = `${jam}:${mnt} WIB`;
    }

    // Toggle & Singkirkan Sidebar
    let sidebarVisible = true;
    function toggleSidebar() {
      const sidebar = document.getElementById('desktop-sidebar');
      if (!sidebar) return;

      if (sidebarVisible) {
        // Singkirkan Sidebar (Sembunyikan)
        sidebar.classList.add('!-ml-64', '!opacity-0', '!pointer-events-none');
        sidebarVisible = false;
      } else {
        // Tampilkan Kembali Sidebar
        sidebar.classList.remove('!-ml-64', '!opacity-0', '!pointer-events-none');
        sidebarVisible = true;
      }
      lucide.createIcons();
    }

    function initBarcode() {
      try {
        JsBarcode("#member-barcode", "1234567890", {
          format: "CODE128",
          lineColor: "#064e3b",
          width: 1.5,
          height: 35,
          displayValue: true,
          fontSize: 10,
          margin: 2
        });
      } catch (e) {}
    }

    // ==========================================
    // PENCARIAN LIVE DENGAN AJAX KE SERVER
    // ==========================================

    function onKatalogSearchInput() {
      clearTimeout(ajaxSearchTimeout);
      document.getElementById('search-spinner').classList.remove('hidden');
      ajaxSearchTimeout = setTimeout(() => {
        triggerSearchAjax();
      }, 300); // Debounce 300ms agar efisien
    }

    function toggleKatalogDropdown() {
      const submenu = document.getElementById('sidebar-katalog-submenu');
      const btn = document.getElementById('nav-btn-katalog');
      const chev = document.getElementById('sidebar-katalog-chevron');
      if (!submenu) return;
      const isHidden = submenu.classList.contains('hidden');
      submenu.classList.toggle('hidden', !isHidden);
      if (btn) btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
      if (chev) chev.classList.toggle('rotate-180', isHidden);
    }

    function syncTahunBosUI(thn) {
      const input = document.getElementById('katalog-tahun-bos-ajax');
      if (input) input.value = thn;
      document.querySelectorAll('.sidebar-bos-btn').forEach(b => {
        const aktif = (b.dataset.sidebarBos || '') === thn;
        b.className = aktif
          ? 'sidebar-bos-btn w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 transition-colors'
          : 'sidebar-bos-btn w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-sky-50 hover:text-sky-700 transition-colors';
      });
    }

    function pilihTahunBosDariSidebar(thn) {
      navigateTab('katalog');
      const submenu = document.getElementById('sidebar-katalog-submenu');
      const btn = document.getElementById('nav-btn-katalog');
      const chev = document.getElementById('sidebar-katalog-chevron');
      if (submenu) submenu.classList.remove('hidden');
      if (btn) btn.setAttribute('aria-expanded', 'true');
      if (chev) chev.classList.add('rotate-180');
      syncTahunBosUI(thn || '');
      triggerSearchAjax();
    }

    function triggerSearchAjax() {
      const q = document.getElementById('katalog-search-ajax').value;
      const kategori = document.getElementById('katalog-kategori-ajax').value;
      const status = document.getElementById('katalog-status-ajax').value;
      const rak = document.getElementById('katalog-rak-ajax').value;
      const tahunBos = document.getElementById('katalog-tahun-bos-ajax')?.value || '';
      const spinner = document.getElementById('search-spinner');

      spinner.classList.remove('hidden');

      const params = new URLSearchParams({
        q: q,
        kategori: kategori,
        status: status,
        rak: rak,
        tahun_bos: tahunBos
      });

      fetch(`/perpus/buku/search-ajax?${params.toString()}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      })
      .then(response => response.json())
      .then(res => {
        spinner.classList.add('hidden');
        if (res.status === 'success') {
          renderAjaxKatalogResults(res.data);
          const totalEks = (res.data || []).reduce((acc, b) => acc + Number(b.stok_total || 0), 0);
          document.getElementById('ajax-result-status').innerText = `${res.count} judul (${totalEks.toLocaleString('id-ID')} eksemplar)`;
        }
      })
      .catch(err => {
        spinner.classList.add('hidden');
        console.error('AJAX Search error:', err);
      });
    }

    function renderAjaxKatalogResults(data) {
      const tbody = document.getElementById('katalog-ajax-tbody');
      const cards = document.getElementById('katalog-ajax-cards');

      if (!data || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="10" class="py-8 text-center text-slate-400 font-medium">Buku tidak ditemukan untuk kriteria pencarian tersebut.</td></tr>`;
        cards.innerHTML = `<div class="p-6 text-center text-slate-400 text-xs col-span-full">Tidak ada buku ditemukan.</div>`;
        return;
      }

      // Render Desktop Table
      tbody.innerHTML = data.map(b => {
        const initial = (b.judul_buku || 'B').trim().charAt(0).toUpperCase();
        const coverSrc = b.cover_url || b.cover_img || '';
        const coverHtml = coverSrc
          ? `<img src="${coverSrc}" alt="${b.judul_buku}" loading="lazy" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover">`
          : '';
        const isTersedia = b.stok_tersedia > 0;
        const statusBadge = isTersedia 
          ? `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-300">Tersedia</span>`
          : `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">Habis</span>`;

        const bJson = JSON.stringify(b).replace(/"/g, '&quot;');

        return `
          <tr class="hover:bg-sky-50/50 transition-colors">
            <td class="py-3 px-4">
              <div class="flex items-center gap-3">
                <div class="relative w-10 h-14 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 font-extrabold text-sm flex items-center justify-center flex-shrink-0 overflow-hidden">
                  <span>${initial}</span>
                  ${coverHtml}
                </div>
                <div>
                  <h4 class="font-bold text-slate-900 leading-snug line-clamp-1 hover:text-sky-600 transition-colors">${b.judul_buku}</h4>
                  <p class="text-[11px] text-slate-400">${b.penerbit} (${b.tahun_terbit})</p>
                </div>
              </div>
            </td>
            <td class="py-3 px-3 font-mono font-bold text-sky-700 bg-sky-50/50 rounded">${b.kode_barcode}</td>
            <td class="py-3 px-3 font-mono text-slate-500 whitespace-nowrap">${b.isbn}</td>
            <td class="py-3 px-3">
              <p class="font-semibold text-slate-800">${b.penulis}</p>
              <p class="text-[11px] text-slate-400">${b.penerbit}</p>
            </td>
            <td class="py-3 px-2 text-center font-bold text-slate-700">${b.tahun_terbit}</td>
            <td class="py-3 px-2 text-center">
              <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">${b.kategori}</span>
              ${b.tahun_anggaran_bos ? `<span class="block mt-1 text-[10px] font-bold text-slate-600">BOS ${b.tahun_anggaran_bos}</span>` : ''}
            </td>
            <td class="py-3 px-2 text-center">
              <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">${b.lokasi_rak}</span>
            </td>
            <td class="py-3 px-2 text-center font-bold text-slate-800">
              <span class="text-sky-700">${b.stok_tersedia}</span> / <span>${b.stok_total}</span>
            </td>
            <td class="py-3 px-3 text-center">${statusBadge}</td>
            <td class="py-3 px-3 text-center">
              <button onclick="showDetailBukuModal(${bJson})" class="px-3 py-1.5 bg-sky-50 text-sky-700 hover:bg-sky-600 hover:text-white rounded-lg font-bold transition-all shadow-sm">
                Detail
              </button>
            </td>
          </tr>
        `;
      }).join('');

      // Render Mobile Cards
      cards.innerHTML = data.map(b => {
        const initial = (b.judul_buku || 'B').trim().charAt(0).toUpperCase();
        const coverSrc = b.cover_url || b.cover_img || '';
        const coverHtml = coverSrc
          ? `<img src="${coverSrc}" alt="${b.judul_buku}" loading="lazy" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover">`
          : '';
        const bJson = JSON.stringify(b).replace(/"/g, '&quot;');
        return `
          <div onclick="showDetailBukuModal(${bJson})" class="bg-white p-3.5 rounded-xl border border-slate-200/70 shadow-[0_1px_2px_rgba(15,23,42,.04)] flex items-center justify-between gap-3 active:scale-[0.99] transition-transform cursor-pointer hover:border-sky-300">
            <div class="flex items-center gap-3">
              <div class="relative w-12 h-16 rounded-xl bg-sky-50 border border-sky-200 text-sky-700 font-extrabold text-base flex items-center justify-center flex-shrink-0 overflow-hidden">
                <span>${initial}</span>
                ${coverHtml}
              </div>
              <div class="space-y-1">
                <h4 class="font-bold text-xs text-slate-900 leading-tight line-clamp-1">${b.judul_buku}</h4>
                <p class="text-[11px] text-slate-400 font-medium">${b.penulis}</p>
                <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                  <span class="px-2 py-0.5 bg-amber-100 text-amber-800 font-bold rounded">${b.lokasi_rak}</span>
                  ${b.tahun_anggaran_bos ? `<span class="px-2 py-0.5 bg-sky-50 text-sky-700 font-bold rounded border border-sky-200">BOS ${b.tahun_anggaran_bos}</span>` : ''}
                  <span class="text-slate-600 font-semibold">Stok: <strong class="text-sky-700">${b.stok_tersedia}/${b.stok_total}</strong></span>
                </div>
              </div>
            </div>
            <div class="text-sky-500">
              <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </div>
          </div>
        `;
      }).join('');

      lucide.createIcons();
    }

    function quickFilterCategoryAjax(cat) {
      document.getElementById('katalog-kategori-ajax').value = cat;
      document.querySelectorAll('.cat-pill-ajax').forEach(pill => {
        if (pill.innerText === (cat || 'Semua')) {
          pill.className = 'cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-600 text-white font-bold whitespace-nowrap shadow-sm';
        } else {
          pill.className = 'cat-pill-ajax px-3 py-1.5 text-xs rounded-full bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold whitespace-nowrap';
        }
      });
      triggerSearchAjax();
    }

    function resetKatalogAjax() {
      document.getElementById('katalog-search-ajax').value = '';
      document.getElementById('katalog-kategori-ajax').value = '';
      document.getElementById('katalog-status-ajax').value = '';
      document.getElementById('katalog-rak-ajax').value = '';
      syncTahunBosUI('');
      quickFilterCategoryAjax('');
    }

    // Role Switcher
    function setRole(role) {
      const btnPetugas = document.getElementById('role-btn-petugas');
      const btnSiswa = document.getElementById('role-btn-siswa');
      const headerUser = document.getElementById('header-username');
      const headerRole = document.getElementById('header-role-text');
      const headerAvatar = document.getElementById('header-avatar');

      if (role === 'petugas') {
        btnPetugas.className = 'px-3 py-1.5 rounded-lg font-bold text-white bg-gradient-to-r from-sky-600 to-sky-600 shadow transition-all flex items-center gap-1.5';
        btnSiswa.className = 'px-3 py-1.5 rounded-lg font-bold text-slate-600 hover:text-sky-600 transition-all flex items-center gap-1.5';
        headerUser.innerText = 'Petugas Perpustakaan';
        headerRole.innerText = 'Petugas Perpustakaan';
        headerAvatar.src = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100';

        // Tampilkan seluruh menu manajemen untuk petugas
        document.getElementById('nav-btn-sirkulasi')?.classList.remove('hidden');
        document.getElementById('nav-btn-detail-peminjaman')?.classList.remove('hidden');
        document.getElementById('nav-btn-buku-hilang')?.classList.remove('hidden');
        document.getElementById('nav-btn-petugas')?.classList.remove('hidden');
        document.getElementById('nav-btn-pengaturan')?.classList.remove('hidden');
        navigateTab('katalog');
      } else {
        btnSiswa.className = 'px-3 py-1.5 rounded-lg font-bold text-white bg-gradient-to-r from-sky-600 to-sky-600 shadow transition-all flex items-center gap-1.5';
        btnPetugas.className = 'px-3 py-1.5 rounded-lg font-bold text-slate-600 hover:text-sky-600 transition-all flex items-center gap-1.5';
        headerUser.innerText = '{{ session('user_name', 'Budi Santoso') }}';
        headerRole.innerText = 'Siswa (SMKN 1 Metro)';
        headerAvatar.src = 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100';

        // Untuk Siswa: Sederhanakan navigasi, sembunyikan menu manajemen perpustakaan
        document.getElementById('nav-btn-sirkulasi')?.classList.add('hidden');
        document.getElementById('nav-btn-detail-peminjaman')?.classList.add('hidden');
        document.getElementById('nav-btn-buku-hilang')?.classList.add('hidden');
        document.getElementById('nav-btn-petugas')?.classList.add('hidden');
        document.getElementById('nav-btn-pengaturan')?.classList.add('hidden');
        navigateTab('katalog');
      }
    }

    // Tab Navigation
    function navigateTab(tabId) {
      document.querySelectorAll('.tab-page').forEach(el => el.classList.add('hidden'));
      const target = document.getElementById(`tab-${tabId}`);
      if (target) target.classList.remove('hidden');

      const mapTitle = {
        'katalog': 'Katalog Buku',
        'anggota-dashboard': 'Dashboard Anggota',
        'sirkulasi': 'Transaksi & Riwayat Peminjaman',
        'buku-hilang': 'Buku Hilang / Rusak',
        'kunjungan': 'Data Kunjungan',
        'petugas': 'Kelola Siswa & Petugas',
        'pengaturan': 'Pengaturan Sistem'
      };
      document.getElementById('breadcrumb-current').innerText = mapTitle[tabId] || 'Sistem Perpustakaan';

      const keys = ['katalog', 'anggota-dashboard', 'sirkulasi', 'buku-hilang', 'kunjungan', 'petugas', 'pengaturan'];
      keys.forEach(k => {
        const dBtn = document.getElementById(`nav-btn-${k}`);
        if (dBtn) {
          if (k === tabId) {
            dBtn.className = 'w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition-all bg-sky-50 text-sky-700 ring-1 ring-sky-100';
          } else {
            dBtn.className = 'w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all text-slate-600 hover:bg-slate-100 hover:text-slate-900';
          }
        }
        const mBtn = document.getElementById(`mob-btn-${k}`);
        if (mBtn) {
          const isMoreItem = ['petugas', 'anggota-dashboard', 'kunjungan', 'pengaturan'].includes(k);
          if (isMoreItem) {
            mBtn.className = k === tabId
              ? 'w-full min-h-[48px] flex items-center gap-3 px-4 rounded-xl text-sm font-bold bg-sky-50 text-sky-700'
              : 'w-full min-h-[48px] flex items-center gap-3 px-4 rounded-xl text-sm font-semibold text-slate-700 hover:bg-sky-50 hover:text-sky-700';
          } else {
            mBtn.className = k === tabId
              ? 'flex flex-col items-center justify-center text-sky-700 bg-sky-50 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-bold text-xs'
              : 'flex flex-col items-center justify-center text-slate-600 hover:text-sky-700 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-semibold text-xs';
          }
        }
      });

      const moreBtn = document.getElementById('mob-btn-lainnya');
      if (moreBtn) {
        const isMoreActive = ['petugas', 'anggota-dashboard', 'kunjungan', 'pengaturan'].includes(tabId);
        moreBtn.className = isMoreActive
          ? 'flex flex-col items-center justify-center text-sky-700 bg-sky-50 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-bold text-xs'
          : 'flex flex-col items-center justify-center text-slate-600 hover:text-sky-700 rounded-xl gap-0.5 py-1.5 min-h-[48px] font-semibold text-xs';
      }

      lucide.createIcons();
    }

    function toggleMobileMoreMenu() {
      const sheet = document.getElementById('mobile-more-sheet');
      const btn = document.getElementById('mob-btn-lainnya');
      if (!sheet) return;
      const isHidden = sheet.classList.contains('hidden');
      sheet.classList.toggle('hidden', !isHidden);
      if (btn) btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
    }

    function closeMobileMoreMenu() {
      const sheet = document.getElementById('mobile-more-sheet');
      const btn = document.getElementById('mob-btn-lainnya');
      if (sheet) sheet.classList.add('hidden');
      if (btn) {
        btn.setAttribute('aria-expanded', 'false');
        btn.focus();
      }
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        const sheet = document.getElementById('mobile-more-sheet');
        if (sheet && !sheet.classList.contains('hidden')) closeMobileMoreMenu();
      }
    });

    // Modal Details
    window._currentDetailBuku = null;

    function showDetailBukuModal(buku) {
      window._currentDetailBuku = buku;
      document.getElementById('detail-cover').src = buku.cover_url || buku.cover_img || '';
      document.getElementById('detail-judul').innerText = buku.judul_buku;
      document.getElementById('detail-penulis').innerText = `Penulis: ${buku.penulis}`;
      document.getElementById('detail-kategori').innerText = buku.kategori;
      document.getElementById('detail-barcode').innerText = buku.kode_barcode;
      document.getElementById('detail-ddc').innerText = buku.no_klasifikasi || '-';
      document.getElementById('detail-isbn').innerText = buku.isbn;
      document.getElementById('detail-jenis').innerText = buku.jenis_koleksi || 'Buku Paket/Teks';
      document.getElementById('detail-penerbit').innerText = buku.penerbit;
      document.getElementById('detail-tahun').innerText = buku.tahun_terbit;
      document.getElementById('detail-rak').innerText = buku.lokasi_rak;
      document.getElementById('detail-stok').innerText = `${buku.stok_tersedia} / ${buku.stok_total} Eksemplar`;
      document.getElementById('detail-deskripsi').innerText = buku.deskripsi || 'Tidak ada sinopsis.';

      const formHapus = document.getElementById('form-hapus-buku');
      if (formHapus) formHapus.action = `{{ url('/perpus/buku') }}/${buku.id_buku}`;

      // Informasi Pengadaan Dana BOS
      const sumber = buku.sumber_dana || 'DANA BOS Reguler';
      const thn = buku.tahun_anggaran_bos || '2024';
      const periode = buku.periode_bos || 'Tahap 1';
      document.getElementById('detail-bos-sumber').innerText = sumber;
      document.getElementById('detail-bos-periode').innerText = `T.A ${thn} • ${periode}`;

      document.getElementById('modal-detail-buku').classList.remove('hidden');
      lucide.createIcons();
    }

    function openEditBukuModal() {
      const b = window._currentDetailBuku;
      if (!b) return;
      closeModalDetailBuku();
      document.getElementById('form-edit-buku').action = `{{ url('/perpus/buku') }}/${b.id_buku}`;
      document.getElementById('edit-buku-judul').value = b.judul_buku || '';
      document.getElementById('edit-buku-barcode').value = b.kode_barcode || '';
      document.getElementById('edit-buku-ddc').value = b.no_klasifikasi || '';
      document.getElementById('edit-buku-isbn').value = b.isbn || '';
      document.getElementById('edit-buku-jenis').value = b.jenis_koleksi || 'Buku Paket/Teks';
      document.getElementById('edit-buku-penulis').value = b.penulis || '';
      document.getElementById('edit-buku-penerbit').value = b.penerbit || '';
      document.getElementById('edit-buku-tahun').value = b.tahun_terbit || '';
      document.getElementById('edit-buku-kategori').value = b.kategori || 'Umum & Self Improvement';
      document.getElementById('edit-buku-rak').value = b.lokasi_rak || '';
      document.getElementById('edit-buku-stok-tersedia').value = b.stok_tersedia ?? 0;
      document.getElementById('edit-buku-stok-total').value = b.stok_total ?? 1;
      document.getElementById('edit-buku-cover').value = b.cover_img || '';
      document.getElementById('edit-buku-deskripsi').value = b.deskripsi || '';
      document.getElementById('modal-edit-buku').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalEditBuku() { document.getElementById('modal-edit-buku').classList.add('hidden'); }

    function closeModalDetailBuku() { document.getElementById('modal-detail-buku').classList.add('hidden'); }
    function openModalTambahBuku() {
      refreshTahunAnggaranDropdown();
      document.getElementById('modal-tambah-buku').classList.remove('hidden');
    }
    function closeModalTambahBuku() { document.getElementById('modal-tambah-buku').classList.add('hidden'); }
    function openModalTambahPetugas() { document.getElementById('modal-tambah-petugas').classList.remove('hidden'); }
    function closeModalTambahPetugas() { document.getElementById('modal-tambah-petugas').classList.add('hidden'); }
    function openModalTambahAnggota() { document.getElementById('modal-tambah-anggota').classList.remove('hidden'); }
    function closeModalTambahAnggota() { document.getElementById('modal-tambah-anggota').classList.add('hidden'); }

    // Modal & Filter Detail Peminjaman
    function bukaModalDetailPeminjaman(trx) {
      document.getElementById('modal-peminjaman-kode').innerText = trx.kode_transaksi;
      document.getElementById('modal-peminjaman-nama').innerText = trx.anggota ? trx.anggota.nama_lengkap : 'Umum';
      document.getElementById('modal-peminjaman-kelas').innerText = trx.anggota ? (trx.anggota.kelas_jabatan || '-') : '-';
      document.getElementById('modal-peminjaman-nis').innerText = trx.nis_nip;
      document.getElementById('modal-peminjaman-petugas').innerText = trx.petugas ? trx.petugas.nama_petugas : 'Admin';
      document.getElementById('modal-peminjaman-tgl-pinjam').innerText = trx.tanggal_pinjam;
      document.getElementById('modal-peminjaman-tgl-tempo').innerText = trx.tanggal_jatuh_tempo;

      const statusEl = document.getElementById('modal-peminjaman-status');
      if (trx.status === 'dipinjam') {
        statusEl.innerHTML = '<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">Dipinjam</span>';
      } else if (trx.status === 'dikembalikan') {
        statusEl.innerHTML = '<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-300">Dikembalikan</span>';
      } else {
        statusEl.innerHTML = '<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">Terlambat</span>';
      }

      // Render items
      const tbody = document.getElementById('modal-peminjaman-buku-list');
      if (trx.detail_transaksi && trx.detail_transaksi.length > 0) {
        tbody.innerHTML = trx.detail_transaksi.map(dt => {
          const b = dt.buku || {};
          const cover = b.cover_url || b.cover_img || '';
          return `
            <tr class="hover:bg-slate-50">
              <td class="py-2.5 px-3">
                <div class="flex items-center gap-2">
                  <img src="${cover}" class="w-8 h-10 object-cover rounded shadow-sm border border-slate-200">
                  <div>
                    <h5 class="font-bold text-slate-800 text-xs">${b.judul_buku || 'Judul Buku'}</h5>
                    <p class="text-[11px] text-slate-400">${b.penulis || '-'} â€¢ ${b.kategori || '-'}</p>
                  </div>
                </div>
              </td>
              <td class="py-2.5 px-3 font-mono text-[11px] text-slate-600">
                <span class="font-bold text-sky-700">${b.kode_barcode || '-'}</span>
                <span class="block text-[11px] text-amber-700 font-sans font-bold">${b.lokasi_rak || '-'}</span>
              </td>
              <td class="py-2.5 px-3 text-center font-bold text-sky-700">
                <span class="bg-sky-100 text-sky-800 px-2 py-0.5 rounded-full text-xs">${dt.jumlah || 1}</span>
              </td>
            </tr>
          `;
        }).join('');
      } else {
        tbody.innerHTML = '<tr><td colspan="3" class="py-4 text-center text-slate-400 italic">Tidak ada rincian item buku</td></tr>';
      }

      document.getElementById('modal-detail-peminjaman').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalDetailPeminjaman() {
      document.getElementById('modal-detail-peminjaman').classList.add('hidden');
    }

    // Filter live search di tabel peminjaman
    function filterTabelPeminjaman() {
      const q = (document.getElementById('search-peminjaman').value || '').toLowerCase();
      const status = document.getElementById('filter-status-peminjaman').value;
      const rows = document.querySelectorAll('.row-peminjaman-item');
      let visibleCount = 0;

      rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const text = row.innerText.toLowerCase();
        const matchText = text.includes(q);
        const matchStatus = !status || rowStatus === status;

        if (matchText && matchStatus) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      document.getElementById('total-count-pinjam').innerText = visibleCount;
    }
    // State Pagination Siswa
    let currentPageSiswa = 1;
    let perPageSiswa = 10;

    function changePerPageSiswa() {
      const val = document.getElementById('per-page-siswa').value;
      perPageSiswa = val === 'all' ? 999999 : parseInt(val);
      currentPageSiswa = 1;
      filterSiswaTable();
    }

    function filterSiswaTable() {
      const q = (document.getElementById('search-siswa')?.value || '').toLowerCase().trim();
      const kelasFilter = (document.getElementById('filter-kelas-siswa')?.value || '').toLowerCase().trim();
      const rows = Array.from(document.querySelectorAll('.row-siswa'));
      
      // Filter data sesuai kata kunci & kelas
      const matchedRows = rows.filter(r => {
        const nama = (r.getAttribute('data-nama') || '').toLowerCase();
        const nis = (r.getAttribute('data-nis') || '').toLowerCase();
        const kelas = (r.getAttribute('data-kelas') || '').toLowerCase();
        
        const matchQ = !q || nama.includes(q) || nis.includes(q) || kelas.includes(q);
        const matchKelas = !kelasFilter || kelas.includes(kelasFilter);
        return matchQ && matchKelas;
      });

      const totalMatched = matchedRows.length;
      const countEl = document.getElementById('count-siswa');
      if (countEl) countEl.innerText = totalMatched;

      // Hitung total halaman
      const totalPages = Math.max(1, Math.ceil(totalMatched / perPageSiswa));
      if (currentPageSiswa > totalPages) currentPageSiswa = totalPages;
      if (currentPageSiswa < 1) currentPageSiswa = 1;

      const startIndex = (currentPageSiswa - 1) * perPageSiswa;
      const endIndex = startIndex + perPageSiswa;

      // Sembunyikan semua dulu
      rows.forEach(r => r.style.display = 'none');

      // Tampilkan baris pada halaman aktif
      matchedRows.slice(startIndex, endIndex).forEach(r => {
        r.style.display = '';
      });

      // Update info teks pagination
      const infoEl = document.getElementById('info-pagination-siswa');
      if (infoEl) {
        if (totalMatched === 0) {
          infoEl.innerHTML = '<span class="text-rose-500 font-semibold">Tidak ada data siswa ditemukan</span>';
        } else {
          const from = startIndex + 1;
          const to = Math.min(endIndex, totalMatched);
          infoEl.innerHTML = `Menampilkan <strong class="text-slate-800">${from} - ${to}</strong> dari <strong class="text-sky-700">${totalMatched}</strong> siswa`;
        }
      }

      // Render tombol pagination
      renderPaginationControls(totalPages, totalMatched);
      lucide.createIcons();
    }

    function goToPageSiswa(page) {
      currentPageSiswa = page;
      filterSiswaTable();
    }

    function renderPaginationControls(totalPages, totalMatched) {
      const controls = document.getElementById('pagination-controls-siswa');
      if (!controls) return;

      if (totalPages <= 1 || totalMatched === 0) {
        controls.innerHTML = '';
        return;
      }

      let html = '';
      
      // Tombol Prev
      const prevDisabled = currentPageSiswa <= 1 ? 'disabled class="opacity-40 cursor-not-allowed px-2.5 py-1 text-slate-400 bg-white border border-slate-200 rounded-lg text-xs"' : `onclick="goToPageSiswa(${currentPageSiswa - 1})" class="px-2.5 py-1 text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-lg text-xs font-bold transition"`;
      html += `<button type="button" ${prevDisabled} title="Halaman Sebelumnya">&laquo; Prev</button>`;

      // Nomor halaman
      for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPageSiswa - 1 && i <= currentPageSiswa + 1)) {
          if (i === currentPageSiswa) {
            html += `<button type="button" class="w-7 h-7 bg-sky-600 text-white rounded-lg text-xs font-black shadow-sm">${i}</button>`;
          } else {
            html += `<button type="button" onclick="goToPageSiswa(${i})" class="w-7 h-7 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-xs font-bold transition">${i}</button>`;
          }
        } else if (i === currentPageSiswa - 2 || i === currentPageSiswa + 2) {
          html += `<span class="px-1 text-slate-400 text-xs">...</span>`;
        }
      }

      // Tombol Next
      const nextDisabled = currentPageSiswa >= totalPages ? 'disabled class="opacity-40 cursor-not-allowed px-2.5 py-1 text-slate-400 bg-white border border-slate-200 rounded-lg text-xs"' : `onclick="goToPageSiswa(${currentPageSiswa + 1})" class="px-2.5 py-1 text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-lg text-xs font-bold transition"`;
      html += `<button type="button" ${nextDisabled} title="Halaman Selanjutnya">Next &raquo;</button>`;

      controls.innerHTML = html;
    }

    // Panggil filter saat DOM siap
    document.addEventListener('DOMContentLoaded', () => {
      filterSiswaTable();
    });

    function openEditSiswa(siswa) {
      document.getElementById('edit-siswa-nis').value = siswa.nis_nip;
      document.getElementById('edit-siswa-nama').value = siswa.nama_lengkap;
      document.getElementById('edit-siswa-kelas').value = siswa.kelas_jabatan || '';
      document.getElementById('edit-siswa-kontak').value = siswa.nomor_kontak || '';
      document.getElementById('edit-siswa-subtitle').innerText = 'NIS: ' + siswa.nis_nip;
      document.getElementById('form-edit-siswa').action = '/perpus/anggota/' + encodeURIComponent(siswa.nis_nip);
      document.getElementById('modal-edit-siswa').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalEditSiswa() {
      document.getElementById('modal-edit-siswa').classList.add('hidden');
    }

    function openEditPetugas(petugas) {
      document.getElementById('edit-petugas-nama').value = petugas.nama_petugas;
      document.getElementById('edit-petugas-username').value = petugas.username;
      document.getElementById('edit-petugas-role').value = petugas.role;
      document.getElementById('edit-petugas-status').value = petugas.status_aktif || 'Aktif';
      document.getElementById('form-edit-petugas').action = '/perpus/petugas/' + petugas.id_petugas;
      document.getElementById('modal-edit-petugas').classList.remove('hidden');
      lucide.createIcons();
    }

    function closeModalEditPetugas() {
      document.getElementById('modal-edit-petugas').classList.add('hidden');
    }
  </script>
