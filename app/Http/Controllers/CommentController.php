<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    // Soal Nomor 4: Fungsi untuk Mengubah Isi Komentar
    public function update(Request $request, $id)
    {
        $request->validate([
            'body' => 'required|string|max:500',
        ]);

        $comment = Comment::findOrFail($id);
        $comment->update([
            'body' => $request->body
        ]);

        // Setelah sukses diubah, halaman kembali ke detail artikel sebelumnya
        return redirect()->back();
    }

    // Soal Nomor 3: Fungsi untuk Menghapus Komentar
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        // Setelah sukses dihapus, refresh halaman
        return redirect()->back();
    }
}
