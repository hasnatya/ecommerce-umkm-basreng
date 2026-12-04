<x-user.layout title="Tambah Alamat">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/address.css') }}">
    @endpush

<div id="addr-header">
    <h2>Add Address</h2>
    <p class="breadcrumb">
        <a href="/profile">Profile</a> &rsaquo;
        <a href="/addresses">Addresses</a> &rsaquo;
        <span>Add New</span>
    </p>
</div>

<div class="addr-wrap">

    <div id="form-alert" class="alert error"></div>

    <div class="card">
        <div class="card-head">
            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
            <h3>New Address Data</h3>
        </div>
        <div class="card-body">

            <!-- Step indicators -->
            <div class="cascade-steps">
                <div class="step active" id="step-provinsi">
                    <div class="step-num">1</div>
                    <div>Province</div>
                </div>
                <div class="step" id="step-kabupaten">
                    <div class="step-num">2</div>
                    <div>Regency / City</div>
                </div>
                <div class="step" id="step-kecamatan">
                    <div class="step-num">3</div>
                    <div>Subdistrict</div>
                </div>
                <div class="step" id="step-kelurahan">
                    <div class="step-num">4</div>
                    <div>Suburb / Village</div>
                </div>
            </div>

            <!-- Label -->
            <div class="form-grid" style="margin-bottom:20px">
                <div class="field-group full">
                    <label>Address Label <span class="req">*</span></label>
                    <input type="text" id="field-label" class="styled-input"
                           placeholder="Example: Home, Office, Dorm..."
                           maxlength="50">
                </div>
            </div>

            <!-- Wilayah cascading dropdowns -->
            <p class="divider-label">Wilayah</p>
            <div class="form-grid" style="margin-bottom:0">

                <!-- Provinsi -->
                <div class="field-group full">
                    <label>Province <span class="req">*</span></label>
                    <div class="select-wrap" id="wrap-provinsi">
                        <select class="styled-select" id="sel-provinsi" disabled>
                            <option value="">Loading provinces...</option>
                        </select>
                    </div>
                </div>

                <!-- Kabupaten -->
                <div class="field-group full">
                    <label>Regency / City <span class="req">*</span></label>
                    <div class="select-wrap" id="wrap-kabupaten">
                        <select class="styled-select" id="sel-kabupaten" disabled>
                            <option value="">— Please select a province first —</option>
                        </select>
                    </div>
                    <span class="field-hint" id="hint-kabupaten"></span>
                </div>

                <!-- Kecamatan -->
                <div class="field-group full">
                    <label>Subdistrict <span class="req">*</span></label>
                    <div class="select-wrap" id="wrap-kecamatan">
                        <select class="styled-select" id="sel-kecamatan" disabled>
                            <option value="">— Please select a regency/city first —</option>
                        </select>
                    </div>
                    <span class="field-hint" id="hint-kecamatan"></span>
                </div>

                <!-- Kelurahan -->
                <div class="field-group full">
                    <label>Suburb / Village <span class="req">*</span></label>
                    <div class="select-wrap" id="wrap-kelurahan">
                        <select class="styled-select" id="sel-kelurahan" disabled>
                            <option value="">— Please select a subdistrict first —</option>
                        </select>
                    </div>
                    <span class="field-hint" id="hint-kelurahan"></span>
                </div>

            </div>

            <hr class="form-divider">
            <p class="divider-label">Complete Address</p>

            <div class="form-grid">
                <div class="field-group full">
                    <label>Street Name / Address Details <span class="req">*</span></label>
                    <textarea id="field-alamat" class="styled-textarea"
                              placeholder="Example: Jl. Contoh No. 12"></textarea>
                </div>
            </div>

            <hr class="form-divider" style="margin-top:16px">

            <!-- Default toggle -->
            <div class="toggle-row">
                <div>
                    <div class="toggle-label">Make this the main address</div>
                    <div class="toggle-sub">This address will be automatically selected during checkout</div>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" id="field-default">
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button class="btn-cancel" id="btn-cancel" type="button">
                    <i class="fas fa-arrow-left" style="margin-right:6px"></i>Cancel
                </button>
                <button class="btn-save" id="btn-save" type="button" disabled>
                    <i class="fas fa-save" style="margin-right:6px"></i>Save Address
                </button>
            </div>

        </div>
    </div>

