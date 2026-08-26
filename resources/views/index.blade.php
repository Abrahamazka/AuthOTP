<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/camerawowo.png') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #E6E1D6;
        }

        .font-mono {
            font-family: 'IBM Plex Mono', monospace;
        }
    </style>
</head>

<body class="bg-[#E6E1D6] min-h-screen">
    <header class="flex items-center justify-between bg-[#FBF8F2] px-6 py-4 border-b border-gray-200/80 shadow-sm sticky top-0 z-40">
        <div class="flex items-center space-x-3">
            <div id="avatarWadah" class="w-11 h-11 rounded-full border border-gray-300 flex items-center justify-center overflow-hidden shadow-sm relative bg-white transition-all">
                <span id="indexAvatarText" class="font-bold text-base text-gray-800"></span>
                <img id="indexAvatarImg" src="" alt="Foto Profil" class="w-full h-full object-cover hidden">
            </div>

            <span id="welcomeText" class="text-gray-800 font-mono text-sm font-medium ">Selamat datang!</span>
        </div>

        <div class="flex items-center gap-3">

            <a href="/profile" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-lg text-sm transition-all shadow-sm">
                Profil
            </a>

            <button id="btnLogout" class="px-3.5 py-2 border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-medium rounded-lg text-sm transition-all">
                Keluar
            </button>
        </div>
    </header>

    <main class="max-w-5xl mx-auto p-6">
    </main>

    <script>
        const API_URL = "{{ url('/api') }}";
        const token = localStorage.getItem('token_v');

        if (!token) {
            window.location.href = '/login';
        } else {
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
                    const userData = response.user ? response.user : response;

                    if (userData.role === 'admin') {
                        window.location.href = '/admin';
                        return;
                    }

                    document.getElementById('welcomeText').innerHTML = `Selamat datang, <span class="text-[#0B5D44] font-bold">${userData.name || 'User'}!</span>`;

                    const avatarImg = document.getElementById('indexAvatarImg');
                    const avatarText = document.getElementById('indexAvatarText');
                    const avatarWadah = document.getElementById('avatarWadah');

                    if (userData.foto) {
                        avatarImg.src = 'http://127.0.0.1:8000/storage/' + userData.foto;
                        avatarImg.classList.remove('hidden');
                        avatarText.classList.add('hidden');
                        avatarWadah.className = "w-11 h-11 rounded-full border border-gray-300 flex items-center justify-center overflow-hidden shadow-sm relative bg-white";
                    } else {
                        avatarText.innerText = (userData.name || 'U').charAt(0).toUpperCase();
                        avatarImg.classList.add('hidden');
                        avatarText.classList.remove('hidden');

                        const warnaRetro = getRetroColor(userData.name);
                        avatarWadah.className = `w-11 h-11 rounded-full border border-gray-300 flex items-center justify-center overflow-hidden shadow-sm relative text-black ${warnaRetro}`;
                    }
                })
                .catch(() => {
                    localStorage.removeItem('token_v');
                    window.location.href = '/login';
                });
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

        const btnLogout = document.getElementById('btnLogout');
        btnLogout.addEventListener('click', async () => {
            const token = localStorage.getItem('token_v');
            btnLogout.innerText = 'KELUAR...';

            try {
                const res = await fetch(`${API_URL}/logout`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    localStorage.removeItem('token_v');
                    window.location.href = '/login';
                } else {
                    alert('Gagal logout: ' + data.message);
                    btnLogout.innerText = 'Keluar';
                }
            } catch (err) {
                alert('Terjadi kesalahan jaringan.');
                btnLogout.innerText = 'Keluar';
            }
        });
    </script>
</body>

</html>