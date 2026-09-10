<div style="background-color: #ffffff; padding: 40px 0; font-family: Arial, sans-serif;">
    <div style="max-width: 350px; margin: 0 auto; background-color: #000000; padding: 30px; border-radius: 4px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); text-align: center;">

        <h2 style="color: #ffffff; margin-top: 0; font-size: 22px; font-weight: bold;">Verifikasi Email Anda</h2>

        <p style="color: #ffffff; font-size: 15px; line-height: 1.5; margin-bottom: 25px;">
            Klik tombol di bawah ini untuk memverifikasi alamat email Anda dan mengaktifkan akun:
        </p>

        <a href="{{ $url }}" style="background-color: #ffffff; color: #000000; text-decoration: none; padding: 14px 28px; border-radius: 6px; font-weight: bold; font-size: 15px; display: inline-block; margin-bottom: 24px;">
            Verifikasi Sekarang
        </a>

        <div style="height: 1px; background-color: #333333; margin: 0 0 20px 0;"></div>

        <p style="color: #b1acac; font-size: 13px; margin-bottom: 15px;">
            Link ini hanya berlaku selama <strong style="color: #ffffff;">60 menit</strong>. Jika Anda tidak merasa mendaftar, abaikan email ini.
        </p>

        <p style="color: #777777; font-size: 11px; margin-bottom: 0; line-height: 1.4; word-break: break-all;">
            Jika tombol tidak berfungsi, salin dan tempel tautan berikut di browser Anda:<br>
            <a href="{{ $url }}" style="color: #4a90e2; text-decoration: underline;">{{ $url }}</a>
        </p>

    </div>
</div>