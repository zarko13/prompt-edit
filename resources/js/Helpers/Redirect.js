import { router } from "@inertiajs/vue3";

export default class Redirect {
    static to(url){
        router.visit(url);
    }
}
