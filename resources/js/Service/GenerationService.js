import Http from "@/Helpers/Http";

export default class GenerationService {
    static getRecentGenerations(){
        return Http.get("/async/recent-generations");
    }

    static getDashboardStats(fromDate, toDate){
        return Http.get("/async/generation-dashboard-stats", {
            from_date: fromDate,
            to_date: toDate
        });
    }
}
