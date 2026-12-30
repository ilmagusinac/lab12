/*
 * AuthService – login, register and the own profile.
 * SERVICES are the only files that talk to the backend (through RestClient).
 * They know URLs and HTTP methods, but nothing about HTML.
 */
const AuthService = {
    login: function (credentials, onSuccess, onError) {
        RestClient.post("auth/login", credentials, onSuccess, onError);
    },
    register: function (user, onSuccess, onError) {
        RestClient.post("auth/register", user, onSuccess, onError);
    },
    me: function (onSuccess, onError) {
        RestClient.get("auth/me", onSuccess, onError);
    },
    updateProfile: function (data, onSuccess, onError) {
        RestClient.put("auth/me", data, onSuccess, onError);
    }
};
