<?php
// ─── core/Cookie.php ───

class Cookie {
    
    /**
     * Membuat atau mengatur Cookie baru secara aman
     * 
     * @param string $name Nama cookie
     * @param string $value Nilai cookie
     * @param int $days Durasi cookie dalam hitungan hari (default: 30 hari)
     * @param string $path Path direktori tempat cookie berlaku
     */
    public static function set($name, $value, $days = 30, $path = '/') {
        // Hitung waktu kadaluarsa (sekarang + jumlah hari)
        $expiry = time() + ($days * 24 * 60 * 60);

        // Opsi keamanan Cookie (Sangat disarankan untuk PHP 7.3 ke atas)
        $options = [
            'expires' => $expiry,
            'path' => $path,
            'domain' => '',       // Kosongkan agar berlaku di domain saat ini
            'secure' => false,    // Ubah ke 'true' jika website Anda sudah wajib HTTPS/SSL
            'httponly' => true,   // 'true' agar tidak bisa dicuri lewat JavaScript (XSS)
            'samesite' => 'Lax'   // 'Lax' mencegah pengiriman cookie dari web pihak ketiga (CSRF)
        ];

        return setcookie($name, $value, $options);
    }

    /**
     * Mengambil nilai dari sebuah Cookie
     * 
     * @param string $name Nama cookie
     * @param mixed $default Nilai kembalian jika cookie tidak ditemukan
     */
    public static function get($name, $default = null) {
        return isset($_COOKIE[$name]) ? $_COOKIE[$name] : $default;
    }

    /**
     * Mengecek apakah sebuah Cookie ada
     * 
     * @param string $name Nama cookie
     */
    public static function has($name) {
        return isset($_COOKIE[$name]);
    }

    /**
     * Menghapus sebuah Cookie
     * 
     * @param string $name Nama cookie
     * @param string $path Path tempat cookie dibuat (harus sama dengan saat dibuat)
     */
    public static function delete($name, $path = '/') {
        if (self::has($name)) {
            // Untuk menghapus, kita atur waktu kadaluarsanya ke masa lalu (-1 jam)
            $options = [
                'expires' => time() - 3600,
                'path' => $path,
                'domain' => '',
                'secure' => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ];
            
            setcookie($name, '', $options);
            unset($_COOKIE[$name]); // Hapus juga dari variabel global saat ini
            
            return true;
        }
        return false;
    }
}