/*
 * Login page. The form is only sent when the client-side rules pass (Validation.RULES.login).
 */
const LoginController = {
    init: function () {
        Validation.attach("#login-form", Validation.RULES.login, LoginController.login);
    },

    login: function (credentials) {
        Utils.block();
        AuthService.login(credentials, function (response) {
            Utils.unblock();
            Auth.saveToken(response.token);
            Validation.reset("#login-form");
            toastr.success("Welcome back, " + response.user.first_name + "!");
            window.location.hash = "#dashboard";
        }, function (message) {
            Utils.unblock();
            toastr.error(message);                       // "Invalid email or password."
        });
    }
};
