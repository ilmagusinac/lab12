/*
 * UserService – all requests for users (admin only).
 */
const UserService = {
    getAll: function (onSuccess, onError) {
        RestClient.get("users", onSuccess, onError);
    },
    getById: function (id, onSuccess, onError) {
        RestClient.get("users/" + id, onSuccess, onError);
    },
    create: function (data, onSuccess, onError) {
        RestClient.post("users", data, onSuccess, onError);
    },
    update: function (id, data, onSuccess, onError) {
        RestClient.put("users/" + id, data, onSuccess, onError);
    },
    remove: function (id, onSuccess, onError) {
        RestClient.delete("users/" + id, onSuccess, onError);
    }
};
