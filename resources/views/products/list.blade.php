<x-layout>
    <h1>Daftar Produk</h1>
    <br>

    <a href="{{ route('products.create') }}" class="btn btn-primary">Add new product</a>
    <br><br>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Deskripsi</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product['id'] }}</td>
                <td>{{ $product['name'] }}</td>
                <td>{{ $product['description'] }}</td>
                <td>{{ $product['price'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
