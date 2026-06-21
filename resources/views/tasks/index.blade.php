@extends('layouts.app')

@section('title', 'Dashboard | AI Project Manager')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ openUpload: false, isProcessing: false }">
    
    <!-- Header Dashboard -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-950 dark:text-white tracking-tight">Project Tasks Board</h1>
            <p class="text-sm text-slate-500 dark:text-zinc-400 mt-1">Kelola dan pantau seluruh pengerjaan task project Anda di sini.</p>
        </div>
        <div>
            <!-- Trigger Modal Button -->
            <button @click="openUpload = true" class="inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 text-white font-medium text-sm px-4 py-2.5 rounded-lg shadow-sm hover:shadow transition-all duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Upload PDF PRD</span>
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-400 flex items-start space-x-3 text-sm shadow-sm" x-data="{ show: true }" x-show="show">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 mt-0.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-grow">
                <span class="font-semibold">Berhasil!</span> {{ session('success') }}
            </div>
            <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-400 flex items-start space-x-3 text-sm shadow-sm" x-data="{ show: true }" x-show="show">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 mt-0.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div class="flex-grow">
                <span class="font-semibold">Terjadi Kesalahan!</span> {{ session('error') }}
            </div>
            <button @click="show = false" class="text-rose-500 hover:text-rose-700 dark:hover:text-rose-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-400 flex items-start space-x-3 text-sm shadow-sm" x-data="{ show: true }" x-show="show">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0 mt-0.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div class="flex-grow">
                <span class="font-semibold">Validasi Gagal:</span>
                <ul class="list-disc list-inside mt-1 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button @click="show = false" class="text-rose-500 hover:text-rose-700 dark:hover:text-rose-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-4 shadow-sm">
            <span class="text-xs text-slate-400 dark:text-zinc-500 uppercase tracking-wider font-semibold">Total Tasks</span>
            <div class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $tasks->count() }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-4 shadow-sm">
            <span class="text-xs text-slate-400 dark:text-zinc-500 uppercase tracking-wider font-semibold">To-Do</span>
            <div class="text-2xl font-bold text-amber-500 mt-1">{{ $todo->count() }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-4 shadow-sm">
            <span class="text-xs text-slate-400 dark:text-zinc-500 uppercase tracking-wider font-semibold">In Progress</span>
            <div class="text-2xl font-bold text-indigo-500 mt-1">{{ $inProgress->count() }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-4 shadow-sm">
            <span class="text-xs text-slate-400 dark:text-zinc-500 uppercase tracking-wider font-semibold">Done</span>
            <div class="text-2xl font-bold text-emerald-500 mt-1">{{ $done->count() }}</div>
        </div>
    </div>

    <!-- Kanban Board Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Column To-Do -->
        <div class="flex flex-col min-h-[500px]">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200 dark:border-zinc-850">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h2 class="font-bold text-slate-900 dark:text-white">To-Do</h2>
                    <span class="bg-amber-100 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 text-xs px-2 py-0.5 rounded-full font-medium">{{ $todo->count() }}</span>
                </div>
            </div>
            
            <div class="space-y-3 flex-grow bg-slate-100/50 dark:bg-zinc-900/20 p-3 rounded-xl border border-dashed border-slate-200 dark:border-zinc-800">
                @if($todo->isEmpty())
                    <div class="py-12 text-center text-xs text-slate-400 dark:text-zinc-650">Tidak ada task di kolom To-Do</div>
                @else
                    @foreach($todo as $task)
                        @include('tasks.partials.task-card', ['task' => $task])
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Column In Progress -->
        <div class="flex flex-col min-h-[500px]">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200 dark:border-zinc-850">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span>
                    <h2 class="font-bold text-slate-900 dark:text-white">In Progress</h2>
                    <span class="bg-brand-100 dark:bg-brand-950/40 text-brand-600 dark:text-brand-400 text-xs px-2 py-0.5 rounded-full font-medium">{{ $inProgress->count() }}</span>
                </div>
            </div>
            
            <div class="space-y-3 flex-grow bg-slate-100/50 dark:bg-zinc-900/20 p-3 rounded-xl border border-dashed border-slate-200 dark:border-zinc-800">
                @if($inProgress->isEmpty())
                    <div class="py-12 text-center text-xs text-slate-400 dark:text-zinc-650">Tidak ada task aktif</div>
                @else
                    @foreach($inProgress as $task)
                        @include('tasks.partials.task-card', ['task' => $task])
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Column Done -->
        <div class="flex flex-col min-h-[500px]">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200 dark:border-zinc-850">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h2 class="font-bold text-slate-900 dark:text-white">Done</h2>
                    <span class="bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 text-xs px-2 py-0.5 rounded-full font-medium">{{ $done->count() }}</span>
                </div>
            </div>
            
            <div class="space-y-3 flex-grow bg-slate-100/50 dark:bg-zinc-900/20 p-3 rounded-xl border border-dashed border-slate-200 dark:border-zinc-800">
                @if($done->isEmpty())
                    <div class="py-12 text-center text-xs text-slate-400 dark:text-zinc-650">Belum ada task yang diselesaikan</div>
                @else
                    @foreach($done as $task)
                        @include('tasks.partials.task-card', ['task' => $task])
                    @endforeach
                @endif
            </div>
        </div>

    </div>

    <!-- Modal Upload PRD Document (Stateless) -->
    <div x-show="openUpload" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/50 dark:bg-zinc-950/80 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 text-left shadow-xl border border-slate-200 dark:border-zinc-800 transition-all sm:my-8 sm:w-full sm:max-w-lg" @click.away="if(!isProcessing) openUpload = false">
                
                <div class="px-6 py-5 border-b border-slate-200 dark:border-zinc-800 flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Upload Project Document (PDF)</h3>
                    <button @click="openUpload = false" :disabled="isProcessing" class="text-slate-400 hover:text-slate-500 dark:hover:text-zinc-300 disabled:opacity-50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" @submit="isProcessing = true">
                    @csrf
                    <div class="p-6">
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">
                            Unggah dokumen PRD (Project Requirement Document) Anda. AI Gemini akan mengekstrak teks, menganalisis kebutuhan teknis, dan membuat daftar pekerjaan (tasks) secara otomatis.
                        </p>

                        <!-- Upload Area / Dropzone -->
                        <div class="border-2 border-dashed border-slate-300 dark:border-zinc-700 rounded-xl p-8 text-center bg-slate-50 dark:bg-zinc-900/50 hover:bg-slate-100/50 dark:hover:bg-zinc-900 transition-all duration-150 relative cursor-pointer group" x-data="{ dragover: false }" @dragover.prevent="dragover = true" @dragleave.prevent="dragover = false" @drop.prevent="dragover = false; $refs.fileInput.files = $event.dataTransfer.files" :class="{ 'border-brand-500 bg-brand-50/20 dark:bg-brand-950/10': dragover }">
                            
                            <input type="file" ref="fileInput" name="document" accept=".pdf" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required @change="if($refs.fileInput.files.length) { $refs.fileName.innerText = $refs.fileInput.files[0].name }">
                            
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-zinc-800 flex items-center justify-center text-slate-500 dark:text-zinc-400 group-hover:scale-105 transition-transform duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                </div>
                                <span class="mt-4 text-sm font-semibold text-slate-700 dark:text-zinc-300">Pilih berkas atau seret ke sini</span>
                                <span class="mt-1.5 text-xs text-slate-400 dark:text-zinc-500">Hanya dokumen PDF (Maks. 10MB)</span>
                                
                                <span ref="fileName" class="mt-4 text-xs font-medium text-brand-600 dark:text-brand-400 bg-brand-50 dark:bg-brand-950/30 px-3 py-1 rounded-full empty:hidden"></span>
                            </div>
                        </div>

                        <!-- Info Stateless -->
                        <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900 rounded-lg flex items-start space-x-2 text-xs text-blue-800 dark:text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 flex-shrink-0 mt-0.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12v-.008z" />
                            </svg>
                            <span>Aplikasi ini berjalan stateless. File Anda diolah langsung di memori server dan akan segera dihapus tanpa disimpan ke dalam disk local secara permanen.</span>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 dark:bg-zinc-900/50 border-t border-slate-200 dark:border-zinc-800 flex items-center justify-end space-x-3">
                        <button type="button" @click="openUpload = false" :disabled="isProcessing" class="px-4 py-2 border border-slate-200 dark:border-zinc-800 rounded-lg text-sm font-medium text-slate-700 dark:text-zinc-300 hover:bg-slate-100 dark:hover:bg-zinc-800 transition-colors disabled:opacity-50">Batal</button>
                        <button type="submit" :disabled="isProcessing" class="px-4 py-2 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 text-white rounded-lg text-sm font-medium shadow-sm hover:shadow transition-all duration-150 disabled:opacity-50 inline-flex items-center space-x-2">
                            <span x-show="!isProcessing">Mulai Analisis AI</span>
                            <span x-show="isProcessing" class="inline-flex items-center space-x-2">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Memproses...</span>
                            </span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Fullscreen Loading Overlay during Processing -->
    <div x-show="isProcessing" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex flex-col items-center justify-center text-white" x-cloak style="display: none;">
        <div class="relative flex items-center justify-center">
            <!-- Spinner -->
            <div class="w-20 h-20 border-4 border-brand-500 border-t-transparent rounded-full animate-spin"></div>
            <!-- Center Icon/Gemini spark representation -->
            <div class="absolute w-8 h-8 rounded bg-gradient-to-tr from-brand-500 to-indigo-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-white animate-pulse">
                    <path fill-rule="evenodd" d="M9 4.5a.75.75 0 01.721.544l.813 2.846a3.75 3.75 0 002.576 2.576l2.846.813a.75.75 0 010 1.442l-2.846.813a3.75 3.75 0 00-2.576 2.576l-.813 2.846a.75.75 0 01-1.442 0l-.813-2.846a3.75 3.75 0 00-2.576-2.576l-2.846-.813a.75.75 0 010-1.442l2.846-.813A3.75 3.75 0 007.466 7.89l.813-2.846A.75.75 0 019 4.5zM18 1.5a.75.75 0 01.728.568l.258.903a1.5 1.5 0 001.033 1.033l.903.258a.75.75 0 010 1.456l-.903.258a1.5 1.5 0 00-1.033 1.033l-.258.903a.75.75 0 01-1.456 0l-.258-.903a1.5 1.5 0 00-1.033-1.033l-.903-.258a.75.75 0 010-1.456l.903-.258a1.5 1.5 0 001.033-1.033l.258-.903A.75.75 0 0118 1.5z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>
        <h3 class="text-xl font-extrabold text-white mt-8 tracking-tight">AI Sedang Menganalisis Dokumen</h3>
        <p class="text-xs text-slate-400 mt-2 max-w-sm text-center leading-relaxed">Gemini AI sedang mengekstrak teks PDF, memetakan kebutuhan, dan menjadikannya daftar task di board secara sinkron...</p>
        <span class="text-xs font-semibold text-brand-400 mt-6 bg-brand-950/40 px-3 py-1.5 rounded-full border border-brand-850">Mungkin memerlukan waktu 5-15 detik</span>
    </div>

</div>
@endsection
