/*
 * ReviewService – all requests for reviews.
 */
const ReviewService = {
    getAll: function (onSuccess, onError) {
        RestClient.get("reviews", onSuccess, onError);
    },
    getByEvent: function (eventId, onSuccess, onError) {
        RestClient.get("events/" + eventId + "/reviews", onSuccess, onError);
    },
    getById: function (id, onSuccess, onError) {
        RestClient.get("reviews/" + id, onSuccess, onError);
    },
    create: function (data, onSuccess, onError) {
        RestClient.post("reviews", data, onSuccess, onError);
    },
    update: function (id, data, onSuccess, onError) {
        RestClient.put("reviews/" + id, data, onSuccess, onError);
    },
    remove: function (id, onSuccess, onError) {
        RestClient.delete("reviews/" + id, onSuccess, onError);
    }
};
