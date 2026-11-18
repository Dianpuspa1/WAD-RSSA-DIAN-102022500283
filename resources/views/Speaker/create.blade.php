@extends('layouts.app')
@section('title', 'Tambah Speaker')
@section('content')
<div class="container">
  <h1>Tambah Speaker</h1>

  @if($errors->any())
    <div class="alert error"><ul>
      @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul></div>
  @endif

  <form action="{{ route('speaker.store') }}" method="POST">
    @csrf

    <label>Nama Lengkap</label>
    <input type="text" name="nama" required maxlength="100" value="{{ old('nama') }}">

    <label>Profil Keahlian</label>
    <input type="text" name="keahlian" required maxlength="150" value="{{ old('keahlian') }}">

    <label>Riwayat Institusi</label>
    <input type="text" name="institusi" required maxlength="150" value="{{ old('institusi') }}">

    <label>Tautan Portofolio (opsional)</label>
    <input type="url" name="portofolio" placeholder="https://..." value="{{ old('portofolio') }}">

    <div class="aksi-form">
      <a href="{{ route('speaker.index') }}" class="btn">Batal</a>
      <button type="submit">Simpan</button>
    </div>
  </form>
</div>
@endsection