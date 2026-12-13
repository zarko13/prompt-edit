import dayjs from "dayjs";

export default class DateHelper {
    static format(date, format = "DD MMM YYYY, HH:mm"){
        return dayjs(date).format(format);
    }

    static today(){
        return dayjs().format("YYYY-MM-DD");
    }

    static startOfMonth(){
        return dayjs().startOf("month").format("YYYY-MM-DD");
    }
}
