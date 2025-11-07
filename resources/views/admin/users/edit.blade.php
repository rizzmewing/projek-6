@extends('layouts.admin')

@section('admin-content')
<h3>Edit Role: {{ $user->name }}</h3>

<form method="POST" action="{{ route('admin.users.update', $user->id) }}">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-select">
      <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
      <option value="pegawai" {{ $user->role=='pegawai'?'selected':'' }}>Pegawai</option>
      <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
    </select>
  </div>
  <button class="btn btn-primary">Update Role</button>
</form>
@endsection
