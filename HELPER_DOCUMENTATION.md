# Custom Helper Functions Documentation

Helper functions ini menyediakan berbagai fungsi utilitas yang dapat digunakan di seluruh aplikasi Laravel.

## Available Functions

### 1. numberToRupiah($number)
Mengkonversi angka menjadi format Rupiah.

**Parameter:**
- `$number` (int|float): Angka yang akan dikonversi

**Return:** `string`

**Contoh penggunaan:**
```php
echo numberToRupiah(150000); // Output: Rp 150.000
echo numberToRupiah(1500000.50); // Output: Rp 1.500.001
```

### 2. rupiahToNumber($rupiah)
Mengkonversi string format Rupiah menjadi angka.

**Parameter:**
- `$rupiah` (string): String format Rupiah

**Return:** `int`

**Contoh penggunaan:**
```php
echo rupiahToNumber('Rp 150.000'); // Output: 150000
echo rupiahToNumber('Rp 1.500.000'); // Output: 1500000
```

### 3. generateRandomString($length = 10)
Menghasilkan string acak dengan panjang tertentu.

**Parameter:**
- `$length` (int): Panjang string yang diinginkan (default: 10)

**Return:** `string`

**Contoh penggunaan:**
```php
echo generateRandomString(); // Output: aB3kL9mN2p
echo generateRandomString(5); // Output: x7Mk2
```

### 4. get_token($length = 32)
Menghasilkan token unik menggunakan random bytes.

**Parameter:**
- `$length` (int): Panjang token yang diinginkan (default: 32)

**Return:** `string`

**Contoh penggunaan:**
```php
echo get_token(); // Output: a1b2c3d4e5f6789012345678901234567890
echo get_token(16); // Output: a1b2c3d4e5f67890
```

### 5. send_msg_telegram($message, $chat_id = null, $bot_token = null)
Mengirim pesan ke Telegram menggunakan Bot API.

**Parameter:**
- `$message` (string): Pesan yang akan dikirim
- `$chat_id` (string, optional): Chat ID Telegram (jika null, akan menggunakan env TELEGRAM_CHAT_ID)
- `$bot_token` (string, optional): Bot token Telegram (jika null, akan menggunakan env TELEGRAM_BOT_TOKEN)

**Return:** `bool`

**Setup Environment Variables:**
Tambahkan ke file `.env`:
```
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_CHAT_ID=your_chat_id_here
```

**Contoh penggunaan:**
```php
// Menggunakan environment variables
if (send_msg_telegram('Hello from Laravel!')) {
    echo 'Message sent successfully';
} else {
    echo 'Failed to send message';
}

// Menggunakan parameter manual
send_msg_telegram('Custom message', '123456789', 'your_bot_token');
```

## Installation

Helper functions ini sudah otomatis dimuat melalui Composer autoload. Tidak perlu melakukan import atau require manual.

## Notes

- Semua function menggunakan `function_exists()` check untuk menghindari konflik jika function sudah ada
- Function `send_msg_telegram()` menggunakan cURL dan memiliki error handling
- Function `rupiahToNumber()` dapat menangani berbagai format input Rupiah
- Function `get_token()` menggunakan `random_bytes()` untuk keamanan yang lebih baik