<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 40px; }
        .komentar-box { background: #f9f9f9; padding: 15px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ddd; }
        .btn-ubah { background: #3498db; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .btn-hapus { background: #e74c3c; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        input[type="text"] { padding: 5px; width: 60%; }
    </style>
</head>
<body>

    <a href="/articles" style="text-decoration: none;">⬅️ Kembali ke Daftar Artikel</a>

    <h1>{{ $article->title }}</h1>
    <p><strong>Kategori:</strong> <span style="background: #eed; padding: 2px 6px;">{{ $article->category->name }}</span></p>
    <p style="text-align: justify;">{{ $article->content }}</p>

    <hr>

    <h3>Komentar ({{ $article->comments->count() }})</h3>

    @foreach($article->comments as $comment)
        <div class="komentar-box">
            <p style="margin: 0 0 10px 0;">{{ $comment->body }}</p>

            <small style="color: #7f8c8d; display: block; margin-bottom: 10px;">
                Dibuat: {{ $comment->created_at->format('d M Y, H:i') }} WIB
                @if($comment->created_at != $comment->updated_at)
                    | <span style="color: #27ae60; font-weight: bold;">(Diubah pada: {{ $comment->updated_at->format('d M Y, H:i') }} WIB)</span>
                @endif
            </small>

            <form action="{{ route('comments.update', $comment->id) }}" method="POST" style="display: inline-block; margin-right: 10px;">
                @csrf
                @method('PUT')
                <input type="text" name="body" value="{{ $comment->body }}" required>
                <button type="submit" class="btn-ubah">Ubah</button>
            </form>

            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display: inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus" onclick="return confirm('Apakah kamu yakin ingin menghapus komentar ini?')">Hapus</button>
            </form>
        </div>
    @endforeach

</body>
</html>
