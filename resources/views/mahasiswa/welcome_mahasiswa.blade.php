<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl overflow-hidden">

        <div class="h-2 bg-indigo-600"></div>

        <div class="p-8">
            {{-- Judul dengan data mahasiswa single object --}}
            @if($mahasiswa)
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                Selamat Datang, <span id="userName" class="text-indigo-600">{{ $mahasiswa->nama }}</span>!
            </h1>
            @else
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                Selamat Datang!
            </h1>
            @endif

            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm text-center">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM TAMBAH MAHASISWA --}}
            <div class="bg-indigo-50 p-5 rounded-xl mb-8">
                <h3 class="text-sm font-bold text-indigo-600 mb-3">Tambah Mahasiswa</h3>

                <form action="{{ route('mahasiswa.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    @csrf
                    <input type="text" name="nim" placeholder="NIM" required
                        class="px-4 py-2 rounded-lg border border-slate-200 text-sm">

                    <input type="text" name="nama" placeholder="Nama" required
                        class="px-4 py-2 rounded-lg border border-slate-200 text-sm">

                    <input type="text" name="kelas" placeholder="Kelas" required
                        class="px-4 py-2 rounded-lg border border-slate-200 text-sm">

                    <button type="submit"
                        class="bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700 transition">
                        + Simpan
                    </button>
                </form>
            </div>

            {{-- SECTION MATA KULIAH --}}
            <div class="mb-8">
                <h3 class="text-sm font-bold text-slate-500 mb-3">Mata Kuliah</h3>
                <div class="grid gap-2">
                    @foreach($mataKuliah as $mk)
                        <div class="flex items-center justify-between p-3 bg-white border border-slate-100 rounded-xl hover:border-indigo-200 transition-all duration-200 shadow-sm group">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-indigo-400 rounded-full mr-3 group-hover:scale-125 transition-transform"></div>
                                <span class="text-slate-700 font-medium">{{ $mk }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- SECTION DATA MAHASISWA --}}
            <div>
                <h3 class="text-sm font-bold text-slate-500 mb-3">Data Mahasiswa</h3>

                <div class="space-y-3">
                    @forelse($semuaMahasiswa as $mhs)
                        <div class="flex justify-between items-center p-4 bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <div>
                                <p class="font-bold text-slate-800">{{ $mhs->nama }}</p>
                                <p class="text-xs text-slate-500">NIM: {{ $mhs->nim }}</p>
                                <p class="text-xs text-slate-500">Kelas: {{ $mhs->kelas }}</p>
                                {{-- Jika ada field matakuliah di database --}}
                                @if($mhs->matakuliah)
                                <p class="text-xs text-indigo-600 font-medium">
                                    Matakuliah: {{ $mhs->matakuliah }}
                                </p>
                                @endif
                            </div>

                            <div class="flex gap-2">
                                {{-- EDIT BUTTON --}}
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" 
                                   class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-lg text-xs hover:bg-indigo-200 transition-colors">
                                    Edit
                                </a>

                                {{-- DELETE BUTTON --}}
                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-100 text-red-600 rounded-lg text-xs hover:bg-red-200 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-slate-400 italic py-4">
                            Belum ada data mahasiswa.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Konfirmasi sebelum menghapus
    function confirmDelete() {
        return confirm('Yakin ingin menghapus data mahasiswa?');
    }
</script>

</body>
</html>