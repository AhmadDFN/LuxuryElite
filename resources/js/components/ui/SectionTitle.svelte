<script lang="ts">

    let {
        subtitle = '',
        title = ''
    } = $props();

</script>

<div class="mb-16">

    <p class="text-cyan-400 uppercase tracking-[0.4em] text-sm">
        {subtitle}
    </p>

    <h2 class="text-5xl font-black mt-4">
        {title}
    </h2>

</div>