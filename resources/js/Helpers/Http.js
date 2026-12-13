import axios from "axios";
import HttpResponse from "./HttpResponse";

export default class Http {
    static get(url, params = {}){
        return this.request({ method: "GET", url, params });
    }

    static post(url, data = {}){
        return this.request({ method: "POST", url, data });
    }

    static async request(config){
        try {
            const response = await axios({
                ...config,
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            return new HttpResponse(null, response.data);
        } catch(error){
            return new HttpResponse(error.response?.data ?? ["Unable to complete the request. Please try again."]);
        }
    }
}
