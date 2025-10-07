<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <h1>Hallo {{ Auth::user()->name }}</h1>
    <h3>Anda Login Sebagai {{ Auth::user()->level }}</h3>
    <a href="/logout">Logout</a>
    @if ($pesan = Session::get('success'))
        <script>
            Swal.fire({
            title: "{{ $pesan }}",
            icon: "success",
            draggable: false
            });
        </script>
    @endif
</body>
</html>