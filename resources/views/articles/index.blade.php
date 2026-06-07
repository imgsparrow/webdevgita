<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Artikel Projek Saya</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .artikel-item { border-bottom: 1px solid #ddd; padding: 15px 0; margin-bottom: 15px; }
        .kategori-badge { background: #e0e0e0; padding: 2px 6px; font-size: 12px; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>Daftar Artikel Projek Saya</h2>

    <form action="/articles" method="GET" style="margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Cari judul atau isi..." value="{{ request('search') }}" style="padding: 6px; width: 250px;">

    <select name="category" style="padding: 6px;">
        <option value="">-- Semua Kategori --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <select name="sort" style="padding: 6px;">
        <option value="">-- Urutkan Judul --</option>
        <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>Nama A-Z</option>
        <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>Nama Z-A</option>
    </select>

    <button type="submit" style="padding: 6px 12px;">Terapkan</button>
    <a href="/articles" style="padding: 6px; text-decoration: none; color: red;">Reset</a>
</form>

    <hr>

    @if($articles->count() > 0)
        @foreach($articles as $article)
            <div class="artikel-item">
                <h3>
                    <a href="/articles/{{ $article->slug }}">{{ $article->title }}</a>
                </h3>
                <p><span class="kategori-badge">Kategori: {{ $article->category->name }}</span></p>
                <p>{{ Str::limit($article->content, 180) }}</p>
            </div>
        @endforeach
    @else
        <p style="color: red; font-style: italic;">Artikel tidak ditemukan atau database kosong. Coba kata kunci lainnya.</p>
    @endif

</body>
</html>
