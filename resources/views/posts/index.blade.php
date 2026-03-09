<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabanillas Post-Assignment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Professional Dot Grid that works on darker backgrounds */
        .bg-dots {
            background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="bg-[#0f172a] bg-dots antialiased py-12 px-4 min-h-screen relative text-slate-200">
    
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] rounded-full bg-blue-600/10 blur-[120px]"></div>
        <div class="absolute bottom-[0%] -right-[10%] w-[40%] h-[40%] rounded-full bg-indigo-600/10 blur-[120px]"></div>
    </div>

    <div class="max-w-5xl mx-auto">
        <header class="mb-12 border-b border-slate-800 pb-8 text-center md:text-left">
            <h1 class="text-5xl font-extrabold text-white tracking-tight mb-3">Latest Updates</h1>
            <p class="text-lg text-slate-400 max-w-2xl">Dive into our most recent stories, insights, and news from across the globe.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($posts as $post)
                <article class="group bg-slate-800/50 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-700 overflow-hidden hover:border-blue-500/50 hover:-translate-y-2 transition-all duration-300 flex flex-col">
                    
                    <div class="h-1.5 w-full bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500"></div>

                    <div class="p-8 flex flex-col h-full">
                        <div class="flex items-center mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black tracking-widest uppercase bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                {{ $post->category->name }}
                            </span>
                        </div>

                        <div class="flex-grow">
                            <h2 class="text-2xl font-bold text-white leading-tight group-hover:text-blue-400 transition-colors duration-200">
                                {{ $post->title }}
                            </h2>
                            
                            <p class="text-slate-400 mt-4 leading-relaxed line-clamp-3">
                                {{ $post->body }}
                            </p>
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-700/50 flex items-center justify-between">
                            <div class="flex items-center space-x-2 text-slate-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-xs font-medium">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <a href="#" class="text-blue-400 text-sm font-semibold flex items-center group/link hover:text-white transition-colors">
                                Read more 
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transform group-hover/link:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</body>
</html>