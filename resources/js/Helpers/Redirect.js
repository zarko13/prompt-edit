import { router } from "@inertiajs/vue3";

export default class Redirect {
    static to(url, options = {}){
        router.visit(url, options);
    }

    static reload(options = {}){
        router.reload(options);
    }
}
