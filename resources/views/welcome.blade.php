<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    {{-- Import Bootsrtap --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Style CSS --}}
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="row justify-content-center my-5">
        <div class="col-12 col-md-6">

            <form action="{{ route('prova') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="data" class="form-label">Inserisci un valore:</label>
                    <input type="text" class="form-control" id="data" name="data">
                </div>

                <button type="submit" class="btn btn-primary">Invia</button>
            </form>
        </div>
    </div>


</body>

</html>
