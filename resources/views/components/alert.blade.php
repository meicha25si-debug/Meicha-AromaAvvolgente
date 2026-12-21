@if (session('success'))
    <div {{ $attributes->merge(['class' => 'alert alert-success']) }} role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div {{ $attributes->merge(['class' => 'alert alert-danger']) }} role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'alert alert-danger']) }} role="alert">
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif