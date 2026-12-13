import { usePage } from "@inertiajs/vue3";
import Http from "@/Helpers/Http";

export default class AuthService {
    static getUser(){
        return usePage().props.auth?.user ?? null;
    }

    static register(name, email, password){
        return Http.post("/async/register", {
            name,
            email,
            password
        });
    }

    static login(email, password){
        return Http.post("/async/login", {
            email,
            password
        });
    }

    static logout(){
        return Http.post("/async/logout");
    }
}
