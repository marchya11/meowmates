@php
    $dirFont = str_replace('\\', '/', public_path('fonts'));
    $ada = fn ($berkas) => file_exists(public_path('fonts/' . $berkas));

    $punyaJosefin = $ada('JosefinSans-Regular.ttf');
    $punyaRanade = $ada('Ranade-Regular.ttf');
    $tebalJudul = $ada('JosefinSans-Bold.ttf') ? 'bold' : 'normal';
    $tebalIsi = $ada('Ranade-Bold.ttf') ? 'bold' : 'normal';
@endphp

@if ($punyaJosefin)
@font-face {
    font-family: 'PdfJosefin';
    font-style: normal;
    font-weight: normal;
    src: url("{!! $dirFont !!}/JosefinSans-Regular.ttf") format('truetype');
}
@endif
@if ($ada('JosefinSans-Bold.ttf'))
@font-face {
    font-family: 'PdfJosefin';
    font-style: normal;
    font-weight: bold;
    src: url("{!! $dirFont !!}/JosefinSans-Bold.ttf") format('truetype');
}
@endif

@if ($punyaRanade)
@font-face {
    font-family: 'PdfRanade';
    font-style: normal;
    font-weight: normal;
    src: url("{!! $dirFont !!}/Ranade-Regular.ttf") format('truetype');
}
@endif
@if ($ada('Ranade-Bold.ttf'))
@font-face {
    font-family: 'PdfRanade';
    font-style: normal;
    font-weight: bold;
    src: url("{!! $dirFont !!}/Ranade-Bold.ttf") format('truetype');
}
@endif

/* Isi: Ranade */
body, td, th, p, div, span, li, b, strong {
    font-family: @if ($punyaRanade) 'PdfRanade', @endif 'DejaVu Sans', sans-serif;
}
b, strong { font-weight: {{ $tebalIsi }}; }

/* Judul: Josefin Sans */
h1, h2, h3, h4, .judul-bagian {
    font-family: @if ($punyaJosefin) 'PdfJosefin', @endif 'DejaVu Sans', sans-serif;
    font-weight: {{ $tebalJudul }};
}