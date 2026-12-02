const hamburger = document.getElementById('hamburger');
const sidebar = document.getElementById('sidebar');
const backdrop = document.getElementById('sidebarBackdrop');
const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)');

const setSidebar = (open) => {
  if (!sidebar) return;
  sidebar.classList.toggle('open', open);
  backdrop?.classList.toggle('show', open);
  document.body.classList.toggle('sidebar-open', open);
  hamburger?.setAttribute('aria-expanded', String(open));
  if (open && window.matchMedia('(max-width: 900px)').matches) {
    sidebar.querySelector('a')?.focus();
  }
};

hamburger?.addEventListener('click', (e) => {
  e.stopPropagation();
  setSidebar(!sidebar.classList.contains('open'));
});
backdrop?.addEventListener('click', () => setSidebar(false));
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && sidebar?.classList.contains('open')) {
    setSidebar(false);
    hamburger?.focus();
  }
});
document.addEventListener('click', (e) => {
  if (sidebar?.classList.contains('open') && !sidebar.contains(e.target) && !hamburger?.contains(e.target)) {
    setSidebar(false);
  }
});

function updateClock() {
  const timeEl = document.getElementById('clockTime');
  const dateEl = document.getElementById('clockDate');
  if (!timeEl || !dateEl) return;

  const sekarang = new Date();
  timeEl.textContent = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false,
  }).format(sekarang) + ' WIB';

  dateEl.textContent = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    weekday: 'short',
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  }).format(sekarang);
}
updateClock();
setInterval(updateClock, 1000);

(function () {
  const nav = document.getElementById('sidebarNav');
  const indicator = document.getElementById('sidebarIndicator');
  if (!nav || !indicator) return;

  const links = Array.from(nav.querySelectorAll('a'));
  let activeLink = nav.querySelector('a.active');

  function positionIndicator(target, animate = true) {
    if (!target) {
      indicator.style.opacity = '0';
      return;
    }
    const top = target.offsetTop;
    const height = target.offsetHeight;
    const gerak = animate && !kurangiGerak.matches;

    indicator.style.transition = gerak
      ? 'transform .35s cubic-bezier(.22,1,.36,1), height .25s cubic-bezier(.22,1,.36,1), opacity .18s ease'
      : 'none';
    indicator.style.transform = `translateY(${top}px)`;
    indicator.style.height = `${height}px`;
    indicator.style.opacity = '1';
  }

  const prevTop = sessionStorage.getItem('sekota_nav_prev_top');
  const prevHeight = sessionStorage.getItem('sekota_nav_prev_height');
  sessionStorage.removeItem('sekota_nav_prev_top');
  sessionStorage.removeItem('sekota_nav_prev_height');

  if (activeLink) {
    if (!kurangiGerak.matches && prevTop !== null && prevHeight !== null && Math.abs(Number(prevTop) - activeLink.offsetTop) > 4) {
      indicator.style.transition = 'none';
      indicator.style.transform = `translateY(${Number(prevTop)}px)`;
      indicator.style.height = `${Number(prevHeight)}px`;
      indicator.style.opacity = '1';
      requestAnimationFrame(() => {
        requestAnimationFrame(() => positionIndicator(activeLink, true));
      });
    } else {
      positionIndicator(activeLink, false);
    }
  }

  links.forEach((link) => {
    link.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.button !== 0 || link.target === '_blank' || link.classList.contains('active')) {
        return;
      }
      const targetUrl = link.href;
      if (!targetUrl || targetUrl.startsWith('#')) return;

      e.preventDefault();
      const currentOriginTop = activeLink ? activeLink.offsetTop : link.offsetTop;
      const currentOriginHeight = activeLink ? activeLink.offsetHeight : link.offsetHeight;
      sessionStorage.setItem('sekota_nav_prev_top', String(currentOriginTop));
      sessionStorage.setItem('sekota_nav_prev_height', String(currentOriginHeight));
      positionIndicator(link, true);

      if (activeLink) activeLink.classList.remove('active');
      link.classList.add('active');
      activeLink = link;

      if (kurangiGerak.matches) {
        window.location.href = targetUrl;
        return;
      }

      const content = document.querySelector('.content');
      if (content) {
        content.style.transition = 'opacity .2s ease, transform .2s ease';
        content.style.opacity = '0.35';
        content.style.transform = 'translateY(-4px)';
      }
      setTimeout(() => {
        window.location.href = targetUrl;
      }, 200);
    });
  });

  window.addEventListener('resize', () => {
    if (activeLink) positionIndicator(activeLink, false);
  });
})();

