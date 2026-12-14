<template>
    <Link :href="href" class="sidebar-link" :class="{ 'sidebar-link-active': isActive }" :aria-current="isActive ? 'page' : null">
        <slot />
    </Link>
</template>

<script>
import { Link } from "@inertiajs/vue3";

export default {
    components: {
        Link
    },

    props: {
        href: {
            type: String,
            required: true
        }
    },

    computed: {
        isActive: function(){
            const path = this.$page.url.split(/[?#]/)[0];
            const href = this.href.split(/[?#]/)[0];

            return path === href || path.startsWith(href + "/");
        }
    }
};
</script>
