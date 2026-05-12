<script module lang="ts">
    import { dashboard } from '@/routes';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    // Import ikon jika tersedia, atau gunakan SVG manual
    import { Users, Trophy, ShoppingBag, Activity } from 'lucide-svelte';

    // Data Dummy untuk Dashboard
    const stats = [
        {
            label: 'Total Members',
            value: '42',
            icon: Users,
            color: 'text-cyan-400',
        },
        {
            label: 'Active Roster',
            value: '12',
            icon: Activity,
            color: 'text-emerald-400',
        },
        {
            label: 'Tournaments',
            value: '8',
            icon: Trophy,
            color: 'text-yellow-400',
        },
        {
            label: 'Merch Sold',
            value: '124',
            icon: ShoppingBag,
            color: 'text-purple-400',
        },
    ];
</script>

<AppHead title="LX | Dashboard" />

<div class="flex flex-col gap-8 p-8 bg-[#050505] min-h-screen text-white">
    <header
        class="relative overflow-hidden p-10 rounded-3xl bg-[#0a0a0a] border border-cyan-500/20 shadow-[inset_0_0_50px_rgba(6,182,212,0.1)]"
    >
        <div
            class="absolute -top-20 -right-20 w-80 h-80 bg-cyan-500/20 rounded-full blur-[80px]"
        ></div>

        <div class="relative z-10">
            <p
                class="text-cyan-400 uppercase tracking-[0.5em] text-xs font-bold mb-2 animate-pulse"
            >
                System Online
            </p>
            <h1
                class="text-6xl font-black italic tracking-tighter uppercase text-white"
            >
                LX <span
                    class="text-transparent"
                    style="-webkit-text-stroke: 1.5px #22d3ee">DASHBOARD</span
                >
            </h1>
            <p
                class="text-gray-400 mt-4 max-w-md border-l-2 border-cyan-500 pl-4"
            >
                Pusat kendali <span class="text-white font-bold"
                    >Luxury Elite</span
                >.
            </p>
        </div>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {#each stats as stat, i}
            <div
                class="group relative bg-white/5 border border-white/10 p-6 rounded-2xl overflow-hidden hover:border-cyan-400/50 transition-all duration-500 opacity-0 animate-[fadeInUp_0.5s_ease_forwards]"
                style="animation-delay: {i * 100}ms"
            >
                <div class="flex justify-between items-start">
                    <div>
                        <p
                            class="text-gray-500 text-xs font-bold uppercase tracking-widest"
                        >
                            {stat.label}
                        </p>
                        <h3 class="text-4xl font-black mt-1 italic">
                            {stat.value}
                        </h3>
                    </div>
                    <div
                        class="p-3 bg-white/5 rounded-xl group-hover:scale-110 transition-transform"
                    >
                        <svelte:component
                            this={stat.icon}
                            class={stat.color}
                            size={24}
                        />
                    </div>
                </div>
                <div
                    class="absolute bottom-0 left-0 h-1 bg-cyan-500 w-0 group-hover:w-full transition-all duration-700"
                ></div>
            </div>
        {/each}
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div
            class="lg:col-span-2 bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-md"
        >
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-xl font-black uppercase italic tracking-wider">
                    Recent Activity
                </h2>
                <button
                    class="text-xs text-cyan-400 hover:underline uppercase tracking-widest"
                    >View All</button
                >
            </div>

            <div class="space-y-6">
                {#each Array(4) as _, i}
                    <div
                        class="flex items-center gap-4 group p-3 hover:bg-white/5 rounded-xl transition-colors"
                    >
                        <div
                            class="w-2 h-2 rounded-full bg-cyan-500 group-hover:scale-150 transition-transform"
                        ></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium">
                                New member <span class="text-cyan-400 font-bold"
                                    >iRzell`LX</span
                                > joined the Assault division.
                            </p>
                            <p class="text-[10px] text-gray-500 uppercase mt-1">
                                2 Hours Ago
                            </p>
                        </div>
                        <div
                            class="text-[10px] px-2 py-1 border border-white/10 rounded uppercase"
                        >
                            Logs
                        </div>
                    </div>
                {/each}
            </div>
        </div>

        <div
            class="bg-gradient-to-b from-cyan-600/20 to-transparent border border-cyan-500/20 rounded-3xl p-8"
        >
            <h2 class="text-xl font-black uppercase italic tracking-wider mb-8">
                Quick Actions
            </h2>

            <div class="flex flex-col gap-4">
                <button
                    class="w-full py-4 bg-cyan-500 text-black font-black uppercase italic text-sm rounded-xl hover:bg-white hover:scale-[1.02] transition-all active:scale-95"
                >
                    Add New Member
                </button>
                <button
                    class="w-full py-4 bg-white/5 border border-white/10 text-white font-black uppercase italic text-sm rounded-xl hover:bg-white/10 transition-all"
                >
                    Update Roster
                </button>
                <button
                    class="w-full py-4 bg-white/5 border border-white/10 text-white font-black uppercase italic text-sm rounded-xl hover:bg-white/10 transition-all"
                >
                    Launch Merch Store
                </button>
            </div>

            <div
                class="mt-10 p-6 bg-black/40 rounded-2xl border border-white/5"
            >
                <p class="text-[10px] text-gray-500 uppercase font-bold mb-4">
                    Stock Status
                </p>
                <div class="flex justify-between mb-2">
                    <span class="text-xs italic uppercase font-bold"
                        >Luxury Jacket</span
                    >
                    <span class="text-xs text-cyan-400">85% Sold</span>
                </div>
                <div
                    class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden"
                >
                    <div class="h-full bg-cyan-500 w-[85%]"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