if (!kurangiGerak.matches) {
  document.querySelectorAll('.btn-row a, .page-header a').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || link.target === '_blank' || e.ctrlKey || e.metaKey || link.classList.contains('active')) {
        return;
      }
      const content = document.querySelector('.content');
      if (content) {
        content.style.transition = 'opacity .18s ease, transform .18s ease';
        content.style.opacity = '0.35';
        content.style.transform = 'translateY(-4px)';
      }
    });
  });
}

(function () {
  document.querySelectorAll('.ringkasan-grafik-trigger').forEach((button) => {
    const kecil = button.querySelector('.ringkasan-grafik-kecil');
    const besar = button.querySelector('.ringkasan-grafik-besar');
    const item = button.closest('.ringkasan-item');
    if (!kecil || !besar) return;

    button.addEventListener('click', () => {
      const melebar = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!melebar));
      kecil.hidden = !melebar;
      besar.hidden = melebar;
      button.setAttribute('aria-label', melebar ? button.dataset.labelPerbesar : button.dataset.labelKecilkan);
      if (item) item.classList.toggle('is-besar', !melebar);
    });
  });
})();

(function () {
  document.querySelectorAll('[data-filter-modal-open]').forEach((button) => {
    const modal = document.getElementById(button.dataset.filterModalOpen);
    if (!modal) return;

    const closeButton = modal.querySelector('[data-filter-modal-close]');

    const tutup = () => {
      modal.hidden = true;
      document.body.classList.remove('filter-modal-open');
      button.setAttribute('aria-expanded', 'false');
      button.focus();
    };

    button.addEventListener('click', () => {
      modal.hidden = false;
      document.body.classList.add('filter-modal-open');
      button.setAttribute('aria-expanded', 'true');
      (modal.querySelector('select,input') || closeButton)?.focus();
    });

    closeButton?.addEventListener('click', tutup);
    modal.addEventListener('click', (e) => {
      if (e.target === modal) tutup();
    });
    modal.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        e.stopPropagation();
        tutup();
      }
    });
  });
})();

