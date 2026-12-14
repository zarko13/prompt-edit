<template>
    <div>
        <ClientGeneration :generation="generation" />
    </div>
</template>

<script>
import ClientGeneration from "@/components/Client/Generation.vue";

export default {
    props: {
        generation: { type: Object, required: true }
    },

    components: {
        ClientGeneration
    }
};
</script>
