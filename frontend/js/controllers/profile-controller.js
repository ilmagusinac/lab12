/*
 * Profile page – GET /auth/me and PUT /auth/me (+ personal numbers for students).
 */
const ProfileController = {
    init: function () {
        ProfileController.load();

        Validation.attach("#profile-form", Validation.RULES.profile, ProfileController.save);

        // a hint while the user types the second password
        $("#profile-password-confirm").off("input").on("input", function () {
            const same = $(this).val() === $("#profile-password").val();
            $("#profile-password-hint").text(same ? "" : "The passwords do not match.");
        });
    },

    load: function () {
        AuthService.me(function (user) {
            $("#profile-initials").text(Utils.initials(user));
            $("#profile-name").text(user.first_name + " " + user.last_name);
            $("#profile-email-text").text(user.email);
            $("#profile-role").text(user.role);
            $("#profile-joined").text("Member since " + Utils.formatDate(user.created_at.substring(0, 10)));
            $("#profile-faculty").text(user.faculty ? "Faculty: " + user.faculty : "");
            $("#profile-first-name").val(user.first_name);
            $("#profile-last-name").val(user.last_name);
            $("#profile-email").val(user.email);
            $("#profile-password, #profile-password-confirm").val("");
        });

        if (!Auth.isAdmin()) {
            DashboardService.get(function (stats) {
                $("#profile-upcoming").text(stats.upcoming_registrations);
                $("#profile-reviews").text(stats.reviews);
            });
        }
    },

    save: function (data) {
        AuthService.updateProfile(data, function (user) {
            toastr.success("Profile saved.");
            // The name inside the token is old now; it is refreshed on the next login.
            $("#user-name").text(user.first_name + " " + user.last_name);
            ProfileController.load();
        });
    }
};
