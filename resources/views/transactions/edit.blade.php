@extends('layouts.admin')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">Edit Transaksi</h1>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="kode_transaksi">Kode Transaksi</label>
            <input type="text" class="form-control" id="kode_transaksi" name="kode_transaksi"
                value="{{ $transaction->kode_transaksi }}" required>
        </div>

        <div class="form-group">
            <label for="nama_penerima">Nama Penerima</label>
            <input type="text" class="form-control" id="nama_penerima" name="nama_penerima"
                value="{{ $transaction->nama_penerima }}" required>
        </div>

        <div class="form-group">
            <label for="no_hp">No HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ $transaction->no_hp }}" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ $transaction->alamat }}</textarea>
        </div>

        <div class="form-group">
            <label for="qty">Quantity</label>
            <input type="number" class="form-control" id="qty" name="qty" value="{{ $transaction->qty }}" required min="1">
        </div>

        <div class="form-group">
            <label for="total_harga">Total Harga</label>
            <input type="number" class="form-control" id="total_harga" name="total_harga"
                value="{{ $transaction->total_harga }}" required>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status" required>
                <option value="sedang diproses" {{ $transaction->status == 'sedang diproses' ? 'selected' : '' }}>Sedang
                    Diproses</option>
                <option value="dalam pengiriman" {{ $transaction->status == 'dalam pengiriman' ? 'selected' : '' }}>Dalam
                    Pengiriman</option>
                <option value="pesanan diterima" {{ $transaction->status == 'pesanan diterima' ? 'selected' : '' }}>Pesanan
                    Diterima</option>
                <option value="pesanan dibatalkan" {{ $transaction->status == 'pesanan dibatalkan' ? 'selected' : '' }}>Pesanan
                    Dibatalkan</option>
            </select>
        </div>


        <button type="submit" class="btn btn-primary">Update Transaksi</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection