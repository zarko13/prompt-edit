export default class Str {
    static limit(value, length = 80){
        const characters = Array.from(value);

        if(characters.length <= length){
            return value;
        }

        return characters.slice(0, length).join("") + "…";
    }
}
