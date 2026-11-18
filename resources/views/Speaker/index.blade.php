@extends('layouts.app')
@section('title', 'Data Speaker')
@section('content')
<div class="container lebar">
  <h1>Daftar Speaker</h1>

  @if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
  @endif

  <table>
    <tr>
      <th>No</th><th>Nama</th><th>Keahlian</th><th>Institusi</th><th>Portofolio</th><th>Aksi</th>
    </tr>
    @forelse($speakers as $s)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td><strong>{{ $s->nama }}</strong></td>
      <td>{{ $s->keahlian }}</td>
      <td>{{ $s->institusi }}</td>
      <td>
        @if($s->portofolio)
          <a href="{{ $s->portofolio }}" target="_blank" rel="noopener">Lihat</a>
        @else
          -
        @endif
      </td>
      <td>
        <div class="aksi">
          <a href="{{ route('speaker.edit', $s) }}" class="btn btn-kecil">Edit</a>
          <form action="{{ route('speaker.destroy', $s) }}" method="POST"
                onsubmit="return confirm('Yakin hapus?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-kecil btn-hapus" style="margin-top:0">Hapus</button>
          </form>
        </div>
      </td>
    </tr>
    @empty
    <tr><td colspan="6" style="text-align:center">Belum ada data speaker.</td></tr>
    @endforelse
  </table>

  <div class="aksi-form">
    <a href="{{ route('speaker.create') }}" class="btn">+ Tambah Speaker</a>
    <a href="{{ url('/') }}" class="btn">Kembali ke Halaman Utama</a>
  </div>
</div>
@endsection