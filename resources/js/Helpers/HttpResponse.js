import Toast from "./Toast";

export default class HttpResponse {
    constructor(errors = null, data = {}){
        this.errors = errors;
        this.data = data;
    }

    showErrors(){
        if(this.errors){
            Toast.error(this.errors);
        }

        return this;
    }

}
