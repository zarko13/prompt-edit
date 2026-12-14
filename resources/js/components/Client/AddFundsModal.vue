<template>
    <dialog ref="modal" class="funds-modal" aria-labelledby="add-funds-heading" @cancel="loading && $event.preventDefault()">
        <div class="flex items-center justify-between gap-4">
            <h2 id="add-funds-heading" class="text-xl font-semibold tracking-tight">Add funds</h2>
            <button type="button" :disabled="loading" class="rounded-lg p-2 text-muted hover:text-ink disabled:opacity-50" aria-label="Close" @click="close">
                <X class="size-5" aria-hidden="true" />
            </button>
        </div>

        <form class="mt-6" @submit.prevent="creditBalance">
            <label for="credit-amount" class="form-label">Amount · USD</label>
            <input id="credit-amount" v-model="amount" type="number" inputmode="decimal" min="0.01" step="0.01" placeholder="10.00" :disabled="loading" class="form-input" required autofocus />

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" :disabled="loading" class="button-secondary disabled:opacity-50" @click="close">Cancel</button>
                <button type="submit" :disabled="loading || !amount" class="button-primary">Add funds</button>
            </div>
        </form>
    </dialog>
</template>

<script>
import { X } from "@lucide/vue";
import CreditService from "@/Service/CreditService";
import Toast from "@/Helpers/Toast";

export default {
    emits: ["credited"],

    components: {
        X
    },

    data() {
        return {
            amount: "",
            loading: false
        };
    },

    methods: {
        open: function(){
            this.amount = "";
            this.$refs.modal.showModal();
        },

        close: function(){
            this.$refs.modal.close();
        },

        creditBalance: async function(){
            if(this.loading){
                return;
            }

            this.loading = true;
            const response = (await CreditService.creditBalance(this.amount)).showErrors();
            this.loading = false;

            if(response.errors){
                return;
            }

            this.close();
            Toast.success("Funds added");
            this.$emit("credited");
        }
    }
};
</script>
