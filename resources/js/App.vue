<template>
    <div id="app">
        <Toast />
        <ConfirmDialog />
        <router-view />
    </div>
</template>

<script setup>
// El router-view renderizará las vistas según la ruta
</script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--p-font-family);
    background-color: var(--p-surface-50);
}

#app {
    width: 100%;
    min-height: 100vh;
}
</style>