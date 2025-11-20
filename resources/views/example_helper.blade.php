
<div style="max-width:600px;margin:auto;padding:2rem;">
    <h2>Contoh Implementasi Helper</h2>
    <ul style="font-size:1.1em;">
        <li><strong>numberToRupiah({{ $angka }}):</strong> {{ $numberToRupiah }}</li>
        <li><strong>rupiahToNumber('{{ $rupiah }}'):</strong> {{ $rupiahToNumber }}</li>
        <li><strong>generateRandomString(12):</strong> {{ $randomString }}</li>
        <li><strong>get_token(16):</strong> {{ $token }}</li>
        <li><strong>send_msg_telegram('Tes dari web via controller'):</strong> 
            @if($telegramStatus)
                <span style="color:green;">Berhasil dikirim</span>
            @else
                <span style="color:red;">Gagal dikirim</span>
            @endif
        </li>
    </ul>
</div>
