<template>
    <div>
        <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-label="Balance totals">
            <div v-for="balance in balances" :key="balance.key" class="min-w-0 rounded-2xl border border-line bg-white p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-medium text-muted">{{ balance.label }}</h2>
                    <Wallet class="size-5 text-muted" aria-hidden="true" />
                </div>
                <p class="mt-5 text-4xl font-semibold tracking-tight break-all tabular-nums">${{ balance.balance }}</p>
            </div>
        </section>
    </div>
</template>

<script>
import { Wallet } from "@lucide/vue";
import BalanceService from "@/Service/BalanceService";

export default {
    components: {
        Wallet
    },

    data() {
        return {
            balances: []
        };
    },

    mounted: async function(){
        await this.getBalancesSum();
    },

    methods: {
        getBalancesSum: async function(){
            const response = await BalanceService.getBalancesSum();

            if(response.errors){
                response.showErrors();
                return;
            }

            this.balances = response.data;
        }
    }
};
</script>
