/*
 * Lab 12 – CONTROLLER of the club announcements board (views/announcements.html).
 * Events + DOM. It asks the services for data (AnnouncementService, ClubService) – it never knows a URL.
 *   Task 2 – the form is validated in the browser (Validation.RULES.announcement) and blocks the page while it is sent
 *   Task 4 – every value from the API is escaped before it becomes HTML
 */
const AnnouncementsController = {
    clubId: "",                       // the club selected in the filter ("" = all clubs)

    init: function () {
        AnnouncementsController.clubId = "";
        AnnouncementsController.loadClubs();
        AnnouncementsController.load("");

        $("#announcement-club").off("change").on("change", function () {
            AnnouncementsController.load($(this).val());
        });

        // TODO Task 2.2 – replace this submit handler by ONE line:
        //                Validation.attach("#announcement-form", Validation.RULES.announcement, AnnouncementsController.save);
        Validation.attach("#announcement-form", Validation.RULES.announcement, AnnouncementsController.save);

        $("#announcement-mine").off("click").on("click", AnnouncementsController.loadMine);

        // the buttons on the cards are created later, so the click is caught on the list (delegated events)
        $("#announcement-list").off("click")
            .on("click", ".btn-delete-announcement", function () { AnnouncementsController.remove($(this).data("id")); })
            .on("click", ".btn-pin-announcement", function () { AnnouncementsController.togglePin($(this).data("id"), $(this).data("pinned") === 1); });
    },

    /** The board: all clubs (clubId = "") or one club. */
    load: function (clubId) {
        AnnouncementsController.clubId = clubId;
        if (clubId) {
            AnnouncementService.getByClub(clubId, AnnouncementsController.render);
        } else {
            AnnouncementService.getAll(AnnouncementsController.render);
        }
    },

    /** Only the announcements of the logged-in user. The club filter goes back to "All clubs". */
    loadMine: function () {
        $("#announcement-club").val("");
        AnnouncementsController.clubId = "";
        AnnouncementService.getMine(AnnouncementsController.render);
    },

    render: function (announcements) {
        if (announcements.length === 0) {
            $("#announcement-list").html('<div class="col-12"><div class="empty-state">No announcements yet.</div></div>');
        } else {
            $("#announcement-list").html(announcements.map(AnnouncementsController.card).join(""));
        }
        $("#announcement-count").text(announcements.length);
    },

    /** The clubs for the filter (with "All clubs") and for the form. */
    loadClubs: function () {
        ClubService.getAll(function (clubs) {
            // TODO Task 4.2 – the club name comes from the API: escape it
            const options = clubs.map(club => '<option value="' + club.id + '">' + Utils.escape(club.name) + "</option>").join("");
            $("#announcement-club").html('<option value="">All clubs</option>' + options);
            $("#announcement-form-club").html(options);
        });
    },

    /** Called by the submit handler – after Task 2.2 only when every rule passes. */
    save: function (announcement) {
        announcement.is_pinned = $("#announcement-pinned").is(":checked");
        // TODO Task 2.4 – Utils.block() before the request, Utils.unblock() in BOTH callbacks
        Utils.block();
        AnnouncementService.create(announcement, function () {
            Utils.unblock();
            toastr.success("Announcement published.");
            // TODO Task 2.3 – Validation.reset("#announcement-form") instead of [0].reset() (it also clears the messages)
            Validation.reset("#announcement-form");
            $("#announcement-form-error").addClass("d-none");
            AnnouncementsController.load(AnnouncementsController.clubId);
        }, function (message) {
            Utils.unblock();
            $("#announcement-form-error").text(message).removeClass("d-none");
        });
    },

    /** UX only – the backend checks it again (check_owner, Lab 8). */
    canChange: function (announcement) {
        const user = Auth.getUser();
        return user !== null && (Auth.isAdmin() || Number(announcement.user_id) === Number(user.id));
    },

    remove: function (id) {
        AnnouncementService.remove(id, function () {
            toastr.success("Announcement deleted.");
            AnnouncementsController.load(AnnouncementsController.clubId);
        });
    },

    togglePin: function (id, pinned) {
        AnnouncementService.setPinned(id, !pinned, function () {
            toastr.success(pinned ? "Unpinned." : "Pinned.");
            AnnouncementsController.load(AnnouncementsController.clubId);
        });
    },

    /**
     * One card. The delete button only for canChange(), the pin button only for admins (class admin-only).
     * TODO Task 4.1 – four values come from users: a.club_name, a.title, a.body, a.author – escape each with Utils.escape()
     */
    card: function (a) {
        const pinned = Number(a.is_pinned) === 1;
        return `
            <div class="col-12">
                <div class="card announcement-card ${pinned ? "border-primary" : ""}" data-id="${a.id}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                ${pinned ? '<span class="badge text-bg-primary me-1"><i class="bi bi-pin-angle-fill"></i> pinned</span>' : ""}
                                <span class="badge text-bg-light">${Utils.escape(a.club_name)}</span>
                                <h5 class="card-title mt-2 mb-1">${Utils.escape(a.title)}</h5>
                            </div>
                            <div class="text-nowrap">
                                <button class="btn btn-sm btn-light admin-only btn-pin-announcement" data-id="${a.id}" data-pinned="${pinned ? 1 : 0}" title="${pinned ? "Unpin" : "Pin"}">
                                    <i class="bi bi-pin${pinned ? "-fill" : ""}"></i></button>
                                ${AnnouncementsController.canChange(a) ? `<button class="btn btn-sm btn-light text-danger btn-delete-announcement" data-id="${a.id}" title="Delete"><i class="bi bi-trash"></i></button>` : ""}
                            </div>
                        </div>
                        <p class="card-text mb-2">${Utils.escape(a.body)}</p>
                        <small class="text-muted">${Utils.escape(a.author)} · ${Utils.formatDateTime(a.created_at)}</small>
                    </div>
                </div>
            </div>`;
    }
};
