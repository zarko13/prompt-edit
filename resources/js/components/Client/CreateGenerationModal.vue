<template>
    <dialog ref="modal" class="generation-modal" aria-labelledby="create-generation-heading" @cancel="loading && $event.preventDefault()">
        <div class="flex items-center justify-between gap-4">
            <h2 id="create-generation-heading" class="text-xl font-semibold tracking-tight">New generation</h2>
            <button type="button" :disabled="loading" class="rounded-lg p-2 text-muted hover:text-ink disabled:opacity-50" aria-label="Close" @click="close">
                <X class="size-5" aria-hidden="true" />
            </button>
        </div>

        <form ref="form" class="mt-6" @submit.prevent="createGeneration">
            <fieldset :disabled="loading" class="flex min-w-0 flex-col gap-5">
                <div>
                    <label for="generation-prompt" class="form-label">Prompt</label>
                    <textarea id="generation-prompt" v-model="form.prompt" :maxlength="maxPromptLength" rows="5" class="form-input resize-y" placeholder="Describe the image you want to create…" required autofocus></textarea>
                    <p class="mt-2 text-right text-xs text-muted">{{ form.prompt.length }} / {{ maxPromptLength }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="generation-size" class="form-label">Size</label>
                        <select id="generation-size" v-model="form.size" class="form-input" required>
                            <option value="" disabled>Select size</option>
                            <option v-for="size in sizes" :key="size.value" :value="size.value">{{ size.label }} · {{ size.value }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="generation-quality" class="form-label">Quality</label>
                        <select id="generation-quality" v-model="form.quality" class="form-input" required>
                            <option value="" disabled>Select quality</option>
                            <option v-for="quality in qualities" :key="quality.value" :value="quality.value">{{ quality.label }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="form-label mb-0">Reference images <span class="font-normal text-muted">(optional)</span></p>
                        <span class="text-xs text-muted">{{ form.referenceImages.length }} / {{ maxReferenceImages }}</span>
                    </div>
                    <div v-for="(referenceImage, index) in form.referenceImages" :key="index" class="mt-3 flex items-center gap-2">
                        <input v-model="form.referenceImages[index]" type="url" :aria-label="`Reference image ${index + 1} URL`" placeholder="https://example.com/image.png" class="form-input min-w-0" required />
                        <button type="button" class="shrink-0 rounded-lg p-2 text-muted hover:text-ink" :aria-label="`Remove reference image ${index + 1}`" @click="form.referenceImages.splice(index, 1)">
                            <X class="size-4" aria-hidden="true" />
                        </button>
                    </div>
                    <button v-if="form.referenceImages.length < maxReferenceImages" type="button" class="button-secondary mt-3" @click="form.referenceImages.push('')">
                        <Plus class="size-4" aria-hidden="true" />
                        Add reference image
                    </button>
                </div>
            </fieldset>

            <div class="mt-6 border-t border-line pt-5" aria-live="polite">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="text-sm text-muted">Estimated cost</span>
                    <span v-if="estimating" class="text-sm text-muted">Calculating…</span>
                    <span v-else-if="estimate !== null" class="break-all text-xl font-semibold tabular-nums">${{ estimate }}</span>
                    <span v-else class="text-muted">—</span>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" :disabled="loading" class="button-secondary disabled:opacity-50" @click="close">Cancel</button>
                <button type="submit" :disabled="loading || estimating || estimate === null || !formReady" class="button-primary">Generate</button>
            </div>
        </form>
    </dialog>
</template>

<script>
import { Plus, X } from "@lucide/vue";
import { useDebounceFn } from "@vueuse/core";
import GenerationService from "@/Service/GenerationService";
import Toast from "@/Helpers/Toast";

export default {
    emits: ["created"],

    props: {
        sizes: { type: Array, required: true },
        qualities: { type: Array, required: true },
        maxPromptLength: { type: Number, required: true },
        maxReferenceImages: { type: Number, required: true }
    },

    components: {
        Plus,
        X
    },

    data() {
        return {
            form: { prompt: "", size: "", quality: "", referenceImages: [] },
            estimate: null,
            estimating: false,
            loading: false
        };
    },

    computed: {
        formReady: function(){
            return Boolean(this.form.prompt.trim() && this.form.size && this.form.quality && this.form.referenceImages.every(url => url.trim()));
        }
    },

    watch: {
        form: {
            deep: true,
            flush: "sync",
            handler: function(){
                this.estimate = null;
                this.estimateGeneration();
            }
        }
    },

    created: function(){
        this.estimateGeneration = useDebounceFn(this.estimateGeneration, 500);
    },

    methods: {
        open: function(){
            this.form = { prompt: "", size: "", quality: "", referenceImages: [] };
            this.$refs.modal.showModal();
        },

        close: function(){
            this.$refs.modal.close();
        },

        estimateGeneration: async function(){
            if(!this.$refs.modal?.open || !this.formReady || !this.$refs.form.checkValidity()){
                return;
            }

            this.estimate = null;
            this.estimating = true;
            const response = await GenerationService.estimateGeneration(this.form.prompt, this.form.size, this.form.quality, this.form.referenceImages);

            this.estimating = false;

            if(response.errors){
                response.showErrors();
                return;
            }

            this.estimate = response.data.estimate.costs.total;
        },

        createGeneration: async function(){
            if(this.loading || this.estimating || this.estimate === null || !this.formReady){
                return;
            }

            this.loading = true;
            const response = (await GenerationService.createGeneration(this.form.prompt, this.form.size, this.form.quality, this.form.referenceImages)).showErrors();
            this.loading = false;

            if(response.errors){
                return;
            }

            this.close();
            Toast.success("Generation created");
            this.$emit("created", response.data.generation);
        }
    }
};
</script>
