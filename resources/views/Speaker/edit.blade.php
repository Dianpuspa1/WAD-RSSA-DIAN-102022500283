@extends('layouts.app')
@section('title', 'Edit Speaker')
@section('content')
<div class="container">
  <h1>Edit Speaker</h1>

  @if($errors->any())
    <div class="alert error"><ul>
      @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul></div>
  @endif

  <form action="{{ route('speaker.update', $speaker) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Lengkap</label>
    <input type="text" name="nama" required maxlength="100"
           value="{{ old('nama', $speaker->nama) }}">

    <label>Profil Keahlian</label>
    <input type="text" name="keahlian" required maxlength="150"
           value="{{ old('keahlian', $speaker->keahlian) }}">

    <label>Riwayat Institusi</label>
    <input type="text" name="institusi" required maxlength="150"
           value="{{ old('institusi', $speaker->institusi) }}">

    <label>Tautan Portofolio (opsional)</label>
    <input type="url" name="portofolio" placeholder="https://..."
           value="{{ old('portofolio', $speaker->portofolio) }}">

    <div class="aksi-form">
      <a href="{{ route('speaker.index') }}" class="btn">Batal</a>
      <button type="submit">Update</button>
    </div>
  </form>
</div>
@endsection