<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/camerawowo.png') }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>

<body class="bg-[#E6E1D6] flex items-center justify-center h-screen">

    <div class="bg-[#FBF8F2] p-8 rounded-md w-96">
        <h2 class="text-2xl font-extrabold mb-6 text-center">Buat Akun</h2>

        <form id="registerForm" class="space-y-4">
            <div class="space-y-4 mb-6 p-4 bg-gray-50 border border-gray-200 rounded-md">
                <h3 class="font-bold text-gray-700">Alamat Lengkap</h3>

                <div id="wadah-provinsi">
                    <label class="block text-sm font-medium text-gray-800">Provinsi</label>
                    <select id="provinsi" name="provinsi" class="w-full select2">
                        <option value="">Pilih Provinsi...</option>
                    </select>
                </div>

                <div id="wadah-kota" class="hidden transition-all duration-300">
                    <label class="block text-sm font-medium text-gray-800 ">Kota/Kabupaten</label>
                    <select id="kota" name="kota" class="w-full select2">
                        <option value="">Pilih Kota...</option>
                    </select>
                </div>

                <div id="wadah-kecamatan" class="hidden transition-all duration-300">
                    <label class="block text-sm font-medium text-gray-800">Kecamatan</label>
                    <select id="kecamatan" name="kecamatan" class="w-full select2">
                        <option value="">Pilih Kecamatan...</option>
                    </select>
                </div>

                <div id="wadah-kelurahan" class="hidden transition-all duration-300">
                    <label class="block text-sm font-medium text-gray-800">Kelurahan/Desa</label>
                    <select id="kelurahan" name="kelurahan" class="w-full select2">
                        <option value="">Pilih Kelurahan...</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="name" class="block text-sm font-medium text-gray-800">Nama</label>
                <input type="text" id="name" name="name" required disabled
                    class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 opacity-60 cursor-not-allowed outline-none"
                    placeholder="Justinus laksana">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-800">Email</label>
                <input type="email" id="email" name="email" required disabled
                    class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 opacity-60 cursor-not-allowed outline-none"
                    placeholder="contoh@gmail.com">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-800">Password (12 karakter)</label>
                <div class="relative mt-1">
                    <input type="password" id="password" name="password" required disabled
                        class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 opacity-60 cursor-not-allowed outline-none">

                    <button type="button" onclick="togglePassword('password', this)" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-800">Konfirmasi Password</label>
                <div class="relative mt-1">
                    <input type="password" id="password_confirmation" name="password_confirmation" required disabled
                        class="block w-full px-3 py-2 pr-10 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 opacity-60 cursor-not-allowed outline-none">

                    <button type="button" onclick="togglePassword('password_confirmation', this)" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" id="btnSubmit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 ">
                Buat akun
            </button>

            <p class="text-center text-semibold">Sudah ada akun? <a href="/login" class="text-blue-500 hover:text-blue-800">login disini</a></p>
        </form>

        <div id="pesanSistem" class="mt-4 text-center text-sm hidden"></div>
    </div>

    <script>
        const API_URL = "{{ url('/api') }}";

        const token = localStorage.getItem('token_v');
        if (token) {
            window.location.href = '/index';
        }

        function buka(el) {
            el.disabled = false;
            el.classList.remove('opacity-60', 'cursor-not-allowed');
        }

        function tutup(el) {
            el.disabled = true;
            el.classList.add('opacity-60', 'cursor-not-allowed');
        }

        const inputNama = document.getElementById('name');
        const inputEmail = document.getElementById('email');
        const inputPass = document.getElementById('password');
        const inputConfirm = document.getElementById('password_confirmation');

        $(document).ready(function() {
            $('.select2').select2({
                width: '100%'
            });

            fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
                .then(response => response.json())
                .then(provinces => {
                    let options = '<option value="">Pilih Provinsi...</option>';
                    provinces.forEach(prov => {
                        options += `<option value="${prov.name}" data-id="${prov.id}">${prov.name}</option>`;
                    });
                    $('#provinsi').html(options);
                });

            $('#provinsi').on('change', function() {
                let idProv = $(this).find(':selected').data('id');

                $('#wadah-kecamatan, #wadah-kelurahan').addClass('hidden');
                $('#kota, #kecamatan, #kelurahan').html('<option value="">Pilih...</option>');
                tutup(inputNama);
                tutup(inputEmail);
                tutup(inputPass);
                tutup(inputConfirm);

                if (idProv) {
                    $('#wadah-kota').removeClass('hidden');
                    $('#kota').html('<option value="">Loading...</option>');

                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${idProv}.json`)
                        .then(response => response.json())
                        .then(regencies => {
                            let options = '<option value="">Pilih Kota...</option>';
                            regencies.forEach(kota => {
                                options += `<option value="${kota.name}" data-id="${kota.id}">${kota.name}</option>`;
                            });
                            $('#kota').html(options);
                        });
                } else {
                    $('#wadah-kota').addClass('hidden');
                }
            });

            $('#kota').on('change', function() {
                let idKota = $(this).find(':selected').data('id');

                $('#wadah-kelurahan').addClass('hidden');
                $('#kecamatan, #kelurahan').html('<option value="">Pilih...</option>');
                tutup(inputNama);

                if (idKota) {
                    $('#wadah-kecamatan').removeClass('hidden');
                    $('#kecamatan').html('<option value="">Loading...</option>');

                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${idKota}.json`)
                        .then(response => response.json())
                        .then(districts => {
                            let options = '<option value="">Pilih Kecamatan...</option>';
                            districts.forEach(kec => {
                                options += `<option value="${kec.name}" data-id="${kec.id}">${kec.name}</option>`;
                            });
                            $('#kecamatan').html(options);
                        });
                } else {
                    $('#wadah-kecamatan').addClass('hidden');
                }
            });

            $('#kecamatan').on('change', function() {
                let idKecamatan = $(this).find(':selected').data('id');

                $('#kelurahan').html('<option value="">Pilih...</option>');
                tutup(inputNama);

                if (idKecamatan) {
                    $('#wadah-kelurahan').removeClass('hidden');
                    $('#kelurahan').html('<option value="">Loading...</option>');

                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${idKecamatan}.json`)
                        .then(response => response.json())
                        .then(villages => {
                            let options = '<option value="">Pilih Kelurahan...</option>';
                            villages.forEach(kel => {
                                options += `<option value="${kel.name}">${kel.name}</option>`;
                            });
                            $('#kelurahan').html(options);
                        });
                } else {
                    $('#wadah-kelurahan').addClass('hidden');
                }
            });

            $('#kelurahan').on('change', function() {
                if ($(this).val()) {
                    buka(inputNama);
                } else {
                    tutup(inputNama);
                }
            });
        });

        inputNama.addEventListener('input', function() {
            if (this.value.trim().length >= 3) {
                buka(inputEmail);
            } else {
                tutup(inputEmail);
                tutup(inputPass);
                tutup(inputConfirm);
            }
        });

        inputEmail.addEventListener('input', function() {
            const formatEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (formatEmail.test(this.value.trim())) {
                buka(inputPass);
            } else {
                tutup(inputPass);
                tutup(inputConfirm);
                tutup(btnSubmit)
            }
        });

        inputPass.addEventListener('input', function() {
            if (this.value.length >= 8) {
                buka(inputConfirm);
            } else {
                tutup(inputConfirm);
            }
        });
        const registerForm = document.getElementById('registerForm');
        const pesanSistem = document.getElementById('pesanSistem');

        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const btn = document.getElementById('btnSubmit');
            btn.innerHTML = "Memproses...";
            btn.disabled = true;

            try {
                const res = await fetch(`${API_URL}/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: inputNama.value,
                        email: inputEmail.value,
                        password: inputPass.value,
                        password_confirmation: inputConfirm.value,
                        provinsi: $('#provinsi').val(),
                        kota: $('#kota').val(),
                        kecamatan: $('#kecamatan').val(),
                        kelurahan: $('#kelurahan').val()
                    })
                });

                const data = await res.json();

                if (res.ok) {
                    pesanSistem.innerHTML = "Berhasil! Mengalihkan ke login...";
                    pesanSistem.className = "mt-4 text-center text-sm text-green-700 block font-bold";

                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 1500);
                } else {
                    let pesanerror = data.message;
                    if (data.errors) {
                        pesanerror = Object.values(data.errors).flat().join('<br>');
                    }

                    pesanSistem.innerHTML = pesanerror;
                    pesanSistem.className = "mt-4 text-center text-sm text-red-700 block font-bold";
                }
            } catch (err) {
                pesanSistem.innerHTML = "Terjadi kesalahan koneksi server.";
                pesanSistem.className = "mt-4 text-center text-sm text-red-700 block font-bold";
            } finally {
                btn.innerHTML = "Buat akun";
                btn.disabled = false;
            }
        });

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);

            const eyeOpen = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>`;

            const eyeClosed = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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