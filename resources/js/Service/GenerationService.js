import Http from "@/Helpers/Http";

export default class GenerationService {
    static estimateGeneration(prompt, size, quality, referenceImages){
        return Http.post("/async/estimate-generation", {
            prompt,
            size,
            quality,
            reference_images: referenceImages
        });
    }

    static createGeneration(prompt, size, quality, referenceImages){
        return Http.post("/async/create-generation", {
            prompt,
            size,
            quality,
            reference_images: referenceImages
        });
    }

    static getRecentGenerations(){
        return Http.get("/async/recent-generations");
    }

    static getDashboardStats(fromDate, toDate){
        return Http.get("/async/generation-dashboard-stats", {
            from_date: fromDate,
            to_date: toDate
        });
    }

    static getProviderReport(fromDate, toDate){
        return Http.get("/admin/async/generations-provider-report", {
            from_date: fromDate,
            to_date: toDate
        });
    }

    static getAdminReport(fromDate, toDate, userId = null){
        return Http.get("/admin/async/generations-report", {
            from_date: fromDate,
            to_date: toDate,
            user_id: userId
        });
    }
}
