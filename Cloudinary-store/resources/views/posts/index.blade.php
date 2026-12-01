<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post List</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen py-10 px-4 sm:px-6 lg:px-8">

    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">បញ្ជីអត្ថបទ (Posts Management)</h1>
                <p class="text-sm text-slate-500 mt-1">គ្រប់គ្រង និងទស្សនាពាក្យបញ្ជា Laravels ទាំងអស់</p>
            </div>
            <div>
                <a href="{{ route('posts.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    បន្ថែម Post ថ្មី
                </a>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-4 text-center w-16">ID</th>
                            <th class="py-3.5 px-4 w-32">រូបភាព</th>
                            <th class="py-3.5 px-4">ចំណងជើង (Title)</th>
                            <th class="py-3.5 px-4">ពាក្យបញ្ជា (Command)</th>
                            <th class="py-3.5 px-4">Cloudinary Public ID</th>
                            <th class="py-3.5 px-4 text-center w-40">សកម្មភាព (Action)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($posts as $post)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- ID -->
                                <td class="py-3 px-4 text-center font-medium text-slate-500">
                                    #{{ $post->id ?? $post['id'] }}
                                </td>

                                <!-- Image Thumbnail -->
                                <td class="py-3 px-4">
                                    @php 
                                        $imageUrl = $post->image_url ?? $post['image_url'] ?? null; 
                                    @endphp
                                    @if($imageUrl)
                                        <div class="h-12 w-20 rounded-lg overflow-hidden border border-slate-200 bg-slate-100 shadow-xs">
                                            <img src="{{ $imageUrl }}" 
                                                 alt="{{ $post->title ?? $post['title'] }}" 
                                                 class="h-full w-full object-cover">
                                        </div>
                                    @else
                                        <div class="h-12 w-20 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-xs text-slate-400">
                                            គ្មានរូបភាព
                                        </div>
                                    @endif
                                </td>

                                <!-- Title -->
                                <td class="py-3 px-4 font-semibold text-slate-800 max-w-xs truncate">
                                    {{ $post->title ?? $post['title'] }}
                                </td>

                                <!-- Command (Styled as Code Badge) -->
                                <td class="py-3 px-4">
                                    <code class="px-2.5 py-1 text-xs font-mono bg-slate-100 text-indigo-600 rounded-md border border-slate-200 font-semibold inline-block">
                                        {{ $post->command ?? $post['command'] }}
                                    </code>
                                </td>

                                <!-- Public ID -->
                                <td class="py-3 px-4 text-slate-500 font-mono text-xs">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $post->image_public_id ?? $post['image_public_id'] ?? 'N/A' }}
                                    </span>
                                </td>

                                <!-- Action Buttons (View, Edit, Delete) -->
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <!-- View Button -->
                                        <a href="{{ route('posts.show', $post->id ?? $post['id']) }}" 
                                           class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" 
                                           title="មើលលម្អិត">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <!-- Edit Button -->
                                        <a href="{{ route('posts.edit', $post->id ?? $post['id']) }}" 
                                           class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                           title="កែប្រែ">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('posts.destroy', $post->id ?? $post['id']) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប Post នេះមែនទេ?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" 
                                                    title="លុប">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <!-- Empty State when no data -->
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                        <p class="text-slate-500 font-medium text-base">មិនទាន់មានទិន្នន័យនៅឡើយទេ (No Posts Found)</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Section -->
            @if(method_exists($posts, 'links') && $posts->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>

</body>
</html>