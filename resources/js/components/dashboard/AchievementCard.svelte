<script lang="ts">
    let { title = '', year = '', description = '' } = $props();
</script>

<div
    class="bg-white/5 border border-yellow-500/10 rounded-3xl p-8 hover:border-yellow-500/40 transition-all duration-500"
>
    <p class="text-yellow-500 uppercase text-xs tracking-[0.3em]">
        {year}
    </p>

    <h3 class="text-3xl font-black mt-4">
        {title}
    </h3>

    <p class="text-gray-400 mt-4 leading-relaxed">
        {description}
    </p>
</div>