</div><!-- /addr-wrap -->

@push('scripts')
<script>
(function() {
    const TOKEN = localStorage.getItem('auth_token');
    if (!TOKEN) { window.location.href = '/login'; return; }
    axios.defaults.headers.common['Authorization'] = `Bearer ${TOKEN}`;

    // ── State ────────────────────────────────────────
    let state = {
        provinsi_id:   null,  provinsi_name:   '',
        kabupaten_id:  null,  kabupaten_name:  '',
        kecamatan_id:  null,  kecamatan_name:  '',
        kelurahan_id:  null,  kelurahan_name:  '',
        district_id:   null,  // dari response kelurahan (e.g. "35.25.11.2014")
    };

    // ── Helpers ──────────────────────────────────────
    function showAlert(msg, type = 'error') {
        const el = document.getElementById('form-alert');
        el.innerHTML = `<i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i> ${msg}`;
        el.className = `alert ${type} show`;
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    function hideAlert() { document.getElementById('form-alert').className = 'alert error'; }

    function setLoading(wrapId, isLoading) {
        const wrap = document.getElementById(wrapId);
        if (isLoading) wrap.classList.add('loading');
        else wrap.classList.remove('loading');
    }

    function resetSelect(id, placeholder) {
        const el = document.getElementById(id);
        el.innerHTML = `<option value="">${placeholder}</option>`;
        el.disabled = true;
    }

    function setHint(id, text, isReady = false) {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = text;
        el.className = 'field-hint' + (isReady ? ' ready' : '');
    }

    function updateSteps() {
        const steps = ['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'];
        const doneMap = {
            provinsi:  !!state.provinsi_id,
            kabupaten: !!state.kabupaten_id,
            kecamatan: !!state.kecamatan_id,
            kelurahan: !!state.kelurahan_id,
        };
        let activeSet = false;
        steps.forEach((s, i) => {
            const el = document.getElementById(`step-${s}`);
            if (doneMap[s]) {
                el.className = 'step done';
                el.querySelector('.step-num').textContent = '✓';
            } else if (!activeSet) {
                el.className = 'step active';
                el.querySelector('.step-num').textContent = i + 1;
                activeSet = true;
            } else {
                el.className = 'step';
                el.querySelector('.step-num').textContent = i + 1;
            }
        });
    }

    function checkSaveEnabled() {
        const ok = state.provinsi_id && state.kabupaten_id
            && state.kecamatan_id && state.kelurahan_id
            && document.getElementById('field-alamat').value.trim();
        document.getElementById('btn-save').disabled = !ok;
    }

    // ── Provinsi ─────────────────────────────────────
    async function loadProvinsi() {
        setLoading('wrap-provinsi', true);
        try {
            const res = await axios.get('/api/shipping/provinsi');
            const list = res.data?.data?.value || res.data?.data || [];
            const sel = document.getElementById('sel-provinsi');
            sel.innerHTML = '<option value="">— Pilih Provinsi —</option>';
            list.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.dataset.name = p.name;
                opt.textContent = p.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
        } catch (e) {
            document.getElementById('sel-provinsi').innerHTML =
                '<option value="">Gagal memuat (refresh halaman)</option>';
        } finally {
            setLoading('wrap-provinsi', false);
        }
    }

    document.getElementById('sel-provinsi').addEventListener('change', async function() {
        const opt = this.options[this.selectedIndex];
        state.provinsi_id   = this.value;
        state.provinsi_name = opt.dataset.name || opt.textContent;
        // Reset downstream
        state.kabupaten_id = null; state.kabupaten_name = '';
        state.kecamatan_id = null; state.kecamatan_name = '';
        state.kelurahan_id = null; state.kelurahan_name = '';
        state.district_id  = null;

        resetSelect('sel-kabupaten', '— Pilih provinsi dulu —');
        resetSelect('sel-kecamatan', '— Pilih kabupaten dulu —');
        resetSelect('sel-kelurahan', '— Pilih kecamatan dulu —');
        setHint('hint-kabupaten', ''); setHint('hint-kecamatan', ''); setHint('hint-kelurahan', '');
        updateSteps(); checkSaveEnabled();

        if (!this.value) return;
        await loadKabupaten(this.value);
    });

    // ── Kabupaten ─────────────────────────────────────
    async function loadKabupaten(idProvinsi) {
        setLoading('wrap-kabupaten', true);
        setHint('hint-kabupaten', 'Memuat kabupaten/kota...');
        try {
            const res = await axios.get(`/api/shipping/kabupaten/${idProvinsi}`);
            const list = res.data?.data?.value || res.data?.value || res.data?.data || [];
            const sel = document.getElementById('sel-kabupaten');
            sel.innerHTML = '<option value="">— Pilih Kabupaten/Kota —</option>';
            list.forEach(k => {
                const opt = document.createElement('option');
                opt.value = k.id;
                opt.dataset.name = k.name;
                opt.textContent = k.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
            setHint('hint-kabupaten', `${list.length} kabupaten/kota tersedia`, false);
        } catch (e) {
            setHint('hint-kabupaten', 'Gagal memuat. Coba ulangi.');
        } finally {
            setLoading('wrap-kabupaten', false);
        }
    }

    document.getElementById('sel-kabupaten').addEventListener('change', async function() {
        const opt = this.options[this.selectedIndex];
        state.kabupaten_id   = this.value;
        state.kabupaten_name = opt.dataset.name || opt.textContent;
        state.kecamatan_id = null; state.kecamatan_name = '';
        state.kelurahan_id = null; state.kelurahan_name = '';
        state.district_id  = null;

        resetSelect('sel-kecamatan', '— Pilih kabupaten dulu —');
        resetSelect('sel-kelurahan', '— Pilih kecamatan dulu —');
        setHint('hint-kecamatan', ''); setHint('hint-kelurahan', '');
        updateSteps(); checkSaveEnabled();

        if (!this.value) return;
        await loadKecamatan(this.value);
    });

    // ── Kecamatan ─────────────────────────────────────
    async function loadKecamatan(idKabupaten) {
        setLoading('wrap-kecamatan', true);
        setHint('hint-kecamatan', 'Memuat kecamatan...');
        try {
            const res = await axios.get(`/api/shipping/kecamatan/${idKabupaten}`);
            const list = res.data?.data?.value || res.data?.data || [];
            const sel = document.getElementById('sel-kecamatan');
            sel.innerHTML = '<option value="">— Pilih Kecamatan —</option>';
            list.forEach(k => {
                const opt = document.createElement('option');
                opt.value = k.id;
                opt.dataset.name = k.name;
                opt.textContent = k.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
            setHint('hint-kecamatan', `${list.length} kecamatan tersedia`, false);
        } catch (e) {
            setHint('hint-kecamatan', 'Gagal memuat. Coba ulangi.');
        } finally {
            setLoading('wrap-kecamatan', false);
        }
    }

    document.getElementById('sel-kecamatan').addEventListener('change', async function() {
        const opt = this.options[this.selectedIndex];
        state.kecamatan_id   = this.value;
        state.kecamatan_name = opt.dataset.name || opt.textContent;
        state.kelurahan_id = null; state.kelurahan_name = '';
        state.district_id  = null;

        resetSelect('sel-kelurahan', '— Pilih kecamatan dulu —');
        setHint('hint-kelurahan', '');
        updateSteps(); checkSaveEnabled();

        if (!this.value) return;
        await loadKelurahan(this.value);
    });

    // ── Kelurahan ─────────────────────────────────────
    async function loadKelurahan(idKecamatan) {
        setLoading('wrap-kelurahan', true);
        setHint('hint-kelurahan', 'Memuat kelurahan/desa...');
        try {
            const res = await axios.get(`/api/shipping/kelurahan/${idKecamatan}`);
            const list = res.data?.data?.value || res.data?.data || [];
            const sel = document.getElementById('sel-kelurahan');
            sel.innerHTML = '<option value="">— Pilih Kelurahan/Desa —</option>';
            list.forEach(k => {
                const opt = document.createElement('option');
                opt.value = k.id;           // This is the district_id e.g. "35.25.11.2014"
                opt.dataset.name = k.name;
                opt.textContent = k.name;
                sel.appendChild(opt);
            });
            sel.disabled = false;
            setHint('hint-kelurahan', `${list.length} kelurahan tersedia`, false);
        } catch (e) {
            setHint('hint-kelurahan', 'Gagal memuat. Coba ulangi.');
        } finally {
            setLoading('wrap-kelurahan', false);
        }
    }

    document.getElementById('sel-kelurahan').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        state.kelurahan_id   = this.value;
        state.kelurahan_name = opt.dataset.name || opt.textContent;
        state.district_id    = this.value; // kelurahan id IS the district_id for Binderbyte
        updateSteps();

        if (this.value) {
            setHint('hint-kelurahan', `✓ Kode wilayah: ${this.value}`, true);
        }
        checkSaveEnabled();
    });

    // ── Alamat textarea ───────────────────────────────
    document.getElementById('field-alamat').addEventListener('input', checkSaveEnabled);

    // ── Save ──────────────────────────────────────────
    document.getElementById('btn-save').addEventListener('click', async function() {
        hideAlert();

        if (!state.district_id) {
            showAlert('Pilih kelurahan/desa terlebih dahulu.');
            return;
        }
        const alamat = document.getElementById('field-alamat').value.trim();
        if (!alamat) {
            showAlert('Isi detail alamat terlebih dahulu.');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<span class="spinner"></span> Menyimpan...';

        const payload = {
            label:       document.getElementById('field-label').value.trim() || null,
            alamat:      alamat,
            provinsi:    state.provinsi_name,
            kabupaten:   state.kabupaten_name,
            kecamatan:   state.kecamatan_name,
            kelurahan:   state.kelurahan_name,
            district_id: state.district_id,
            is_default:  document.getElementById('field-default').checked,
        };

        try {
            await axios.post('/api/user/addresses', payload);
            showAlert('Alamat berhasil disimpan! Mengalihkan...', 'success');

            // Redirect back to checkout or addresses list
            const params = new URLSearchParams(window.location.search);
            const redirectTo = params.get('redirect') === 'checkout' ? '/checkout' : '/addresses';
            setTimeout(() => { window.location.href = redirectTo; }, 1200);

        } catch (e) {
            const errors = e.response?.data?.errors;
            if (errors) {
                const msgs = Object.values(errors).flat().join(' ');
                showAlert(msgs);
            } else {
                showAlert(e.response?.data?.message || 'Gagal menyimpan alamat. Coba lagi.');
            }
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-save" style="margin-right:6px"></i>Simpan Alamat';
            checkSaveEnabled();
        }
    });

    // ── Cancel ────────────────────────────────────────
    document.getElementById('btn-cancel').addEventListener('click', function() {
        const params = new URLSearchParams(window.location.search);
        const redirectTo = params.get('redirect') === 'checkout' ? '/checkout' : '/addresses';
        window.location.href = redirectTo;
    });

    // ── Init ──────────────────────────────────────────
    loadProvinsi();

})();
</script>
@endpush

</x-user.layout>