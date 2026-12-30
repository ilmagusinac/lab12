/*
 * ClubService – all requests for clubs.
 */
const ClubService = {
    getAll: function (onSuccess, onError) {
        RestClient.get("clubs", onSuccess, onError);
    },
    getById: function (id, onSuccess, onError) {
        RestClient.get("clubs/" + id, onSuccess, onError);
    },
    create: function (data, onSuccess, onError) {
        RestClient.post("clubs", data, onSuccess, onError);
    },
    update: function (id, data, onSuccess, onError) {
        RestClient.put("clubs/" + id, data, onSuccess, onError);
    },
    remove: function (id, onSuccess, onError) {
        RestClient.delete("clubs/" + id, onSuccess, onError);
    }
};
