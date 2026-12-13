import Http from "@/Helpers/Http";

export default class BalanceService {
    static getBalances(){
        return Http.get("/async/balances");
    }
}
