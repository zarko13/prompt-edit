import Http from "@/Helpers/Http";

export default class UserService {
    static getUsers(){
        return Http.get("/admin/async/users");
    }
}
