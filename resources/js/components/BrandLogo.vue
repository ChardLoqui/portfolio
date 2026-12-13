<script setup>
// Software logos. CapCut mark from theSVG (MIT). Premiere Pro mark from Simple Icons (CC0).
defineProps({ name: String });
</script>

<template>
    <span
        v-if="name === 'capcut'"
        class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-black ring-1 ring-white/15"
        role="img"
        aria-label="CapCut logo"
    >
        <svg class="size-7" viewBox="0 0 24 24" aria-hidden="true">
            <path
                fill="#fff"
                fill-rule="evenodd"
                d="M24.189 6.442V2.671l-4.535 2.383V4.91c.002-1.505-1.078-2.411-2.638-2.411H2.64C.993 2.5 0 3.407 0 4.91v3.81L6.354 12L0 15.316v3.8C0 20.595 1 21.5 2.64 21.5h14.373c1.56 0 2.639-.907 2.639-2.382v-.197l4.536 2.409v-3.828L13.64 12l10.55-5.557zM9.982 13.873l7.797 4.083H2.157zm7.741-7.828l-7.742 4.057l-7.825-4.057z"
            />
        </svg>
    </span>

    <span v-else-if="name === 'premiere'" class="flex size-12 shrink-0" role="img" aria-label="Adobe Premiere Pro logo">
        <!-- The icon path is the square with the letters cut out, so purple shows through the letters. -->
        <svg class="size-12" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="4" y="5" width="16" height="14" fill="#9999ff" />
            <path
                fill="#00005b"
                d="M10.15 8.42a2.93 2.93 0 00-1.18-.2 13.9 13.9 0 00-1.09.02v3.36l.39.02h.53c.39 0 .78-.06 1.15-.18.32-.09.6-.28.82-.53.21-.25.31-.59.31-1.03a1.45 1.45 0 00-.93-1.46zM19.75.3H4.25A4.25 4.25 0 000 4.55v14.9c0 2.35 1.9 4.25 4.25 4.25h15.5c2.35 0 4.25-1.9 4.25-4.25V4.55C24 2.2 22.1.3 19.75.3zm-7.09 11.65c-.4.56-.96.98-1.61 1.22-.68.25-1.43.34-2.250.34l-.5-.01-.43-.01v3.21a.12.12 0 01-.11.14H5.82c-.08 0-.12-.04-.12-.13V6.42c0-.07.03-.11.1-.11l.56-.01.76-.02.87-.02.91-.01c.82 0 1.5.1 2.06.31.5.17.96.45 1.34.82.32.32.57.71.73 1.14.15.42.23.85.23 1.3 0 .86-.2 1.57-.6 2.13zm6.82-3.15v1.95c0 .08-.05.11-.16.11a4.35 4.35 0 00-1.92.37c-.19.09-.37.21-.51.37v5.1c0 .1-.04.14-.13.14h-1.97a.14.14 0 01-.16-.12v-5.58l-.01-.75-.02-.78c0-.23-.02-.45-.04-.68a.1.1 0 01.07-.11h1.78c.1 0 .18.07.2.16a3.03 3.03 0 01.13.92c.3-.35.67-.64 1.08-.86a3.1 3.1 0 011.52-.39c.07-.01.13.04.14.11v.04z"
            />
        </svg>
    </span>
</template>
