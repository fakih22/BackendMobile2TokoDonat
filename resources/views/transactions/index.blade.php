@extends('layouts.admin')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">Daftar Transaksi</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Penerima</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Qty</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->kode_transaksi }}</td>
                    <td>{{ $transaction->nama_penerima }}</td>
                    <td>{{ $transaction->no_hp }}</td>
                    <td>{{ $transaction->alamat }}</td>
                    <td>
                        {{ $transaction->items->sum('qty') }}
                    </td>
                    <td>Rp {{ number_format($transaction->total_harga, 2, ',', '.') }}</td>
                    <td>{{ ucfirst($transaction->status) }}</td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ route('transactions.edit', $transaction->id) }}"
                                class="btn btn-sm btn-primary mr-2">Edit</a>
                            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus transaksi ini?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection