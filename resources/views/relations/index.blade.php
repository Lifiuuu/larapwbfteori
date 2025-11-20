<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Relations</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h2 { color: #333; }
        .section { margin-bottom: 40px; }
        .item { margin-bottom: 10px; padding: 10px; border: 1px solid #ddd; }
        .sub-item { margin-left: 20px; padding: 5px; background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h1>Database Relations Check</h1>

    <div class="section">
        <h2>One to One: User -> Pemilik</h2>
        @foreach($users as $user)
            <div class="item">
                <strong>User:</strong> {{ $user->nama }} ({{ $user->email }})
                @if($user->pemilik)
                    <div class="sub-item">
                        <strong>Pemilik:</strong> WA: {{ $user->pemilik->no_wa }}, Alamat: {{ $user->pemilik->alamat }}
                    </div>
                @else
                    <div class="sub-item">No Pemilik associated</div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="section">
        <h2>One to Many: Pemilik -> Pets</h2>
        @foreach($pemiliks as $pemilik)
            <div class="item">
                <strong>Pemilik:</strong> WA: {{ $pemilik->no_wa }}, Alamat: {{ $pemilik->alamat }}
                @if($pemilik->pets->count() > 0)
                    @foreach($pemilik->pets as $pet)
                        <div class="sub-item">
                            <strong>Pet:</strong> {{ $pet->nama }}, Lahir: {{ $pet->tanggal_lahir }}, Jenis Kelamin: {{ $pet->jenis_kelamin }}
                        </div>
                    @endforeach
                @else
                    <div class="sub-item">No Pets associated</div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="section">
        <h2>Many to Many: Role -> Users</h2>
        @foreach($roles as $role)
            <div class="item">
                <strong>Role:</strong> {{ $role->nama_role }}
                @if($role->users->count() > 0)
                    @foreach($role->users as $user)
                        <div class="sub-item">
                            <strong>User:</strong> {{ $user->nama }} ({{ $user->email }})
                        </div>
                    @endforeach
                @else
                    <div class="sub-item">No Users associated</div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
