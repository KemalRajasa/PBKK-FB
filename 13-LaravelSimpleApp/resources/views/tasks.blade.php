<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Tugas</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 32rem; margin: 2rem auto; padding: 0 1rem; }
        ul { list-style: none; padding: 0; }
        li, .add { display: flex; gap: .5rem; align-items: center; }
        li { padding: .5rem 0; border-bottom: 1px solid #ddd; }
        li span, .add input { flex: 1; overflow-wrap: anywhere; }
        .done { text-decoration: line-through; color: #666; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    <h1>Daftar Tugas</h1>

    <form class="add" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input name="title" value="{{ old('title') }}" aria-label="Judul tugas" placeholder="Tugas baru" maxlength="255" required>
        <button>Tambah</button>
    </form>
    @error('title')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror

    <ul>
        @forelse ($tasks as $task)
            <li>
                <span @class(['done' => $task->is_done])>{{ $task->title }}</span>
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button>{{ $task->is_done ? 'Batal' : 'Selesai' }}</button>
                </form>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf
                    @method('DELETE')
                    <button>Hapus</button>
                </form>
            </li>
        @empty
            <li>Belum ada tugas.</li>
        @endforelse
    </ul>
</body>
</html>
