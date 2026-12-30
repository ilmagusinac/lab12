/*
 * EventService – all requests for events.
 */
const EventService = {
    getAll: function (onSuccess, onError) {
        RestClient.get("events", onSuccess, onError);
    },
    getById: function (id, onSuccess, onError) {
        RestClient.get("events/" + id, onSuccess, onError);
    },
    create: function (data, onSuccess, onError) {
        RestClient.post("events", data, onSuccess, onError);
    },
    update: function (id, data, onSuccess, onError) {
        RestClient.put("events/" + id, data, onSuccess, onError);
    },
    remove: function (id, onSuccess, onError) {
        RestClient.delete("events/" + id, onSuccess, onError);
    }
};
