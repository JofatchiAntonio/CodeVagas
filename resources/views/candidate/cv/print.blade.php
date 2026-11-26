<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV — {{ $cv['name'] }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 14mm; }
        body { background: #fff; }
        .cv-doc { box-shadow: none; }
    </style>
</head>
<body class="bg-white">
    <div class="no-print mx-auto flex max-w-3xl flex-wrap items-center justify-between gap-3 px-6 py-4">
        <a href="{{ route('candidate.cv.show') }}" class="cv-btn cv-btn-ghost">Voltar ao CV</a>
        <button type="button" onclick="window.print()" class="cv-btn cv-btn-primary">Imprimir / Guardar PDF</button>
    </div>

    <main class="px-3 pb-8 sm:px-6">
        @include('candidate.cv.partials.document')
    </main>
</body>
</html>
