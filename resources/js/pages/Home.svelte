<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import MainLayout from '@/components/layout/MainLayout.svelte';
    import PlayerCard from '@/components/roster/PlayerCard.svelte';
    import AppHead from '@/components/AppHead.svelte';
</script>

<AppHead title="Luxury Elite - Official Website">
    <link rel="preconnect" href="https://rsms.me/" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
</AppHead>

<MainLayout>
    <!-- HERO -->
    <section class="min-h-screen flex items-center justify-center text-center">
        <div>
            <h1 class="text-7xl font-black text-cyan-400">LUXURY ELITE</h1>

            <p class="text-yellow-500 mt-4 text-2xl">
                Tactical Delta Force Team
            </p>
        </div>
    </section>

    <!-- ROSTER -->
    <section class="max-w-7xl mx-auto px-6 py-32">
        <div class="mb-16">
            <p class="text-cyan-400 uppercase tracking-[0.4em] text-sm">
                Elite Members
            </p>

            <h2 class="text-5xl font-black mt-4">LX Roster</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <PlayerCard
                nickname="iRzell`LX"
                role="Assault,Enginer"
                image="/images/irzell.png"
                status="Active"
            />

            <PlayerCard
                nickname="SHADOW"
                role="Recon"
                image="/images/irzell.png"
                status="Active"
            />

            <PlayerCard
                nickname="REAPER"
                role="Medic"
                image="/images/irzell.png"
                status="Trial"
            />
        </div>
    </section>
</MainLayout>
