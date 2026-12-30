/*
 * Register page – creates a student account and logs in immediately.
 */
const RegisterController = {
    init: function () {
        Validation.attach("#register-form", Validation.RULES.register, RegisterController.register);
    },

    register: function (user) {
        Utils.block();
        AuthService.register(user, function (response) {
            Utils.unblock();
            Auth.saveToken(response.token);
            Validation.reset("#register-form");
            toastr.success("Account created. Welcome, " + response.user.first_name + "!");
            window.location.hash = "#dashboard";
        }, function (message) {
            Utils.unblock();
            toastr.error(message);                       // server-side validation still applies, e.g. "email exists"
        });
    }
};
