<script lang="ts">
    import Navbar from '@/components/layout/Navbar.svelte';
</script>

<div class="min-h-screen bg-[#020612] text-white font-sans overflow-x-hidden">
    <Navbar />

    <main class="pt-24">
        <slot />
    </main>
</div>
