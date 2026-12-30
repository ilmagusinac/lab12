/*
 * CategoryService – all requests for categories.
 */
const CategoryService = {
    getAll: function (onSuccess, onError) {
        RestClient.get("categories", onSuccess, onError);
    },
    getById: function (id, onSuccess, onError) {
        RestClient.get("categories/" + id, onSuccess, onError);
    },
    create: function (data, onSuccess, onError) {
        RestClient.post("categories", data, onSuccess, onError);
    },
    update: function (id, data, onSuccess, onError) {
        RestClient.put("categories/" + id, data, onSuccess, onError);
    },
    remove: function (id, onSuccess, onError) {
        RestClient.delete("categories/" + id, onSuccess, onError);
    }
};
