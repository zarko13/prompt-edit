import { createApp } from "vue";
import { Toaster, toast } from "vue-sonner";

export default class Toast {
    static init(){
        const container = document.createElement("div");
        document.body.appendChild(container);

        createApp(Toaster, {
            position: "top-right",
            expand: true,
            richColors: true,
            closeButton: true
        }).mount(container);
    }

    static success(message){
        toast.success(message);
    }

    static error(messages){
        const errors = Array.isArray(messages) ? messages : [messages];

        for(const message of errors){
            toast.error(message);
        }
    }
}
