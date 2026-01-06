@extends('layout')

@section('content')
<div style="font-family: sans-serif; padding: 20px; color: #333;">

    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 24px; font-weight: bold;">Peminjaman Alat Lab</h1>
        <p style="color: #666;">Pilih alat yang ingin kamu gunakan di bawah ini.</p>
    </div>

    <hr style="margin-bottom: 30px; border: 0; border-top: 1px solid #eee;">

    <h2 style="margin-bottom: 15px; font-size: 18px;">Daftar Alat</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="margin-bottom: 50px;">
        @foreach($items as $item)
        <div style="border: 1px solid #ddd; border-radius: 8px; padding: 15px; background: white;">
            <small style="background: #efefef; padding: 2px 8px; border-radius: 4px; color: #555;">
                {{ $item->category->name ?? 'Umum' }}
            </small>

            <h3 style="margin: 10px 0; font-size: 18px;">{{ $item->name }}</h3>
            <p style="font-size: 14px; color: #777;">Stok tersedia: <strong>{{ $item->stock }}</strong></p>
            
            <div style="margin-top: 15px;">
                @if($item->stock > 0)
                    <form action="{{ route('borrow', $item) }}" method="POST">
                        @csrf
                        <button style="width: 100%; background: #4f46e5; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer;">
                            Pinjam Sekarang
                        </button>
                    </form>
                @else
                    <button disabled style="width: 100%; background: #ccc; color: white; border: none; padding: 10px; border-radius: 5px; cursor: not-allowed;">
                        Stok Habis
                    </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <h2 style="margin-bottom: 15px; font-size: 18px;">Pinjaman Saya</h2>
    <div style="overflow-x: auto; border: 1px solid #ddd; border-radius: 8px;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead style="background: #f9f9f9; border-bottom: 1px solid #ddd;">
                <tr>
                    <th style="padding: 12px; text-align: left;">Nama Alat</th>
                    <th style="padding: 12px; text-align: left;">Status</th>
                    <th style="padding: 12px; text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myLoans as $loan)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;">{{ $loan->item->name }}</td>
                    <td style="padding: 12px;">
                        @if($loan->status == 'borrowed')
                            <span style="color: #b45309;">Dipinjam</span>
                        @else
                            <span style="color: #059669;">Selesai</span>
                        @endif
                    </td>
                    <td style="padding: 12px; text-align: right;">
                        @if($loan->status == 'borrowed')
                            <form action="{{ route('return', $loan) }}" method="POST">
                                @csrf @method('PATCH')
                                <button style="color: #4f46e5; background: none; border: none; cursor: pointer; text-decoration: underline;">Kembalikan</button>
                            </form>
                        @else
                            <span style="color: #aaa;">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="padding: 20px; text-align: center; color: #999;">Belum ada data pinjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection