<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/camerawowo.png') }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            display: none;
        }

        html,
        body {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 2px solid #2B2318 !important;
            border-radius: 0 !important;
            background-color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
        }

        .select2-dropdown {
            border: 2px solid #2B2318 !important;
            border-radius: 0 !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
        }

        .select2-search__field {
            outline: none !important;
            border: 2px solid #2B2318 !important;
            text-transform: uppercase !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }
    </style>

</head>

<body class="bg-[#E6E1D6] min-h-screen p-8">

    <div class="max-w-3xl mx-auto bg-[#FBF6EA] border-2 border-[#2B2318] flex flex-col">

        <div class="p-8">
            <div class="flex justify-end w-full mb-4">
                <a href="#" id="btnKembali" class="px-4 py-2 border-2 border-[#2B2318] text-xs font-bold uppercase tracking-wider hover:bg-[#EDE0BC] transition-colors bg-[#FBF6EA]">
                    Kembali
                </a>
            </div>

            <div id="pesanSistem" class="hidden mb-6 p-3 border-2 border-[#2B2318] text-xs font-bold text-center uppercase"></div>

            <div class="flex flex-col items-center mb-8">
                <div id="avatarWadah" class="w-24 h-24 rounded-full border-2 border-[#2B2318] flex items-center justify-center text-3xl font-bold shadow-sm overflow-hidden relative">
                    <span id="avatarText">U</span>
                    <img id="avatarImg" src="" class="hidden w-full h-full object-cover">
                </div>
                <div class="flex gap-2 mt-4">
                    <input type="file" id="fotoInput" class="hidden" accept="image/*">
                    <button id="btnPilihFoto" onclick="document.getElementById('fotoInput').click()" class="border-2 border-[#2B2318] bg-amber-300 px-3 py-1 text-[10px] font-bold uppercase hover:bg-amber-400 transition-colors">
                        Pilih Foto
                    </button>
                    <button id="btnHapusFoto" class="hidden border-2 border-[#2B2318] bg-red-400 px-3 py-1 text-[10px] font-bold uppercase hover:bg-red-500 transition-colors">
                        Hapus
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5 text-sm">
                <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] border-b-2 border-[#2B2318] pb-1">Data Pribadi</div>

                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Nama Lengkap</label>
                    <div id="namaUser" class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold    min-h-[36px] flex items-center"></div>
                    <input type="text" id="inputNamaUser" class="hidden w-full border-2 border-[#2B2318] p-2 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC]">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email</label>
                    <div id="emailUser" class="w-full border-2 border-[#2B2318] bg-[#E6E1D6] text-gray-500 p-2 text-xs font-bold min-h-[36px] flex items-center cursor-not-allowed"></div>
                </div>

                <div class="sm:col-span-2 text-[10px] uppercase tracking-widest text-[#8A7F5E] border-b-2 border-[#2B2318] pb-1 mt-2">Alamat Domisili</div>

                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Provinsi</label>
                    <div id="provinsiUser" class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center"></div>
                    <select id="inputProvinsi" class="hidden w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC]"></select>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kota / Kabupaten</label>
                    <div id="kotaUser" class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center"></div>
                    <select id="inputKota" class="hidden w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC]"></select>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kecamatan</label>
                    <div id="kecamatanUser" class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center"></div>
                    <select id="inputKecamatan" class="hidden w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC]"></select>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Kelurahan</label>
                    <div id="kelurahanUser" class="w-full border-2 border-[#2B2318] bg-white p-2 text-xs font-bold uppercase min-h-[36px] flex items-center"></div>
                    <select id="inputKelurahan" class="hidden w-full border-2 border-[#2B2318] p-2 text-xs font-bold uppercase bg-white outline-none focus:bg-[#EDE0BC]"></select>
                </div>

                <div class="sm:col-span-2 mt-2">
                    <button id="btnEdit" class="w-full py-2 border-2 border-[#2B2318] bg-[#2B2318] text-white hover:bg-black text-xs font-bold uppercase tracking-wider transition-colors">
                        Edit Profil
                    </button>
                    <div id="wadahSimpan" class="hidden flex gap-2 w-full">
                        <button id="btnBatal" class="flex-1 py-2 border-2 border-[#2B2318] bg-[#EDE0BC] text-black hover:bg-[#DED2AE] text-xs font-bold uppercase tracking-wider transition-colors">
                            Batal
                        </button>
                        <button id="btnSimpan" class="flex-1 py-2 border-2 border-[#2B2318] bg-[#B4F0C3] text-black hover:bg-[#93ECA8] text-xs font-bold uppercase tracking-wider transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t-2 border-dashed border-[#2B2318]">
                <h3 class="text-[12px] font-bold text-black uppercase tracking-widest mb-4">Ganti Email Akun</h3>

                <div id="wadahMintaOtp" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Password Saat Ini</label>
                            <div class="relative flex items-center">
                                <input type="password" id="emailCurrentPassword" class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC] transition-colors" placeholder="••••••••">
                                <button type="button" onclick="togglePassword('emailCurrentPassword', this)" class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318] focus:outline-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Email Baru</label>
                            <input type="email" id="emailBaru" class="w-full border-2 border-[#2B2318] p-2 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC] transition-colors" placeholder="emailbaru@gmail.com">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button id="btnKirimOtp" type="button" class="px-6 py-2 border-2 border-[#2B2318] bg-yellow-400 text-black text-xs font-bold uppercase hover:bg-yellow-500 transition-colors">
                            Kirim Kode OTP
                        </button>
                    </div>
                </div>

                <div id="wadahVerifikasiOtp" class="hidden space-y-4">
                    <div class="bg-[#EDE0BC] border-2 border-[#2B2318] p-3 text-center text-xs font-bold text-gray-800">
                        Kode OTP telah dikirim ke: <span id="tampilEmailTujuan" class="text-blue-700 underline font-extrabold"></span>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1 text-center">Masukkan 8 Digit Kode OTP</label>
                        <input type="text" id="inputOtp" maxlength="8" class="w-48 mx-auto block text-center tracking-[0.5em] text-lg font-extrabold border-2 border-[#2B2318] p-2 bg-white outline-none focus:bg-[#EDE0BC]" placeholder="12345678">
                    </div>

                    <div class="flex justify-between items-center">
                        <button id="btnBatalOtp" type="button" class="text-xs font-bold underline hover:text-red-600 uppercase">
                            Batal
                        </button>

                        <button id="btnVerifikasiOtp" type="button" class="px-6 py-2 border-2 border-[#2B2318] bg-green-400 text-black text-xs font-bold uppercase hover:bg-green-500 transition-colors">
                            Verifikasi & Simpan Email
                        </button>
                    </div>
                </div>

                <div id="pesanEmail" class="hidden mt-4 text-xs font-bold text-center uppercase p-2 border-2 border-[#2B2318]"></div>
            </div>

            <div class="mt-8 pt-6 border-t-2 border-dashed border-[#2B2318]">
                <h3 class="text-[12px] font-bold text-black uppercase tracking-widest mb-4">Ganti Password</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Password Saat Ini</label>
                        <div class="relative flex items-center">
                            <input type="password" id="currentPassword" class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC] transition-colors">
                            <button type="button" onclick="togglePassword('currentPassword', this)" class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318] focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Password Baru</label>
                        <div class="relative flex items-center">
                            <input type="password" id="newPassword" class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC] transition-colors">
                            <button type="button" onclick="togglePassword('newPassword', this)" class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318] focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-[#8A7F5E] mb-1">Konfirmasi Password Baru</label>
                        <div class="relative flex items-center">
                            <input type="password" id="newPassword_confirmation" class="w-full border-2 border-[#2B2318] p-2 pr-10 text-xs font-bold bg-white outline-none focus:bg-[#EDE0BC] transition-colors">
                            <button type="button" onclick="togglePassword('newPassword_confirmation', this)" class="absolute right-3 text-[#8A7F5E] hover:text-[#2B2318] focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div id="pesanPassword" class="hidden mt-4 text-xs font-bold text-center uppercase p-2 border-2 border-[#2B2318]"></div>

                <div class="mt-4 flex justify-end">
                    <button id="btnGantiPassword" class="px-6 py-2 border-2 border-[#2B2318] bg-blue-400 text-black text-xs font-bold uppercase hover:bg-blue-500 transition-colors">
                        Simpan Password
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        const API_URL = "{{ url('/api') }}";
        const token = localStorage.getItem('token_v');

        const btnEdit = document.getElementById('btnEdit');
        const btnBatal = document.getElementById('btnBatal');
        const btnSimpan = document.getElementById('btnSimpan');
        const wadahSimpan = document.getElementById('wadahSimpan');
        const pesanSistem = document.getElementById('pesanSistem');
        const avatarImg = document.getElementById('avatarImg');
        const avatarText = document.getElementById('avatarText');
        const fotoInput = document.getElementById('fotoInput');
        const btnHapusFoto = document.getElementById('btnHapusFoto');
        const txtNama = document.getElementById('namaUser');
        const txtProvinsi = document.getElementById('provinsiUser');
        const txtKota = document.getElementById('kotaUser');
        const txtKecamatan = document.getElementById('kecamatanUser');
        const txtKelurahan = document.getElementById('kelurahanUser');
        const inpNama = document.getElementById('inputNamaUser');
        const inpProvinsi = document.getElementById('inputProvinsi');
        const inpKota = document.getElementById('inputKota');
        const inpKecamatan = document.getElementById('inputKecamatan');
        const inpKelurahan = document.getElementById('inputKelurahan');
        const apiWilayah = 'https://www.emsifa.com/api-wilayah-indonesia/api';

        if (!token) {
            window.location.href = '/login';
        } else {
            loadDataProfil();
        }

        function getRetroColor(name) {
            const colors = [
                'bg-[#B4F0C3]',
                'bg-[#D4C4FA]',
                'bg-[#FCA5A5]',
                'bg-[#FCD34D]',
                'bg-[#93C5FD]',
                'bg-[#F9A8D4]'
            ];
            const charCode = (name || 'U').toUpperCase().charCodeAt(0);
            return colors[charCode % colors.length];
        }

        function loadDataProfil() {
            fetch(`${API_URL}/profil`, {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Unauthenticated');
                    return res.json();
                })
                .then(response => {
                    const user = response.user ? response.user : response;

                    txtNama.innerText = user.name || '-';
                    document.getElementById('emailUser').innerText = user.email || '-';
                    txtProvinsi.innerText = user.provinsi || '-';
                    txtKota.innerText = user.kota || '-';
                    txtKecamatan.innerText = user.kecamatan || '-';
                    txtKelurahan.innerText = user.kelurahan || '-';

                    if (user.foto) {
                        avatarImg.src = `/storage/${user.foto}`;
                        avatarImg.classList.remove('hidden');
                        avatarText.classList.add('hidden');
                        btnHapusFoto.classList.remove('hidden');

                        document.getElementById('avatarWadah').className = "w-24 h-24 rounded-full border-2 border-[#2B2318] flex items-center justify-center text-3xl font-bold shadow-sm overflow-hidden relative bg-white";
                    } else {
                        avatarText.innerText = (user.name || 'U').charAt(0).toUpperCase();
                        avatarImg.classList.add('hidden');
                        avatarText.classList.remove('hidden');
                        btnHapusFoto.classList.add('hidden');

                        const warnaWadah = getRetroColor(user.name);
                        document.getElementById('avatarWadah').className = `w-24 h-24 rounded-full border-2 border-[#2B2318] flex items-center justify-center text-3xl font-bold text-black shadow-sm overflow-hidden relative ${warnaWadah}`;
                    }

                    const btnKembali = document.getElementById('btnKembali');
                    if (btnKembali) {
                        if (user.role === 'admin') {
                            btnKembali.href = '/admin';
                        } else {
                            btnKembali.href = '/index';
                        }
                    }
                })
                .catch(() => {
                    localStorage.removeItem('token_v');
                    window.location.href = '/login';
                });
        }

        function toggleEditMode(isEditing) {
            txtNama.classList.toggle('hidden', isEditing);
            txtProvinsi.classList.toggle('hidden', isEditing);
            txtKota.classList.toggle('hidden', isEditing);
            txtKecamatan.classList.toggle('hidden', isEditing);
            txtKelurahan.classList.toggle('hidden', isEditing);

            inpNama.classList.toggle('hidden', !isEditing);
            inpProvinsi.classList.toggle('hidden', !isEditing);
            inpKota.classList.toggle('hidden', !isEditing);
            inpKecamatan.classList.toggle('hidden', !isEditing);
            inpKelurahan.classList.toggle('hidden', !isEditing);

            btnEdit.classList.toggle('hidden', isEditing);
            wadahSimpan.classList.toggle('hidden', !isEditing);
            pesanSistem.classList.add('hidden');

            if (isEditing) {
                $('#inputProvinsi, #inputKota, #inputKecamatan, #inputKelurahan').select2({
                    width: '100%'
                });
            } else {
                if ($('#inputProvinsi').hasClass("select2-hidden-accessible")) {
                    $('#inputProvinsi, #inputKota, #inputKecamatan, #inputKelurahan').select2('destroy');
                }
            }
        }

        $('#inputProvinsi').on('change', function() {
            let idProv = $(this).find(':selected').data('id');
            if (!idProv) return;

            $('#inputKota').html('<option value="">Loading...</option>');
            $('#inputKecamatan, #inputKelurahan').html('<option value="">Pilih...</option>');

            fetch(`${apiWilayah}/regencies/${idProv}.json`)
                .then(res => res.json())
                .then(data => {
                    let options = '<option value="">Pilih Kota...</option>';
                    data.forEach(kota => {
                        options += `<option value="${kota.name}" data-id="${kota.id}">${kota.name}</option>`;
                    });
                    $('#inputKota').html(options).trigger('change.select2');
                });
        });

        $('#inputKota').on('change', function() {
            let idKota = $(this).find(':selected').data('id');
            if (!idKota) return;

            $('#inputKecamatan').html('<option value="">Loading...</option>');
            $('#inputKelurahan').html('<option value="">Pilih...</option>');

            fetch(`${apiWilayah}/districts/${idKota}.json`)
                .then(res => res.json())
                .then(data => {
                    let options = '<option value="">Pilih Kecamatan...</option>';
                    data.forEach(kec => {
                        options += `<option value="${kec.name}" data-id="${kec.id}">${kec.name}</option>`;
                    });
                    $('#inputKecamatan').html(options).trigger('change.select2');
                });
        });

        $('#inputKecamatan').on('change', function() {
            let idKec = $(this).find(':selected').data('id');
            if (!idKec) return;

            $('#inputKelurahan').html('<option value="">Loading...</option>');

            fetch(`${apiWilayah}/villages/${idKec}.json`)
                .then(res => res.json())
                .then(data => {
                    let options = '<option value="">Pilih Kelurahan...</option>';
                    data.forEach(kel => {
                        options += `<option value="${kel.name}" data-id="${kel.id}">${kel.name}</option>`;
                    });
                    $('#inputKelurahan').html(options).trigger('change.select2');
                });
        });

        btnEdit.addEventListener('click', () => {
            inpNama.value = txtNama.innerText !== '-' ? txtNama.innerText : '';

            $('#inputProvinsi').html(`<option value="${txtProvinsi.innerText}">${txtProvinsi.innerText}</option>`);
            $('#inputKota').html(`<option value="${txtKota.innerText}">${txtKota.innerText}</option>`);
            $('#inputKecamatan').html(`<option value="${txtKecamatan.innerText}">${txtKecamatan.innerText}</option>`);
            $('#inputKelurahan').html(`<option value="${txtKelurahan.innerText}">${txtKelurahan.innerText}</option>`);

            fetch(`${apiWilayah}/provinces.json`)
                .then(res => res.json())
                .then(data => {
                    let options = `<option value="">Pilih Provinsi...</option>`;
                    data.forEach(prov => {
                        let selected = (prov.name === txtProvinsi.innerText) ? 'selected' : '';
                        options += `<option value="${prov.name}" data-id="${prov.id}" ${selected}>${prov.name}</option>`;
                    });
                    $('#inputProvinsi').html(options).trigger('change.select2');
                });

            toggleEditMode(true);
        });

        btnBatal.addEventListener('click', () => {
            toggleEditMode(false);
        });

        btnSimpan.addEventListener('click', async () => {
            btnSimpan.innerHTML = "Menyimpan...";
            btnSimpan.disabled = true;

            try {
                const res = await fetch(`${API_URL}/profil/update`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: inpNama.value,
                        provinsi: inpProvinsi.value,
                        kota: inpKota.value,
                        kecamatan: inpKecamatan.value,
                        kelurahan: inpKelurahan.value
                    })
                });

                const data = await res.json();

                if (res.ok) {
                    pesanSistem.innerHTML = data.message;
                    pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-green-100 text-green-700 block";
                    loadDataProfil();
                    toggleEditMode(false);
                } else {
                    pesanSistem.innerHTML = data.message || "Data tidak valid";
                    pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-red-100 text-red-700 block";
                }
            } catch (error) {
                pesanSistem.innerHTML = "Server error atau koneksi terputus.";
                pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-red-100 text-red-700 block";
            } finally {
                btnSimpan.innerHTML = "Simpan Perubahan";
                btnSimpan.disabled = false;
            }
        });

        fotoInput.addEventListener('change', async function() {
            const file = this.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('foto', file);

            pesanSistem.innerHTML = "Mengunggah foto, mohon tunggu...";
            pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-blue-100 text-blue-700 block";
            pesanSistem.classList.remove('hidden');

            try {
                const res = await fetch(`${API_URL}/profil/foto`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();

                if (res.ok) {
                    pesanSistem.innerHTML = data.message;
                    pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-green-100 text-green-700 block";

                    avatarImg.src = data.foto_url;
                    avatarImg.classList.remove('hidden');
                    avatarText.classList.add('hidden');
                } else {
                    pesanSistem.innerHTML = (data.message || "File tidak sesuai format");
                    pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-red-100 text-red-700 block";
                }
            } catch (error) {
                pesanSistem.innerHTML = " Server error saat mengunggah foto.";
                pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-red-100 text-red-700 block";
            }
        });

        btnHapusFoto.addEventListener('click', async () => {
            if (!confirm('Yakin ingin menghapus foto profil?')) return;

            pesanSistem.innerHTML = "Menghapus foto...";
            pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-blue-100 text-blue-700 block";
            pesanSistem.classList.remove('hidden');

            try {
                const res = await fetch(`${API_URL}/profil/foto`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    pesanSistem.innerHTML = data.message;
                    pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-green-100 text-green-700 block";
                    loadDataProfil();
                } else {
                    pesanSistem.innerHTML = data.message;
                    pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-red-100 text-red-700 block";
                }
            } catch (error) {
                pesanSistem.innerHTML = "Server error saat menghapus foto.";
                pesanSistem.className = "mb-4 p-3 rounded-lg text-sm font-bold text-center bg-red-100 text-red-700 block";
            }
        });

        const wadahMintaOtp = document.getElementById('wadahMintaOtp');
        const wadahVerifikasiOtp = document.getElementById('wadahVerifikasiOtp');
        const btnKirimOtp = document.getElementById('btnKirimOtp');
        const btnVerifikasiOtp = document.getElementById('btnVerifikasiOtp');
        const btnBatalOtp = document.getElementById('btnBatalOtp');

        function tampilkanPesanEmail(teks, classWarna) {
            const pesanBox = document.getElementById('pesanEmail');
            pesanBox.innerHTML = teks;
            pesanBox.className = `mt-4 text-xs font-bold text-center uppercase p-2 block border-2 border-[#2B2318] ${classWarna}`;
            setTimeout(() => pesanBox.classList.add('hidden'), 5000);
        }

        btnKirimOtp.addEventListener('click', async () => {
            const currentPassword = document.getElementById('emailCurrentPassword').value;
            const newEmail = document.getElementById('emailBaru').value.trim();

            if (!currentPassword || !newEmail) {
                tampilkanPesanEmail('Password saat ini dan email baru wajib diisi!', 'bg-red-100 text-red-700');
                return;
            }

            btnKirimOtp.disabled = true;
            btnKirimOtp.innerText = 'Mengirim OTP...';

            try {
                const res = await fetch(`${API_URL}/profil/email/request-otp`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        current_password: currentPassword,
                        new_email: newEmail
                    })
                });

                const data = await res.json();

                if (res.ok) {
                    tampilkanPesanEmail(data.message, 'bg-green-100 text-green-700');
                    document.getElementById('tampilEmailTujuan').innerText = newEmail;

                    wadahMintaOtp.classList.add('hidden');
                    wadahVerifikasiOtp.classList.remove('hidden');
                } else {
                    const errDetail = data.errors ? Object.values(data.errors).flat().join('<br>') : data.message;
                    tampilkanPesanEmail(errDetail, 'bg-red-100 text-red-700');
                }
            } catch (err) {
                tampilkanPesanEmail('Terjadi kesalahan koneksi server.', 'bg-red-100 text-red-700');
            } finally {
                btnKirimOtp.disabled = false;
                btnKirimOtp.innerText = 'Kirim Kode OTP';
            }
        });

        btnVerifikasiOtp.addEventListener('click', async () => {
            const otp = document.getElementById('inputOtp').value.trim();

            if (!otp || otp.length !== 8) {
                tampilkanPesanEmail('Masukkan 8 digit kode OTP dengan benar!', 'bg-red-100 text-red-700');
                return;
            }

            btnVerifikasiOtp.disabled = true;
            btnVerifikasiOtp.innerText = 'Memverifikasi...';

            try {
                const res = await fetch(`${API_URL}/profil/email/verify-otp`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        otp: otp
                    })
                });

                const data = await res.json();

                if (res.ok) {
                    tampilkanPesanEmail(data.message, 'bg-green-100 text-green-700');

                    document.getElementById('emailUser').innerText = data.new_email;
                    document.getElementById('emailCurrentPassword').value = '';
                    document.getElementById('emailBaru').value = '';
                    document.getElementById('inputOtp').value = '';

                    wadahVerifikasiOtp.classList.add('hidden');
                    wadahMintaOtp.classList.remove('hidden');
                } else {
                    const errDetail = data.errors ? Object.values(data.errors).flat().join('<br>') : data.message;
                    tampilkanPesanEmail(errDetail, 'bg-red-100 text-red-700');
                }
            } catch (err) {
                tampilkanPesanEmail('Terjadi kesalahan koneksi server.', 'bg-red-100 text-red-700');
            } finally {
                btnVerifikasiOtp.disabled = false;
                btnVerifikasiOtp.innerText = 'Verifikasi & Simpan Email';
            }
        });

        btnBatalOtp.addEventListener('click', () => {
            document.getElementById('inputOtp').value = '';
            wadahVerifikasiOtp.classList.add('hidden');
            wadahMintaOtp.classList.remove('hidden');
        });

        document.getElementById('btnGantiPassword').addEventListener('click', async () => {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const newPasswordConfirmation = document.getElementById('newPassword_confirmation').value;
            const btn = document.getElementById('btnGantiPassword');

            if (!currentPassword || !newPassword || !newPasswordConfirmation) {
                tampilkanPesanPw('Semua kolom password wajib diisi!', 'bg-red-100 text-red-700');
                return;
            }

            if (currentPassword === newPassword) {
                tampilkanPesanPw('Password baru tidak boleh sama dengan password saat ini!', 'bg-red-100 text-red-700');
                return;
            }

            if (newPassword !== newPasswordConfirmation) {
                tampilkanPesanPw('Konfirmasi password baru tidak cocok!', 'bg-red-100 text-red-700');
                return;
            }

            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            try {
                const res = await fetch(`${API_URL}/profil/password`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        current_password: currentPassword,
                        new_password: newPassword,
                        new_password_confirmation: newPasswordConfirmation
                    })
                });

                const data = await res.json();

                if (res.ok) {
                    tampilkanPesanPw(data.message, 'bg-green-100 text-green-700');
                    document.getElementById('currentPassword').value = '';
                    document.getElementById('newPassword').value = '';
                    document.getElementById('newPassword_confirmation').value = '';
                } else {
                    const errDetail = data.errors ? Object.values(data.errors).flat().join('<br>') : data.message;
                    tampilkanPesanPw(errDetail, 'bg-red-100 text-red-700');
                }
            } catch (err) {
                tampilkanPesanPw('Terjadi kesalahan koneksi.', 'bg-red-100 text-red-700');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Simpan Password';
            }
        });

        function tampilkanPesanPw(teks, classWarna) {
            const pesanBox = document.getElementById('pesanPassword');
            pesanBox.innerHTML = teks;
            pesanBox.className = `mt-4 text-xs font-bold text-center uppercase p-2 block border-2 border-[#2B2318] ${classWarna}`;
            setTimeout(() => pesanBox.classList.add('hidden'), 4000);
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);

            const eyeOpen = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>`;

            const eyeClosed = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
            </svg>`;

            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = eyeClosed;
            } else {
                input.type = 'password';
                btn.innerHTML = eyeOpen;
            }
        }
    </script>
</body>

</html>