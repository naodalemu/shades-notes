<x-layout>
    <div class="bg-[#0b0c15] text-slate-300 font-sans antialiased selection:bg-indigo-500/30 selection:text-indigo-200">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 w-full z-50 bg-[#0b0c15]/80 backdrop-blur-md border-b border-white/5">
            <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
                <a href="/" class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    Shades
                </a>
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-400">
                    <a href="#features" class="hover:text-white transition">Features</a>
                    <a href="#community" class="hover:text-white transition">Community</a>
                    <a href="{{ route('pricing') }}" class="hover:text-white transition">Pricing</a>
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-white hover:text-indigo-400 transition">Go to App</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-400 hover:text-white transition">Log in</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-500 transition shadow-lg shadow-indigo-500/20">Get Shades</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <!-- Abstract Background -->
            <div class="absolute inset-0 z-0">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] opacity-50"></div>
                <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-violet-600/5 rounded-full blur-[100px] opacity-30"></div>
                <!-- Grid Pattern -->
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'30\' height=\'30\' viewBox=\'0 0 30 30\' fill=\'none\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z\' fill=\'rgba(255,255,255,0.05)\'/%3E%3C/svg%3E')] opacity-20"></div>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto px-6 text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white tracking-tight mb-8 leading-tight">
                    Sharpen your <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-violet-400 to-indigo-400 animate-gradient-x">thinking.</span>
                </h1>
                <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Shades is the private and flexible writing app that adapts to the way you think.
                    Connect your ideas, build your knowledge base, and own your data.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/20">
                        Get Shades for Free
                    </a>
                    <a href="#features" class="w-full sm:w-auto px-8 py-3.5 rounded-lg bg-white/5 text-white font-medium hover:bg-white/10 transition border border-white/10">
                        Live Demo
                    </a>
                </div>

                <!-- Notebook Visual -->
                <div class="relative mx-auto max-w-4xl aspect-[16/9] rounded-xl border border-white/10 bg-[#0f111a] shadow-2xl overflow-hidden group">
                    <!-- UI Header -->
                    <div class="absolute top-0 left-0 w-full h-10 bg-[#0b0c15] border-b border-white/5 flex items-center px-4 gap-2 z-20">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-slate-700"></div>
                            <div class="w-3 h-3 rounded-full bg-slate-700"></div>
                            <div class="w-3 h-3 rounded-full bg-slate-700"></div>
                        </div>
                        <div class="ml-4 text-xs text-slate-500 font-mono">Shades - Personal Notes</div>
                    </div>
                    
                    <!-- App Interface -->
                    <div class="absolute inset-0 top-10 flex">
                        <!-- Sidebar -->
                        <div class="w-64 border-r border-white/5 bg-[#0b0c15]/50 hidden md:flex flex-col p-4">
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Favorites</div>
                                    <div class="flex items-center gap-2 px-2 py-1.5 rounded bg-indigo-500/10 text-indigo-300 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                        Ideas 2024
                                    </div>
                                    <div class="flex items-center gap-2 px-2 py-1.5 rounded hover:bg-white/5 text-slate-400 text-sm transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                                        Journal
                                    </div>
                                    <div class="flex items-center gap-2 px-2 py-1.5 rounded hover:bg-white/5 text-slate-400 text-sm transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                                        Projects
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Editor Area -->
                        <div class="flex-1 p-8 md:p-12 bg-[#0f111a]">
                            <div class="max-w-2xl mx-auto space-y-6">
                                <div class="h-8 w-3/4 bg-white/10 rounded animate-pulse"></div>
                                <div class="space-y-3">
                                    <div class="h-4 w-full bg-white/5 rounded"></div>
                                    <div class="h-4 w-full bg-white/5 rounded"></div>
                                    <div class="h-4 w-5/6 bg-white/5 rounded"></div>
                                </div>
                                <div class="space-y-3 pt-4">
                                    <div class="h-4 w-full bg-white/5 rounded"></div>
                                    <div class="h-4 w-4/6 bg-white/5 rounded"></div>
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <div class="h-6 w-16 bg-indigo-500/20 rounded-full border border-indigo-500/30"></div>
                                    <div class="h-6 w-20 bg-violet-500/20 rounded-full border border-violet-500/30"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Value Props -->
        <section class="py-24 border-t border-white/5 bg-[#0b0c15]">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid md:grid-cols-3 gap-12">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Effortless Organization.</h3>
                        <p class="text-slate-400 leading-relaxed">
                            Folders, tags, and links. Organize your work however you want. Find anything instantly with our powerful search.
                        </p>
                    </div>
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-lg bg-violet-500/10 flex items-center justify-center text-violet-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Private by default.</h3>
                        <p class="text-slate-400 leading-relaxed">
                            Your notes are stored locally on your device. You own your data, not us. No tracking, no lock-in.
                        </p>
                    </div>
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-lg bg-pink-500/10 flex items-center justify-center text-pink-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div class="flex items-center gap-2">
                             <h3 class="text-xl font-semibold text-white">Extensible.</h3>
                             <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">NEW</span>
                        </div>
                        <p class="text-slate-400 leading-relaxed">
                            Customize your workspace with hundreds of community plugins and themes. Make Shades truly yours.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Showcase: Notebook Interface -->
        <section id="features" class="py-32 border-t border-white/5 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center gap-16">
                <div class="flex-1 space-y-8">
                    <h2 class="text-3xl md:text-4xl font-bold text-white">Focus on what matters.</h2>
                    <p class="text-lg text-slate-400 leading-relaxed">
                        A distraction-free writing environment that gets out of your way. Whether you're writing a novel, code documentation, or daily journal entries, Shades provides the perfect canvas.
                    </p>
                    <ul class="space-y-4 text-slate-300">
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Minimalist editor
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Typewriter mode
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Focus mode
                        </li>
                    </ul>
                </div>
                <div class="flex-1 w-full">
                    <div class="relative rounded-xl border border-white/10 bg-[#0f111a] p-1 shadow-2xl rotate-1 hover:rotate-0 transition duration-500">
                        <div class="aspect-square bg-[#0b0c15] rounded-lg overflow-hidden relative flex flex-col">
                             <!-- Simple Editor Header -->
                             <div class="h-10 border-b border-white/5 flex items-center px-4 justify-between">
                                 <div class="w-20 h-2 bg-white/10 rounded"></div>
                                 <div class="flex gap-2">
                                     <div class="w-2 h-2 rounded-full bg-white/10"></div>
                                     <div class="w-2 h-2 rounded-full bg-white/10"></div>
                                 </div>
                             </div>
                             <!-- Editor Content -->
                             <div class="flex-1 p-8 space-y-4">
                                 <div class="h-6 w-3/4 bg-white/20 rounded"></div>
                                 <div class="h-4 w-full bg-white/5 rounded"></div>
                                 <div class="h-4 w-full bg-white/5 rounded"></div>
                                 <div class="h-4 w-5/6 bg-white/5 rounded"></div>
                                 <div class="h-4 w-full bg-white/5 rounded"></div>
                                 <div class="h-4 w-4/5 bg-white/5 rounded"></div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Showcase: Markdown -->
        <section class="py-32 border-t border-white/5 bg-[#0f111a]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row-reverse items-center gap-16">
                <div class="flex-1 space-y-8">
                    <h2 class="text-3xl md:text-4xl font-bold text-white">Plain text. Future proof.</h2>
                    <p class="text-lg text-slate-400 leading-relaxed">
                        Shades uses standard Markdown files. Your notes are just text files on your hard drive. Readable by any text editor, forever.
                    </p>
                    <div class="flex gap-4">
                        <div class="px-4 py-2 rounded bg-white/5 border border-white/10 text-sm font-mono text-slate-300">.md</div>
                        <div class="px-4 py-2 rounded bg-white/5 border border-white/10 text-sm font-mono text-slate-300">.txt</div>
                        <div class="px-4 py-2 rounded bg-white/5 border border-white/10 text-sm font-mono text-slate-300">.pdf</div>
                    </div>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-xl border border-white/10 bg-[#0b0c15] p-6 shadow-2xl font-mono text-sm leading-relaxed text-slate-300 -rotate-1 hover:rotate-0 transition duration-500">
                        <p><span class="text-indigo-400"># Project Phoenix</span></p>
                        <p class="mt-4">The goal of this project is to <span class="bg-indigo-500/20 text-indigo-200 px-1 rounded">**revolutionize**</span> the way we handle data.</p>
                        <p class="mt-4"><span class="text-slate-500">## Key Objectives</span></p>
                        <ul class="mt-2 space-y-1 pl-4 border-l border-slate-700">
                            <li><span class="text-indigo-400">- [x]</span> Design new schema</li>
                            <li><span class="text-indigo-400">- [ ]</span> Migrate legacy data</li>
                            <li><span class="text-indigo-400">- [ ]</span> API Integration [[API Docs]]</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Community / Plugins -->
        <section id="community" class="py-32 border-t border-white/5">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Built by the community.</h2>
                <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-16">
                    Extend Shades with plugins and themes created by our passionate community.
                </p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto">
                    <!-- Mock Plugins -->
                    <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-indigo-500/50 transition text-left group cursor-pointer">
                        <div class="w-8 h-8 rounded bg-indigo-500/20 text-indigo-400 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
                        </div>
                        <h4 class="text-white font-medium text-sm">Kanban Board</h4>
                        <p class="text-xs text-slate-500 mt-1">Manage projects visually</p>
                    </div>
                    <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-indigo-500/50 transition text-left group cursor-pointer">
                        <div class="w-8 h-8 rounded bg-green-500/20 text-green-400 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <div class="flex justify-between items-start">
                             <h4 class="text-white font-medium text-sm">Data View</h4>
                             <span class="text-[10px] text-indigo-400 bg-indigo-500/10 px-1.5 rounded">HOT</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Query your notes</p>
                    </div>
                    <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-indigo-500/50 transition text-left group cursor-pointer">
                        <div class="w-8 h-8 rounded bg-orange-500/20 text-orange-400 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h4 class="text-white font-medium text-sm">Calendar</h4>
                        <p class="text-xs text-slate-500 mt-1">Daily notes view</p>
                    </div>
                    <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-indigo-500/50 transition text-left group cursor-pointer">
                        <div class="w-8 h-8 rounded bg-pink-500/20 text-pink-400 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                        </div>
                        <h4 class="text-white font-medium text-sm">Excalidraw</h4>
                        <p class="text-xs text-slate-500 mt-1">Sketching tool</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="py-24 bg-gradient-to-b from-[#0b0c15] to-indigo-950/20 border-t border-white/5">
            <div class="max-w-4xl mx-auto px-6 text-center">
                <h2 class="text-4xl font-bold text-white mb-6">Ready to think clearer?</h2>
                <p class="text-xl text-slate-400 mb-10">Join the thousands of people who use Shades to organize their life and work.</p>
                <a href="{{ route('register') }}" class="inline-block px-10 py-4 rounded-full bg-white text-slate-900 font-bold text-lg hover:bg-slate-200 transition shadow-xl shadow-white/10">
                    Get Started for Free
                </a>
                <p class="mt-6 text-sm text-slate-500">Free for personal use. No credit card required.</p>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-[#05060a] border-t border-white/5 py-16 text-sm">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-6 h-6 rounded bg-indigo-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="text-white font-bold">Shades</span>
                    </div>
                    <p class="text-slate-500">The second brain for you, forever.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-slate-500">
                        <li><a href="#" class="hover:text-indigo-400 transition">Desktop</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Mobile</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Pricing</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Sync</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2 text-slate-500">
                        <li><a href="#" class="hover:text-indigo-400 transition">Community</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Blog</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Manifesto</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-slate-500">
                        <li><a href="#" class="hover:text-indigo-400 transition">About</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Careers</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Terms</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Privacy</a></li>
                    </ul>
                </div>
            </div>
        </footer>
    </div>
</x-layout>

