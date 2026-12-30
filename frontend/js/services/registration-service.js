/*
 * RegistrationService – registering for events and cancelling.
 */
const RegistrationService = {
    /** Admins get all registrations, students only their own (decided by the backend). */
    getAll: function (onSuccess, onError) {
        RestClient.get("registrations", onSuccess, onError);
    },
    /** Admin: register any student { user_id, event_id } */
    create: function (registration, onSuccess, onError) {
        RestClient.post("registrations", registration, onSuccess, onError);
    },
    /** Student: register yourself for an event */
    register: function (eventId, onSuccess, onError) {
        RestClient.post("registrations", { event_id: eventId }, onSuccess, onError);
    },
    cancel: function (id, onSuccess, onError) {
        RestClient.put("registrations/" + id + "/cancel", null, onSuccess, onError);
    },
    /** Admin: check a student in */
    markAttended: function (id, onSuccess, onError) {
        RestClient.put("registrations/" + id + "/attend", null, onSuccess, onError);
    },
    remove: function (id, onSuccess, onError) {
        RestClient.delete("registrations/" + id, onSuccess, onError);
    }
};
