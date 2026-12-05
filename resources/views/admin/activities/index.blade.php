@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Aktivitas</h3>
            <p class="text-muted mb-0">
                Pantau aktivitas yang dilakukan pengguna dalam sistem.
            </p>
        </div>

        @if($activities->total() > 0)
        <form action="{{ route('admin.activities.destroyAll') }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus SELURUH riwayat aktivitas? Tindakan ini tidak dapat dibatalkan!')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>
                Hapus Semua Riwayat
            </button>
        </form>
        @endif
    </div>

    <div class="surface-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Aktivitas</h5>
            <span class="badge bg-primary">
                {{ $activities->total() }} Aktivitas
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Jenis Aktivitas</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td>
                            {{ $activities->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $activity->user?->name ?? 'Pengguna Dihapus' }}
                        </td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $activity->activity_type }}
                            </span>
                        </td>

                        <td>
                            {{ $activity->description ?? '-' }}
                        </td>

                        <td>
                            {{ $activity->ip_address ?? '-' }}
                        </td>

                        <td>
                            {{ $activity->created_at?->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <form action="{{ route('admin.activities.destroy', $activity) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus riwayat aktivitas ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus aktivitas">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-clock-history fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                Belum ada riwayat aktivitas.
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $activities->links() }}
        </div>

    </div>
</div>
@endsection