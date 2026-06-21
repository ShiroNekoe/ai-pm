<div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800/80 rounded-xl p-4 shadow-sm hover:shadow-md transition-all duration-200 group relative flex flex-col justify-between">
    
    <div>
        <!-- Card Header (Priority Badge & Actions) -->
        <div class="flex items-center justify-between mb-2">
            <!-- Priority Badge -->
            @if($task->priority === 'High')
                <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-900/50 uppercase tracking-wider">
                    High
                </span>
            @elseif($task->priority === 'Medium')
                <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50 uppercase tracking-wider">
                    Medium
                </span>
            @else
                <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-50 dark:bg-zinc-800/60 text-slate-500 dark:text-zinc-400 border border-slate-200/60 dark:border-zinc-700 uppercase tracking-wider">
                    Low
                </span>
            @endif

            <!-- Action Delete (shows on hover) -->
            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-150 flex items-center space-x-1">
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus task ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1 text-slate-400 hover:text-rose-500 dark:hover:text-rose-450 hover:bg-slate-100 dark:hover:bg-zinc-800 rounded transition-colors" title="Hapus Task">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Task Title -->
        <h3 class="font-semibold text-sm text-slate-900 dark:text-zinc-100 leading-snug group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
            {{ $task->title }}
        </h3>

        <!-- Task Description -->
        @if($task->description)
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1.5 leading-relaxed line-clamp-3">
                {{ $task->description }}
            </p>
        @endif
    </div>

    <!-- Card Footer (Status Selector & Timestamp) -->
    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800/80 flex items-center justify-between">
        <span class="text-[10px] text-slate-400 dark:text-zinc-500 font-medium">
            {{ $task->created_at->diffForHumans() }}
        </span>

        <!-- Status Change Dropdown -->
        <form action="{{ route('tasks.update', $task) }}" method="POST" class="inline">
            @csrf
            @method('PATCH')
            <select name="status" onchange="this.form.submit()" class="text-[11px] bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-300 font-medium rounded-lg border-none py-1 pl-2 pr-6 focus:ring-1 focus:ring-brand-500 cursor-pointer transition-colors hover:bg-slate-200 dark:hover:bg-zinc-700">
                <option value="To-Do" {{ $task->status === 'To-Do' ? 'selected' : '' }}>To-Do</option>
                <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Done" {{ $task->status === 'Done' ? 'selected' : '' }}>Done</option>
            </select>
        </form>
    </div>
</div>
