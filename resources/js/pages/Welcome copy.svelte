<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import { fade, fly } from 'svelte/transition';
    import { onMount } from 'svelte';
    import Navbar from '@/components/layout/Navbar.svelte';
    // import { Button } from '@/components/ui/button';

    let { canRegister = true } = $props();
    const auth = $derived(page.props.auth);

    // State untuk memicu animasi saat halaman dimuat
    let visible = $state(false);
    onMount(() => {
        visible = true;
    });
</script>

<AppHead title="Luxury Elite - Official Website">
    <link rel="preconnect" href="https://rsms.me/" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
</AppHead>

<div class="min-h-screen bg-[#020612] text-white font-sans overflow-x-hidden">
    {#if visible}
        <Navbar />
    {/if}

    <section
        class="relative min-h-screen flex items-center pt-20 px-6 md:px-12"
    >
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div
                class="absolute top-0 left-[-5%] w-[55%] h-full bg-gradient-to-br from-blue-950/40 to-transparent transform skew-x-[-12deg] border-r border-blue-500/10"
            ></div>
            <div
                class="absolute top-[-10%] right-[-5%] w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[120px] animate-pulse"
            ></div>
        </div>

        <div
            class="container mx-auto flex flex-col md:flex-row items-center relative z-10 w-full"
        >
            <div
                class="w-full md:w-1/2 flex justify-center items-end relative h-[50vh] md:h-[80vh]"
            >
                {#if visible}
                    <img
                        in:fade={{ duration: 2000, delay: 500 }}
                        src="/images/logo-lx.png"
                        alt="LX Logo Background"
                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] opacity-10 blur-[8px] z-0"
                    />
                    <div
                        in:fly={{ y: 50, duration: 1500, delay: 200 }}
                        class="float-anim z-10"
                    >
                        <img
                            src="/images/irzell.png"
                            alt="LX Main Visual"
                            class="max-h-[400px] md:max-h-[600px] object-contain drop-shadow-[0_0_50px_rgba(6,182,212,0.3)]"
                        />
                    </div>
                {/if}
            </div>

            <div
                class="w-full md:w-1/2 flex flex-col items-start space-y-6 mt-10 md:mt-0"
            >
                {#if visible}
                    <div in:fly={{ x: 30, duration: 1000, delay: 400 }}>
                        <h2
                            class="text-cyan-400 font-mono tracking-[0.5em] text-sm md:text-base mb-2 uppercase"
                        >
                            // Tactical Delta Force
                        </h2>
                        <h1
                            class="text-5xl md:text-8xl font-black leading-none tracking-tighter"
                        >
                            WELCOME TO <br />
                            <span class="gold-shimmer italic">LUXURY ELITE</span
                            >
                        </h1>
                    </div>

                    <p
                        in:fly={{ x: 30, duration: 1000, delay: 600 }}
                        class="text-lg md:text-xl text-gray-400 font-light max-w-xl leading-relaxed border-l-2 border-cyan-500 pl-6"
                    >
                        Uniting <span class="text-white font-medium"
                            >Ultimate Skill</span
                        >, Precision Strategy, and
                        <span class="text-white font-medium">Pure Elegance</span
                        >. Dominate the battlefield with the elite.
                    </p>

                    <div
                        in:fly={{ y: 20, duration: 1000, delay: 800 }}
                        class="flex flex-wrap gap-6 pt-4"
                    >
                        <button
                            class="group relative px-10 py-4 overflow-hidden rounded-sm bg-cyan-600 font-bold uppercase tracking-[0.2em] text-sm text-black transition-all"
                        >
                            <span class="relative z-10">Meet The Team</span>
                            <div
                                class="absolute inset-0 bg-white translate-y-[100%] group-hover:translate-y-0 transition-transform duration-300"
                            ></div>
                        </button>

                        {#if canRegister}
                            <Link
                                href="/register"
                                class="px-10 py-4 border border-yellow-500/50 text-yellow-500 font-bold uppercase tracking-[0.2em] text-sm rounded-sm hover:bg-yellow-500/10 transition-all duration-300 flex items-center gap-2"
                            >
                                Join Squad
                                <span class="text-xs">→</span>
                            </Link>
                        {/if}
                    </div>
                {/if}
            </div>
        </div>
    </section>
</div>

<style>
    /* Efek kilauan emas pada teks */
    .gold-shimmer {
        background: linear-gradient(
            to right,
            #fde047 20%,
            #ca8a04 40%,
            #fde047 60%,
            #ca8a04 80%
        );
        background-size: 200% auto;
        color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        animation: shine 5s linear infinite;
    }

    @keyframes shine {
        to {
            background-position: 200% center;
        }
    }

    /* Efek mengapung halus untuk hero image */
    .float-anim {
        animation: floating 6s ease-in-out infinite;
    }

    @keyframes floating {
        0%,
        100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }
</style>
