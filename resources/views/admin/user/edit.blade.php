@extends('layouts.admin.app')

@section('title', 'Edit User | Aroma Avvolgente')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <h4 class="mb-4">Edit User</h4>

        <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name"
                       class="form-control"
                       value="{{ old('name', $user->name) }}"
                       maxlength="100" required>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email"
                       class="form-control"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="profile_picture" class="form-label">Foto Profil</label>

                @if ($user->profile_picture)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $user->profile_picture) }}"
                             alt="Foto Profil"
                             width="100"
                             height="100"
                             style="object-fit: cover; border-radius: 50%;">
                    </div>
                @endif

                <input type="file"
                       name="profile_picture"
                       id="profile_picture"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>

                @error('profile_picture')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="Super Admin" {{ old('role', $user->role) == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="mitra" {{ old('role', $user->role) == 'mitra' ? 'selected' : '' }}>Mitra</option>
                </select>
                @error('role')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    Password Baru (opsional)
                </label>
                <input type="password" name="password" id="password"
                       class="form-control" minlength="8">
                <small class="text-muted">
                    Kosongkan jika tidak ingin mengubah password.
                </small>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation"
                       id="password_confirmation" class="form-control"
                       minlength="8">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection