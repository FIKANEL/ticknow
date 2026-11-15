@extends('layouts.admin')
@section('title', 'Daftar Film')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="fas fa-film me-2"></i>Daftar Film</h1>
    <a href="{{ route('admin.movies.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="fas fa-plus me-2"></i>Tambah Film
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc">
                    <tr>
                        <th class="px-3">#</th>
                        <th>Poster</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movies as $movie)
                    <tr>
                        <td class="px-3">{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" 
                                 style="width:45px;height:60px;object-fit:cover;border-radius:6px;">
                        </td>
                        <td class="fw-semibold">{{ $movie->title }}</td>
                        <td class="small">{{ $movie->genre }}</td>
                        <td class="small">{{ $movie->duration }} min</td>
                        <td>
                            <span class="badge" style="background:{{ $movie->rating_color }}">{{ $movie->rating }}</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $movie->status == 'now_showing' ? 'bg-success' : ($movie->status == 'coming_soon' ? 'bg-info' : 'bg-secondary') }}">
                                {{ str_replace('_', ' ', ucfirst($movie->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.movies.edit', $movie->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.movies.delete', $movie->id) }}" method="POST" class="d-inline" 
                                  onsubmit="event.preventDefault(); confirmAction(event, 'Hapus Film?', 'Film {{ $movie->title }} akan dihapus permanen.', this)">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $movies->links() }}</div>
@endsection

@section('scripts')
<script>
function confirmAction(event, title, text, formEl) {
    event.preventDefault();
    Swal.fire({
        title: title, text: text, icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
    }).then(r => { if (r.isConfirmed) formEl.submit(); });
}
</script>
@endsection
