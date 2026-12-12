document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-print]').forEach((button) => button.addEventListener('click', () => window.print()));
  if (new URLSearchParams(window.location.search).get('brosur') === '1') {
    const brochure = document.getElementById('brochureModal');
    if (brochure && window.bootstrap?.Modal) window.bootstrap.Modal.getOrCreateInstance(brochure).show();
  }
  const revealNodes = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.14, rootMargin: '0px 0px -30px 0px' });
    revealNodes.forEach((node) => revealObserver.observe(node));
  } else revealNodes.forEach((node) => node.classList.add('is-visible'));

  const admissionTabs = document.querySelectorAll('.admission-tab');
  admissionTabs.forEach((tab) => tab.addEventListener('click', () => {
    let data;
    try { data = JSON.parse(tab.dataset.jalur || '{}'); } catch { return; }
    if (!data) return;
    admissionTabs.forEach((item) => {
      const selected = item === tab;
      item.classList.toggle('active', selected);
      item.setAttribute('aria-selected', String(selected));
    });
    document.getElementById('admissionName').textContent = data.nama.toUpperCase();
    document.getElementById('admissionTitle').textContent = data.nama;
    document.getElementById('admissionCopy').textContent = data.deskripsi;
    document.getElementById('admissionSchedule').textContent = data.jadwal;
    document.getElementById('admissionCost').textContent = data.biaya;
  }));

  const animateCount = (node) => {
    const target = Number(node.dataset.count || 0);
    const start = performance.now();
    const duration = 850;
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      node.textContent = String(Math.round(target * (1 - Math.pow(1 - progress, 3))));
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const counters = document.querySelectorAll('.count-up');
  if ('IntersectionObserver' in window) {
    const countObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCount(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.8 });
    counters.forEach((counter) => countObserver.observe(counter));
  } else counters.forEach(animateCount);

  const form = document.getElementById('registrationForm');
  if (form) {
    const modalElement = document.getElementById('confirmModal');
    const modal = window.bootstrap?.Modal.getOrCreateInstance(modalElement);
    const summary = document.getElementById('confirmationSummary');
    const confirmButton = document.getElementById('confirmSubmit');
    const nameInput = document.getElementById('nama_lengkap');
    const nameHint = document.getElementById('nameHint');
    const major = document.getElementById('jurusan');
    const majorHint = document.getElementById('majorHint');
    const documentInputs = form.querySelectorAll('.document-input');
    documentInputs.forEach((input) => input.addEventListener('change', () => {
      const hint = input.parentElement.querySelector('.file-name');
      const file = input.files?.[0];
      hint.textContent = file ? `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB` : 'Belum ada berkas';
      if (file && file.size > 2 * 1024 * 1024) {
        input.setCustomValidity('Ukuran berkas maksimal 2 MB.');
        hint.textContent = 'Ukuran berkas maksimal 2 MB.';
      } else input.setCustomValidity('');
    }));
    const setValidity = (input, valid) => {
      input.classList.toggle('is-invalid', !valid);
      input.classList.toggle('is-valid', valid && Boolean(input.value));
    };

    nameInput.addEventListener('input', () => {
      const valid = nameInput.value.trim().length >= 3;
      nameHint.textContent = nameInput.value ? (valid ? 'Nama sudah terisi.' : 'Nama minimal 3 karakter.') : 'Gunakan nama lengkap sesuai dokumen resmi.';
      nameHint.classList.toggle('hint-error', nameInput.value.length > 0 && !valid);
      setValidity(nameInput, valid);
    });
    nameInput.addEventListener('keyup', (event) => {
      if (event.key === 'Enter') { event.preventDefault(); form.requestSubmit(); }
    });
    major.addEventListener('change', () => {
      majorHint.textContent = major.value ? `Pilihan ${major.value} dipilih. Kamu dapat mengubahnya kapan saja sebelum mengirim.` : 'Pilih bidang yang paling sesuai dengan minatmu.';
      setValidity(major, Boolean(major.value));
    });
    form.querySelectorAll('input, select, textarea').forEach((input) => {
      input.addEventListener('input', () => {
        if (input.type !== 'radio') setValidity(input, input.checkValidity());
      });
    });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        form.reportValidity();
        const firstInvalid = form.querySelector(':invalid');
        firstInvalid?.focus();
        return;
      }
      const tooLarge = [...documentInputs].find((input) => input.files?.[0]?.size > 2 * 1024 * 1024);
      if (tooLarge) { tooLarge.reportValidity(); tooLarge.focus(); return; }
      const values = new FormData(form);
      const gender = form.querySelector('input[name="jenis_kelamin"]:checked')?.value || '';
      const items = [
        ['Nama lengkap', values.get('nama_lengkap')], ['NISN', values.get('nisn')],
        ['Tempat, tanggal lahir', `${values.get('tempat_lahir')}, ${values.get('tanggal_lahir')}`],
        ['Jenis kelamin', gender], ['Alamat', values.get('alamat')],
        ['Asal sekolah', values.get('asal_sekolah')], ['Nomor HP', values.get('no_hp')], ['Jurusan', values.get('jurusan')],
        ['Kartu Keluarga', documentInputs[0]?.files?.[0]?.name || 'Belum diunggah'],
        ['Rapor', documentInputs[1]?.files?.[0]?.name || 'Belum diunggah'],
        ['Ijazah / SKL', documentInputs[2]?.files?.[0]?.name || 'Belum diunggah']
      ];
      summary.replaceChildren(...items.map(([label, value]) => {
        const wrapper = document.createElement('div'); wrapper.className = 'summary-item';
        const dt = document.createElement('dt'); dt.textContent = label;
        const dd = document.createElement('dd'); dd.textContent = value || '—';
        wrapper.append(dt, dd); return wrapper;
      }));
      if (modal) {
        modal.show();
      } else if (window.confirm('Apakah data pendaftaran sudah benar dan ingin dikirim?')) {
        form.submit();
      }
    });
    confirmButton?.addEventListener('click', () => {
      confirmButton.disabled = true;
      confirmButton.innerHTML = 'Mengirim…';
      form.submit();
    });
  }

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });
});