(function () {
  const modal = document.getElementById('logDetailModal');
  if (!modal) return;

  const body = modal.querySelector('#logDetailBody');
  const closeButtons = modal.querySelectorAll('[data-log-detail-close]');
  let trigger = null;

  const tutup = () => {
    modal.hidden = true;
    document.body.classList.remove('filter-modal-open');
    if (trigger) {
      trigger.setAttribute('aria-expanded', 'false');
      trigger.focus();
    }
  };

  const pasangField = (label, value) => {
    const baris = document.createElement('div');
    baris.className = 'log-detail-field';

    const kunci = document.createElement('dt');
    kunci.textContent = label;

    const isi = document.createElement('dd');
    isi.textContent = value || '-';

    baris.append(kunci, isi);

    return baris;
  };

  const pasangBlok = (label, items) => {
    const box = document.createElement('div');
    box.className = 'log-box';

    const judul = document.createElement('span');
    judul.className = 'log-box-label';
    judul.textContent = label;
    box.appendChild(judul);

    if (!Array.isArray(items) || items.length === 0) {
      const kosong = document.createElement('div');
      kosong.className = 'log-box-value';
      kosong.textContent = 'Tidak ada data';
      box.appendChild(kosong);

      return box;
    }

    items.forEach((item) => {
      const baris = document.createElement('div');
      baris.className = 'log-box-row';

      const isi = document.createElement('span');
      isi.className = 'log-box-value';

      const kunci = document.createElement('strong');
      kunci.textContent = (item && item.label ? item.label : '') + ':';

      isi.append(kunci, document.createTextNode(' ' + (item && item.value ? item.value : '-')));
      baris.appendChild(isi);
      box.appendChild(baris);
    });

    return box;
  };

  document.querySelectorAll('[data-log-detail-trigger]').forEach((button) => {
    button.addEventListener('click', () => {
      let data = {};
      try {
        data = JSON.parse(button.dataset.logDetail || '{}');
      } catch (error) {
        data = {};
      }

      trigger = button;
      body.replaceChildren();

      const fields = document.createElement('dl');
      fields.className = 'log-detail-fields';
      [
        ['Waktu', data.waktu],
        ['Oleh', data.oleh],
        ['Modul', data.modul],
        ['Aksi', data.aksi],
        ['Keterangan', data.keterangan],
      ].forEach(([label, value]) => fields.appendChild(pasangField(label, value)));
      body.appendChild(fields);
      body.appendChild(pasangBlok('Sebelum', data.sebelum));
      body.appendChild(pasangBlok('Sesudah', data.sesudah));

      modal.hidden = false;
      document.body.classList.add('filter-modal-open');
      button.setAttribute('aria-expanded', 'true');
      modal.querySelector('[data-log-detail-close]')?.focus();
    });
  });

  closeButtons.forEach((button) => button.addEventListener('click', tutup));
  modal.addEventListener('click', (e) => {
    if (e.target === modal) tutup();
  });
  modal.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      e.stopPropagation();
      tutup();
    }
  });
})();

(function () {
  const modal = document.getElementById('produkEditModal');
  if (!modal) return;

  const form = document.getElementById('produkEditForm');
  const judul = document.getElementById('produkEditTitle');
  const gambar = document.getElementById('edit_gambarPreview');
  const field = (name) => form?.querySelector(`[name="${name}"]`);
  let trigger = null;

  const bacaData = (button) => {
    try {
      return JSON.parse(button?.dataset.produkEdit || '{}');
    } catch (error) {
      return {};
    }
  };

  const isi = (name, value) => {
    const element = field(name);
    if (!element) return;

    if (element.type === 'checkbox') {
      element.checked = value === true || value === 1 || value === '1';
      return;
    }

    const teks = String(value ?? '');
    if (element.tagName === 'SELECT') {
      const opsi = Array.from(element.options);
      let cocok = opsi.find((item) => item.value === teks)
        || opsi.find((item) => item.value.toLowerCase() === teks.toLowerCase());

      if (!cocok && teks) {
        cocok = document.createElement('option');
        cocok.value = teks;
        cocok.textContent = teks;
        element.appendChild(cocok);
      }

      element.value = cocok ? cocok.value : '';
      return;
    }

    element.value = teks;
  };

  const tutup = () => {
    modal.hidden = true;
    document.body.classList.remove('filter-modal-open');
    trigger?.setAttribute('aria-expanded', 'false');
    trigger?.focus();
  };

  const buka = (button, isiDariBaris = true) => {
    const data = bacaData(button);
    trigger = button;

    const idForm = form?.querySelector('[name="edit_produk_id"]');
    if (form && data.action) form.action = data.action;
    if (idForm) idForm.value = String(data.id ?? '');
    if (judul) judul.textContent = 'Ubah produk: ' + (data.nama || '');

    if (isiDariBaris) {
      isi('nama', data.nama);
      isi('kategori', data.kategori);
      isi('harga', data.harga);
      isi('stok', data.stok);
      isi('status', data.status);
      isi('is_best_seller', data.best_seller);
      isi('deskripsi', data.deskripsi);

      if (gambar) {
        if (data.gambar) {
          gambar.src = data.gambar;
          gambar.hidden = false;
        } else {
          gambar.removeAttribute('src');
          gambar.hidden = true;
        }
      }

      const berkas = document.getElementById('edit_gambar');
      if (berkas) berkas.value = '';
    }

    modal.hidden = false;
    document.body.classList.add('filter-modal-open');
    button?.setAttribute('aria-expanded', 'true');
    modal.querySelector('[name="nama"]')?.focus();
  };

  const triggers = Array.from(document.querySelectorAll('[data-produk-edit]'));
  triggers.forEach((button) => button.addEventListener('click', () => buka(button)));

  modal.querySelectorAll('[data-produk-edit-close]').forEach((button) => button.addEventListener('click', tutup));
  modal.addEventListener('click', (e) => {
    if (e.target === modal) tutup();
  });
  modal.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      e.stopPropagation();
      tutup();
    }
  });

  if (modal.dataset.bukaError === '1') {
    const id = form?.querySelector('[name="edit_produk_id"]')?.value;
    const target = triggers.find((button) => String(bacaData(button).id || '') === String(id || ''));
    if (target) buka(target, false);
  }
})();

