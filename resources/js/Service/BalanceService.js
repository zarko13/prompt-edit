import Http from "@/Helpers/Http";

export default class BalanceService {
    static getBalances(){
        return Http.get("/async/balances");
    }

    static getBalancesSum(){
        return Http.get("/admin/async/balances-sum");
    }
}
