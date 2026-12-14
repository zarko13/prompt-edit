import Http from "@/Helpers/Http";

export default class CreditService {
    static creditBalance(amount){
        return Http.post("/async/credit-balance", { amount });
    }
}
