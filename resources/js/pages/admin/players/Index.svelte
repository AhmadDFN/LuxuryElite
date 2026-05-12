<script lang="ts">
    import MainLayout from '@/components/layout/MainLayout.svelte';

    let { players } = $props();
</script>

<MainLayout>
    <section class="max-w-7xl mx-auto px-6 py-32">
        <h1 class="text-5xl font-black text-cyan-400 mb-10">LX Players</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {#each players as player}
                <div
                    class="bg-white/5 border border-cyan-500/10 rounded-3xl p-6"
                >
                    <p class="text-cyan-400 uppercase text-xs">
                        {player.role}
                    </p>

                    <h2 class="text-3xl font-black mt-2">
                        {player.nick}
                    </h2>

                    <div class="mt-4 space-y-2 text-gray-400">
                        <p>Nama: {player.nama}</p>

                        <p>UID: {player.uid}</p>

                        <p>Status: {player.status_player}</p>

                        <p>Team: {player.team_aktif}</p>
                    </div>
                </div>
            {/each}
        </div>
    </section>
</MainLayout>