(function () {
  const modal = document.getElementById('produkHapusModal');
  if (!modal) return;

  const namaEl = document.getElementById('produkHapusNama');
  const metaEl = document.getElementById('produkHapusMeta');
  const gambarEl = document.getElementById('produkHapusGambar');
  const confirmBtn = document.getElementById('produkHapusConfirm');
  const closeButtons = modal.querySelectorAll('[data-produk-hapus-close]');
  const cancelBtn = modal.querySelector('.produk-hapus-actions [data-produk-hapus-close]') || closeButtons[0];
  let activeForm = null;
  let activeTrigger = null;

  const bacaData = (button) => {
    try {
      return JSON.parse(button?.dataset.produkHapus || '{}');
    } catch (error) {
      return {};
    }
  };

  const tutup = () => {
    modal.hidden = true;
    document.body.classList.remove('filter-modal-open');
    if (confirmBtn) {
      confirmBtn.disabled = false;
      confirmBtn.textContent = 'Hapus produk';
    }
    const triggerToFocus = activeTrigger;
    activeForm = null;
    activeTrigger = null;
    if (triggerToFocus) {
      triggerToFocus.setAttribute('aria-expanded', 'false');
      triggerToFocus.focus();
    }
  };

  const buka = (form, button) => {
    const data = bacaData(button);
    activeForm = form;
    activeTrigger = button;

    if (namaEl) namaEl.textContent = data.nama || 'Produk terpilih';
    if (metaEl) metaEl.textContent = [data.kategori, data.harga].filter(Boolean).join(' • ');

    if (gambarEl) {
      if (data.gambar) {
        gambarEl.src = data.gambar;
        gambarEl.alt = data.nama ? 'Foto ' + data.nama : '';
        gambarEl.hidden = false;
      } else {
        gambarEl.removeAttribute('src');
        gambarEl.alt = '';
        gambarEl.hidden = true;
      }
    }

    if (confirmBtn) {
      confirmBtn.disabled = false;
      confirmBtn.textContent = 'Hapus produk';
    }

    modal.hidden = false;
    document.body.classList.add('filter-modal-open');
    button?.setAttribute('aria-expanded', 'true');
    cancelBtn?.focus();
  };

  document.querySelectorAll('[data-produk-hapus-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const button = form.querySelector('[data-produk-hapus]');
      buka(form, button);
    });
  });

  confirmBtn?.addEventListener('click', () => {
    if (!activeForm || confirmBtn.disabled) return;
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'Menghapus...';
    HTMLFormElement.prototype.submit.call(activeForm);
  });

  closeButtons.forEach((button) => button.addEventListener('click', tutup));

  modal.addEventListener('click', (e) => {
    if (e.target === modal) tutup();
  });

  modal.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      e.stopPropagation();
      tutup();
      return;
    }

    if (e.key !== 'Tab') return;
    const focusable = Array.from(
      modal.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')
    ).filter((el) => !el.hidden);

    if (focusable.length === 0) return;
    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  });
})();
