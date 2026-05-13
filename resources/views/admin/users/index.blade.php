@extends('layouts.admin')

@section('content')
<div class="p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">List User</h3>

        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
            Tambah User
        </a>
    </div>

    <!-- SEARCH -->
    <div class="mb-3" style="max-width: 300px;">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    🔍
                </span>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari Nama User"
                       value="{{ request('search') }}">
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="border-bottom">
                <tr class="text-muted">
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>
                            <span class="badge bg-success">Aktif</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="text-success me-2"
                               title="Edit">
                                ✏️
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.users.destroy', $user->id) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link p-0 text-danger" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Tidak ada data user
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
