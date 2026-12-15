import { echo } from "@laravel/echo-vue";
import { onBeforeUnmount } from "vue";
import AuthService from "@/Service/AuthService";

export default class Broadcast {
    static listen(event, callback){
        const user = AuthService.getUser();
        const channel = echo().private(user.is_admin ? "admin" : "users." + user.id);

        channel.listen("." + event, callback);

        onBeforeUnmount(() => channel.stopListening("." + event, callback));
    }

    static leave(){
        echo().leaveAllChannels();
    }
}
