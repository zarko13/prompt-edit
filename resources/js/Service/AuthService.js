import { usePage } from "@inertiajs/vue3";

export default class AuthService {
    static getUser(){
        return usePage().props.auth?.user ?? null;
    }
}
