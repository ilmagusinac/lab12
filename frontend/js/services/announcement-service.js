/*
 * Lab 11 – AnnouncementService: every request for the club announcements board.
 *
 * A SERVICE is the only kind of file that talks to the backend – always through RestClient.
 * It knows URLs, HTTP methods and the shape of the body, but NOTHING about the page:
 * no jQuery selectors, no toasts, no HTML. Every function is exactly ONE RestClient call and
 * passes onSuccess / onError on unchanged – the controller decides what happens with the answer.
 */
const AnnouncementService = {
    /** GET announcements – the whole board, pinned first (public) */
    getAll: function (onSuccess, onError) {
        RestClient.get("announcements", onSuccess, onError);
    },

    /** GET clubs/{clubId}/announcements – the announcements of one club */
    getByClub: function (clubId, onSuccess, onError) {
        RestClient.get("clubs/" + clubId + "/announcements", onSuccess, onError);
    },

    /** POST announcements – body: { club_id, title, body, is_pinned } */
    create: function (announcement, onSuccess, onError) {
        RestClient.post("announcements", announcement, onSuccess, onError);
    },

    /** DELETE announcements/{id} – only the author or an admin (403 otherwise) */
    remove: function (id, onSuccess, onError) {
        RestClient.delete("announcements/" + id, onSuccess, onError);
    },

    /** PUT announcements/{id}/pin – body: { is_pinned: true | false } (admins only) */
    setPinned: function (id, isPinned, onSuccess, onError) {
        RestClient.put("announcements/" + id + "/pin", { is_pinned: isPinned }, onSuccess, onError);
    },

    /** GET announcements/mine – the announcements of the logged-in user (the id comes from the token) */
    getMine: function (onSuccess, onError) {
        RestClient.get("announcements/mine", onSuccess, onError);
    }
};
