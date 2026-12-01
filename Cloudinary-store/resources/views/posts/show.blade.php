<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen py-6 px-4">

    <!-- Container បង្រួមមកត្រឹម max-w-lg (ទំហំល្មម) -->
    <div class="max-w-lg mx-auto">
        
        <!-- Back Navigation -->
        <div class="mb-3">
            <a href="{{ route('posts.index') }}" 
               class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-indigo-600 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                ត្រឡប់ក្រោយ
            </a>
        </div>

        <!-- Detail Card -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
            
            <!-- Image Compact Size (កម្ពស់ត្រឹម h-48) -->
            @if($post->image_url)
                <div class="w-full h-48 bg-slate-100 overflow-hidden border-b border-slate-100">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <!-- Content Body -->
            <div class="p-5 space-y-4">
                
                <!-- Title & ID -->
                <div>
                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold bg-indigo-50 text-indigo-600 rounded mb-1">
                        #{{ $post->id }}
                    </span>
                    <h1 class="text-lg font-bold text-slate-800 leading-snug">
                        {{ $post->title }}
                    </h1>
                </div>

                <!-- Command Code -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                        Command
                    </label>
                    <div class="flex items-center justify-between bg-slate-900 text-slate-100 px-3 py-2 rounded-lg font-mono text-xs">
                        <code>{{ $post->command }}</code>
                        <button onclick="navigator.clipboard.writeText('{{ $post->command }}'); alert('Copied!');" 
                                class="text-[10px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded transition-colors">
                            Copy
                        </button>
                    </div>
                </div>

                <!-- Public ID & Created Date -->
                <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <div>
                        <span class="block text-[10px] text-slate-400 font-medium">Public ID</span>
                        <span class="font-mono font-semibold text-slate-700 truncate block">
                            {{ $post->image_public_id ?? 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 font-medium">កាលបរិច្ឆេទ</span>
                        <span class="font-medium text-slate-700 block">
                            {{ $post->created_at ? $post->created_at->format('d/m/Y') : 'N/A' }}
                        </span>
                    </div>
                </div>

            </div>

            <!-- Compact Footer Buttons -->
            <div class="bg-slate-50 px-5 py-3 border-t border-slate-100 flex items-center justify-end gap-2 text-xs">
                <a href="{{ route('posts.edit', $post->id) }}" 
                   class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-md shadow-2xs transition-colors">
                    កែប្រែ
                </a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបមែនទេ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-medium rounded-md shadow-2xs transition-colors">
                        លុប
                    </button>
                </form>
            </div>

        </div>
    </div>

</body>
</html>