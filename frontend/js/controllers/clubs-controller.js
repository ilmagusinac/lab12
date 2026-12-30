/*
 * Clubs page: DataTable + add/edit/delete modals (admin).
 */
const ClubsController = {
    clubs: [],

    init: function () {
        ClubsController.load();

        $("#add-club-button").off("click").on("click", function () {
            Validation.reset("#club-form");
            $("#club-form [name=id]").val("");
            $("#club-modal-title").text("Add club");
            Utils.showModal("#club-modal");
        });
        Validation.attach("#club-form", Validation.RULES.club, ClubsController.save);
        $("#confirm-delete-club").off("click").on("click", ClubsController.remove);

        $("#clubs-table").off("click")
            .on("click", ".btn-edit", function () { ClubsController.openEditModal($(this).data("id")); })
            .on("click", ".btn-delete", function () { ClubsController.openDeleteModal($(this).data("id")); });
    },

    load: function () {
        ClubService.getAll(function (clubs) {
            ClubsController.clubs = clubs;
            Utils.datatable("clubs-table", [
                { data: "name", title: "Name", render: name => "<strong>" + Utils.escape(name) + "</strong>" },
                { data: "faculty", title: "Faculty", render: Utils.text },
                { data: "founded_year", title: "Founded", render: Utils.text },
                { data: "event_count", title: "Events", render: count => '<span class="badge text-bg-light">' + count + "</span>" },
                {
                    data: "id", title: "", render: id => Auth.isAdmin() ? `
                        <button class="btn btn-sm btn-light btn-edit" data-id="${id}" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger btn-delete" data-id="${id}" title="Delete"><i class="bi bi-trash"></i></button>` : ""
                }
            ], clubs);
        });
    },

    openEditModal: function (id) {
        const club = ClubsController.clubs.find(a => a.id === id);
        Validation.reset("#club-form");
        Utils.fillForm("#club-form", {
            id: club.id, name: club.name, faculty: club.faculty, founded_year: club.founded_year, description: club.description
        });
        $("#club-modal-title").text("Edit club");
        Utils.showModal("#club-modal");
    },

    save: function (club) {
        const done = function () {
            Utils.hideModal("#club-modal");
            toastr.success("Club saved.");
            ClubsController.load();
        };
        if (club.id) {
            ClubService.update(club.id, club, done);
        } else {
            ClubService.create(club, done);
        }
    },

    openDeleteModal: function (id) {
        const club = ClubsController.clubs.find(a => a.id === id);
        $("#delete-club-name").text(club.name);
        $("#confirm-delete-club").data("id", id);
        Utils.showModal("#delete-club-modal");
    },

    remove: function () {
        ClubService.remove($("#confirm-delete-club").data("id"), function () {
            Utils.hideModal("#delete-club-modal");
            toastr.success("Club deleted.");
            ClubsController.load();
        }, function (message) {
            Utils.hideModal("#delete-club-modal");
            toastr.error(message);              // "This club still organises 2 event(s)..."
        });
    }
};
