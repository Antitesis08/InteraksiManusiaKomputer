@extends('layouts.layout')

@section('title')
    {{ $activeStep->title }} | SahabatKoding ⚡
@endsection

@section('content')
<div class="h-full flex overflow-hidden bg-slate-950" 
     x-data="{ 
        mobileMenuOpen: false,
        showVideoModal: false,
        activeVideoUrl: '',
        activeVideoTitle: '',
        activeVideoDesc: '',
        activeStepId: {{ $activeStep->id }},
        activeStepCompleteUrl: '{{ route('course.complete', $activeStep->id) }}',
        toast: {
            show: false,
            message: ''
        },
        userXp: {{ $user->xp }},
        completedCount: {{ $completedCount }},
        progressPercent: {{ $progressPercent }},
        completedSteps: @json($completedStepIds),

        completeStep(stepId, completeUrl) {
            fetch(completeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.added_xp > 0) {
                        this.userXp = data.total_xp;
                        this.completedCount = data.completed_count;
                        this.progressPercent = data.progress_percent;
                        if (!this.completedSteps.includes(stepId)) {
                            this.completedSteps.push(stepId);
                        }
                        
                        // Show toast
                        this.toast.message = '+' + data.added_xp + ' XP ⚡ Step Selesai!';
                        this.toast.show = true;
                        setTimeout(() => {
                            this.toast.show = false;
                        }, 4000);
                    }
                    
                    // Close video modal if open
                    this.showVideoModal = false;

                    // Navigate to next step or reload
                    setTimeout(() => {
                        if (data.next_step_url) {
                            window.location.href = data.next_step_url;
                        } else {
                            window.location.reload();
                        }
                    }, 1500);
                }
            });
        },

        playVideo(url, title, desc) {
            this.activeVideoUrl = url;
            this.activeVideoTitle = title;
            this.activeVideoDesc = desc;
            this.showVideoModal = true;
        }
     }">

    <!-- Sidebar for Desktop -->
    <aside class="hidden lg:flex lg:flex-col lg:w-80 lg:flex-shrink-0 bg-slate-900 border-r border-slate-800/80 relative z-30">
        <!-- Brand / Header -->
        <div class="p-6 border-b border-slate-800/60">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-purple-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-purple-900/30">
                    <span class="text-xl font-bold text-white">SK</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-purple-400 bg-clip-text text-transparent">
                        SahabatKoding <span class="text-amber-400">⚡</span>
                    </h1>
                    <p class="text-xs text-purple-400/80 font-medium">Membuat Tampilan Website Sederhana</p>
                </div>
            </div>
        </div>

        <!-- Progress Bar Section -->
        <div class="p-5 border-b border-slate-800/60 bg-slate-900/50">
            <div class="flex justify-between text-xs font-semibold mb-2">
                <span class="text-slate-400">Progress Belajar</span>
                <span class="text-purple-400" x-text="completedCount + ' dari ' + {{ $totalSteps }} + ' step selesai'">
                    {{ $completedCount }} dari {{ $totalSteps }} step selesai
                </span>
            </div>
            <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-indigo-500 h-full rounded-full transition-all duration-500"
                     :style="'width: ' + progressPercent + '%'"></div>
            </div>
            <div class="mt-2 text-[10px] text-slate-500 text-right font-medium" x-text="progressPercent + '% Terkuasai'">
                {{ $progressPercent }}% Terkuasai
            </div>
        </div>

        <!-- Navigation of Materials -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-8">
            @foreach($topics as $topicIndex => $topic)
                <div class="space-y-3">
                    <h2 class="text-xs font-bold tracking-wider text-slate-500 uppercase px-3">
                        MATERI {{ $topic->order }}: {{ $topic->title }}
                    </h2>
                    <div class="space-y-1">
                        @foreach($topic->steps as $step)
                            @php
                                $isCurrent = $step->id === $activeStep->id;
                                $isCompleted = in_array($step->id, $completedStepIds);
                            @endphp
                            <a href="{{ route('course.show', $step->slug) }}" 
                               class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 
                               {{ $isCurrent 
                                  ? 'bg-gradient-to-r from-purple-900/40 to-indigo-900/30 text-purple-200 border-l-4 border-purple-500 shadow-md shadow-purple-950/20' 
                                  : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' }}"
                               :class="activeStepId == {{ $step->id }} ? 'bg-gradient-to-r from-purple-900/40 to-indigo-900/30 text-purple-200 border-l-4 border-purple-500 shadow-md shadow-purple-950/20' : ''">
                                
                                <div class="flex items-center space-x-3 overflow-hidden">
                                    <!-- Status Icon -->
                                    <template x-if="completedSteps.includes({{ $step->id }})">
                                        <span class="flex-shrink-0 w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs border border-emerald-500/30">
                                            <i class="fa-solid fa-check"></i>
                                        </span>
                                    </template>
                                    <template x-if="!completedSteps.includes({{ $step->id }})">
                                        @if($isCurrent)
                                            <span class="flex-shrink-0 w-5 h-5 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center text-xs border border-purple-500/40 animate-pulse">
                                                <i class="fa-solid fa-circle-dot"></i>
                                            </span>
                                        @else
                                            <span class="flex-shrink-0 w-5 h-5 rounded-full bg-slate-800 text-slate-500 flex items-center justify-center text-xs group-hover:text-slate-400">
                                                <i class="fa-solid fa-lock-open text-[10px]"></i>
                                            </span>
                                        @endif
                                    </template>
                                    
                                    <span class="truncate" :class="activeStepId == {{ $step->id }} ? 'font-semibold text-white' : ''">
                                        {{ $step->title }}
                                    </span>
                                </div>

                                <div class="flex items-center space-x-1.5 flex-shrink-0">
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400 group-hover:bg-slate-700/60 transition-colors">
                                        +{{ $step->xp_reward }} XP
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <!-- Sticky XP Counter Bottom -->
        <div class="sticky bottom-0 bg-slate-900 border-t border-slate-800/80 p-5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400 border border-amber-500/30 animate-pulse">
                    <i class="fa-solid fa-bolt text-lg"></i>
                </div>
                <div>
                    <div class="text-xs text-slate-400 font-semibold">XP Dikumpulkan</div>
                    <div class="text-lg font-black text-amber-400" x-text="userXp + ' XP'">{{ $user->xp }} XP</div>
                </div>
            </div>
            
            <form action="{{ route('course.reset') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-xs text-slate-500 hover:text-rose-400 transition-colors py-1.5 px-3 rounded-lg hover:bg-slate-800" title="Reset Progress Belajar">
                    <i class="fa-solid fa-rotate-right mr-1"></i> Reset
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Drawer Sidebar (Alpine.js controlled) -->
    <div x-show="mobileMenuOpen" 
         class="fixed inset-0 z-40 lg:hidden" 
         x-description="Off-canvas menu for mobile, show/hide based on off-canvas menu state." 
         role="dialog" 
         aria-modal="true">
        <!-- Background backdrop overlay -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition-opacity ease-linear duration-300" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" 
             @click="mobileMenuOpen = false"></div>

        <!-- Drawer Content -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-in-out duration-300 transform" 
             x-transition:enter-start="-translate-x-full" 
             x-transition:enter-end="translate-x-0" 
             x-transition:leave="transition ease-in-out duration-300 transform" 
             x-transition:leave-start="translate-x-0" 
             x-transition:leave-end="-translate-x-full" 
             class="relative flex flex-col w-full max-w-xs h-full bg-slate-900 shadow-2xl">
            
            <!-- Close Button -->
            <div class="absolute top-4 right-4 z-50">
                <button type="button" 
                        class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-800 text-slate-300 hover:text-white"
                        @click="mobileMenuOpen = false">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Brand Header -->
            <div class="p-6 border-b border-slate-800/60">
                <h1 class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-purple-400 bg-clip-text text-transparent">
                    SahabatKoding <span class="text-amber-400">⚡</span>
                </h1>
                <p class="text-xs text-purple-400/80 font-medium">Membuat Tampilan Website Sederhana</p>
            </div>

            <!-- Progress Bar Section -->
            <div class="p-5 border-b border-slate-800/60 bg-slate-900/50">
                <div class="flex justify-between text-xs font-semibold mb-2">
                    <span class="text-slate-400">Progress Belajar</span>
                    <span class="text-purple-400" x-text="completedCount + ' dari ' + {{ $totalSteps }} + ' step'">
                        {{ $completedCount }} dari {{ $totalSteps }} step
                    </span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 h-full rounded-full transition-all duration-500"
                         :style="'width: ' + progressPercent + '%'"></div>
                </div>
            </div>

            <!-- Navigation of Materials -->
            <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
                @foreach($topics as $topic)
                    <div class="space-y-2">
                        <h2 class="text-[10px] font-bold tracking-wider text-slate-500 uppercase px-3">
                            MATERI {{ $topic->order }}: {{ $topic->title }}
                        </h2>
                        <div class="space-y-1">
                            @foreach($topic->steps as $step)
                                @php
                                    $isCurrent = $step->id === $activeStep->id;
                                    $isCompleted = in_array($step->id, $completedStepIds);
                                @endphp
                                <a href="{{ route('course.show', $step->slug) }}" 
                                   class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition-all duration-200 
                                   {{ $isCurrent 
                                      ? 'bg-purple-950/40 text-purple-200 border-l-4 border-purple-500' 
                                      : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' }}"
                                   :class="activeStepId == {{ $step->id }} ? 'bg-purple-950/40 text-purple-200 border-l-4 border-purple-500' : ''"
                                   @click="mobileMenuOpen = false">
                                    
                                    <div class="flex items-center space-x-2.5 overflow-hidden">
                                        <template x-if="completedSteps.includes({{ $step->id }})">
                                            <span class="flex-shrink-0 w-4.5 h-4.5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] border border-emerald-500/30">
                                                <i class="fa-solid fa-check"></i>
                                            </span>
                                        </template>
                                        <template x-if="!completedSteps.includes({{ $step->id }})">
                                            @if($isCurrent)
                                                <span class="flex-shrink-0 w-4.5 h-4.5 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center text-[10px] border border-purple-500/40">
                                                    <i class="fa-solid fa-circle-dot"></i>
                                                </span>
                                            @else
                                                <span class="flex-shrink-0 w-4.5 h-4.5 rounded-full bg-slate-800 text-slate-500 flex items-center justify-center text-[10px]">
                                                    <i class="fa-solid fa-lock-open text-[8px]"></i>
                                                </span>
                                            @endif
                                        </template>
                                        
                                        <span class="truncate">{{ $step->title }}</span>
                                    </div>
                                    <span class="text-[8px] px-1 py-0.5 rounded bg-slate-800 text-slate-400">
                                        +{{ $step->xp_reward }} XP
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <!-- Sticky XP Counter Bottom Mobile -->
            <div class="bg-slate-950 border-t border-slate-850 p-5 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400 border border-amber-500/30">
                        <i class="fa-solid fa-bolt text-sm"></i>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 font-semibold">XP Anda</div>
                        <div class="text-sm font-extrabold text-amber-400" x-text="userXp + ' XP'">{{ $user->xp }} XP</div>
                    </div>
                </div>
                
                <form action="{{ route('course.reset') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] text-slate-400 hover:text-rose-450 transition-colors py-1 px-2.5 rounded hover:bg-slate-800">
                        <i class="fa-solid fa-rotate-right mr-1"></i> Reset
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Content Area -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
        
        <!-- Header / Mobile Menu Toggle Bar -->
        <header class="bg-slate-900/50 backdrop-blur-md border-b border-slate-900 px-6 py-4 flex items-center justify-between lg:justify-end relative z-20">
            <!-- Mobile Menu button -->
            <button type="button" 
                    class="lg:hidden p-2 rounded-xl bg-slate-800/80 text-slate-300 hover:text-white border border-slate-700/50 hover:bg-slate-800 transition-all"
                    @click="mobileMenuOpen = true">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>

            <!-- Topic / Step Header Badge info -->
            <div class="flex items-center space-x-4">
                <div class="hidden sm:flex items-center space-x-2 text-xs font-semibold text-slate-400">
                    <span>Materi Aktif</span>
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-600"></i>
                    <span class="text-purple-400">{{ $activeStep->topic->title }}</span>
                </div>

                <div class="h-6 w-px bg-slate-800 hidden sm:block"></div>

                <!-- User profile / XP HUD for mobile view header -->
                <div class="flex items-center space-x-2 bg-slate-900 border border-slate-800/80 px-3 py-1.5 rounded-full lg:hidden">
                    <span class="text-amber-400"><i class="fa-solid fa-bolt"></i></span>
                    <span class="text-xs font-extrabold text-amber-400" x-text="userXp + ' XP'">{{ $user->xp }} XP</span>
                </div>
            </div>
        </header>

        <!-- Main Scrolling Content Panel -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-8 relative z-10">
            
            <!-- Step Title and Badge -->
            <div class="space-y-3">
                <div class="inline-flex items-center space-x-2 bg-purple-500/15 border border-purple-500/30 text-purple-300 text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-code text-[10px] animate-pulse"></i>
                    <span>Step {{ $activeStep->order }} dari {{ $totalSteps }}</span>
                </div>
                
                <h1 class="text-3xl md:text-4xl font-black text-white leading-tight">
                    {{ $activeStep->title }}
                </h1>
                
                <div class="flex items-center space-x-4 text-sm text-slate-400">
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-solid fa-award text-amber-400"></i>
                        <span class="font-semibold text-slate-300">{{ $activeStep->xp_reward }} XP Reward</span>
                    </span>
                    <span class="text-slate-600">•</span>
                    <span class="flex items-center space-x-1.5">
                        <i class="fa-regular fa-clock text-purple-400"></i>
                        <span>Estimasi 5 menit</span>
                    </span>
                </div>
            </div>

            <!-- Content / Instruction Text -->
            <div class="prose prose-invert max-w-none prose-slate">
                <p class="text-slate-300 text-base md:text-lg leading-relaxed bg-slate-900/40 p-5 rounded-2xl border border-slate-900/60 shadow-inner">
                    {{ $activeStep->content }}
                </p>
            </div>

            <!-- Code Block / IDE Preview Container -->
            @if($activeStep->code_example)
                <div class="space-y-3">
                    <div class="flex items-center justify-between px-2">
                        <div class="text-xs font-semibold text-slate-400 flex items-center space-x-2">
                            <i class="fa-regular fa-folder-open text-purple-400"></i>
                            <span>index.html / styles.css</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-slate-500 py-0.5 px-2 rounded uppercase font-bold tracking-wider">
                            Contoh Kode
                        </span>
                    </div>

                    <!-- VSCode Style container -->
                    <div class="bg-[#0f1420] border border-slate-800/80 rounded-2xl overflow-hidden shadow-2xl">
                        <!-- IDE Header Bar -->
                        <div class="bg-[#0b0f19] border-b border-slate-900/80 px-4 py-3 flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full bg-rose-500/70"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500/70"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500/70"></div>
                                <span class="text-xs text-slate-500 font-medium ml-2 code-font">visual-editor.code</span>
                            </div>
                            <!-- Copy button placeholder -->
                            <button class="text-slate-500 hover:text-purple-400 transition-colors text-xs flex items-center space-x-1" 
                                    @click="navigator.clipboard.writeText(`{{ addslashes($activeStep->code_example) }}`); $el.innerHTML='<i class=\'fa-solid fa-check\'></i> Copied!'; setTimeout(() => $el.innerHTML='<i class=\'fa-regular fa-copy\'></i> Copy', 2000)">
                                <i class="fa-regular fa-copy"></i>
                                <span>Copy</span>
                            </button>
                        </div>
                        <!-- IDE Editor Content -->
                        <pre class="p-6 overflow-x-auto text-sm code-font text-purple-300 bg-slate-950/50 leading-relaxed"><code>{{ $activeStep->code_example }}</code></pre>
                    </div>
                </div>
            @endif

            <!-- Video Explanation Section -->
            @if($activeStep->video_url)
                <div class="space-y-4 pt-4">
                    <h3 class="text-lg font-extrabold text-white flex items-center space-x-2.5">
                        <span class="w-1.5 h-6 bg-purple-500 rounded-full"></span>
                        <span>Tonton Penjelasan Video</span>
                    </h3>

                    <!-- Interactive Video Cards Container -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- ======== VIDEO CARD COMPONENT ======== -->
                        <div x-data="{ showPreview: false }"
                             @mouseenter="showPreview = true"
                             @mouseleave="showPreview = false"
                             class="relative w-full overflow-visible">

                            <!-- LAYER 1: Floating Preview Tooltip (hidden by default, absolute above card) -->
                            <div x-show="showPreview"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 bottom-full left-1/2 -translate-x-1/2 mb-4 w-80 p-4 bg-[#111827] border border-purple-500/30 rounded-xl shadow-2xl pointer-events-none">

                                <div class="flex items-center gap-3 mb-2">
                                    <span class="bg-purple-900/50 text-purple-400 text-xs px-2 py-0.5 rounded font-semibold uppercase tracking-wider">Preview</span>
                                    <span class="text-gray-400 text-xs ml-auto">🕒 {{ $activeStep->video_duration }}</span>
                                </div>
                                <h4 class="text-white font-bold text-sm mb-1">{{ $activeStep->video_title }}</h4>
                                <p class="text-gray-400 text-xs mb-3 line-clamp-2">{{ $activeStep->video_description }}</p>
                                <div class="w-full bg-purple-600 text-white text-xs font-semibold py-2 rounded-lg flex items-center justify-center gap-1">
                                    ▶ Tonton Sekarang
                                </div>
                            </div>

                            <!-- LAYER 2: Main Video Card (always visible, not affected by tooltip) -->
                            <div class="w-full bg-[#111827]/50 rounded-2xl border border-gray-800 overflow-hidden cursor-pointer hover:border-purple-500/50 transition-all duration-300 group"
                                 @click="playVideo('{{ $activeStep->video_url }}', '{{ $activeStep->video_title }}', '{{ $activeStep->video_description }}')">

                                <!-- Thumbnail Area -->
                                <div class="relative aspect-video bg-gray-900 flex items-center justify-center overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-tr from-indigo-950/70 to-purple-900/50"></div>

                                    <!-- Centered Translucent Play Button -->
                                    <div class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center border border-white/20 group-hover:bg-purple-600/80 group-hover:scale-110 transition-all duration-300 z-10">
                                        <i class="fa-solid fa-play text-white text-base translate-x-0.5"></i>
                                    </div>

                                    <!-- Duration Badge -->
                                    <span class="absolute bottom-2 right-2 bg-black/80 text-white text-xs px-2 py-0.5 rounded font-mono z-10">
                                        {{ $activeStep->video_duration }}
                                    </span>
                                </div>

                                <!-- Title below thumbnail -->
                                <div class="p-4 bg-[#111827]">
                                    <h3 class="text-white font-semibold text-sm group-hover:text-purple-300 transition-colors leading-snug line-clamp-2">
                                        {{ $activeStep->video_title }}
                                    </h3>
                                </div>
                            </div>

                        </div>
                        <!-- ======== END VIDEO CARD COMPONENT ======== -->

                    </div>
                </div>
            @endif

        </div>

        <!-- Bottom Action / Navigation Bar -->
        <footer class="bg-slate-900/80 backdrop-blur-md border-t border-slate-900 p-6 flex items-center justify-between relative z-20">
            @if($prevStep)
                <a href="{{ route('course.show', $prevStep->slug) }}" 
                   class="flex items-center space-x-2 text-slate-400 hover:text-white text-sm font-semibold transition-colors py-2.5 px-4 rounded-xl hover:bg-slate-800/60 border border-slate-800/40">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Step Sebelumnya</span>
                </a>
            @else
                <div class="w-10"></div>
            @endif

            <!-- Complete/XP Button -->
            <button class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white text-sm font-bold py-2.5 px-6 rounded-xl transition-all duration-300 shadow-lg shadow-purple-900/20 hover:shadow-purple-700/30 flex items-center space-x-2 active:scale-95"
                    :class="completedSteps.includes(activeStepId) ? 'from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-emerald-900/20 hover:shadow-emerald-700/30' : ''"
                    @click="completeStep(activeStepId, activeStepCompleteUrl)">
                <template x-if="completedSteps.includes(activeStepId)">
                    <span class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-base"></i>
                        <span>Selesai Pelajari!</span>
                    </span>
                </template>
                <template x-if="!completedSteps.includes(activeStepId)">
                    <span class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-play"></i>
                        <span>Tandai Selesai (+{{ $activeStep->xp_reward }} XP)</span>
                    </span>
                </template>
            </button>
        </footer>

        <!-- Toast Notifications Overlay Container -->
        <div class="fixed bottom-6 right-6 z-55 pointer-events-none">
            <div x-show="toast.show" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-90"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-90"
                 class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white font-bold px-6 py-3.5 rounded-full shadow-2xl shadow-purple-950 flex items-center space-x-3 border border-purple-400/40 pointer-events-auto">
                <span class="text-amber-400 text-lg animate-bounce"><i class="fa-solid fa-bolt"></i></span>
                <span class="text-sm tracking-wide" x-text="toast.message">+20 XP ⚡ Step Selesai!</span>
            </div>
        </div>

        <!-- Video Player Modal Overlay (HCI Interaction Click State) -->
        <div x-show="showVideoModal" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4" 
             style="display: none;">
             
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-slate-950/90 backdrop-blur-md" 
                 @click="showVideoModal = false"></div>
                 
            <!-- Modal Body -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-4xl shadow-2xl relative overflow-hidden z-10 flex flex-col"
                 x-show="showVideoModal"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                 
                <!-- Modal Header -->
                <div class="px-6 py-4 bg-slate-900/60 border-b border-slate-850 flex items-center justify-between">
                    <div>
                        <h4 class="font-extrabold text-white text-base md:text-lg" x-text="activeVideoTitle">
                            Video Penjelasan
                        </h4>
                        <p class="text-xs text-slate-400" x-text="activeVideoDesc">
                            Penjelasan singkat materi aktif.
                        </p>
                    </div>
                    <button class="w-8 h-8 rounded-full bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center transition-colors"
                            @click="showVideoModal = false">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Video Frame -->
                <div class="relative bg-black aspect-video flex-1 flex items-center justify-center">
                    <video x-ref="videoPlayer" class="w-full h-full object-contain" controls :src="activeVideoUrl">
                        Browser Anda tidak mendukung tag video HTML5.
                    </video>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 bg-slate-900/80 border-t border-slate-850 flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-semibold flex items-center space-x-1.5">
                        <i class="fa-solid fa-award text-amber-400"></i>
                        <span>+{{ $activeStep->xp_reward }} XP Reward</span>
                    </span>

                    <button class="bg-purple-600 hover:bg-purple-500 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-md shadow-purple-950/30 flex items-center space-x-2 active:scale-95"
                            @click="completeStep(activeStepId, activeStepCompleteUrl)">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Tandai Selesai & Lanjutkan</span>
                    </button>
                </div>
            </div>
        </div>

    </main>
</div>
@endsection
