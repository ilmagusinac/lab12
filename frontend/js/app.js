/*
 * Application bootstrap – the "router" of our frontend MVC:
 *
 *   VIEW        views/*.html            HTML only, no JavaScript, no AJAX
 *   CONTROLLER  js/controllers/*.js     DOM + events, asks services for data
 *   SERVICE     js/services/*.js        the ONLY code that talks to the backend (via RestClient)
 *
 * spapp shows one <section> per URL hash (#events, #clubs...). For every view we register
 * an onReady callback: it runs EVERY time the view is shown and loads fresh data with AJAX.
 */
$(document).ready(function () {
    const PUBLIC_VIEWS = ["login", "register"];     // no login needed, full-screen layout
    const ADMIN_VIEWS = ["users"];                  // admins only

    // view id -> controller with an init() function
    const CONTROLLERS = {
        "login": LoginController,
        "register": RegisterController,
        "dashboard": DashboardController,
        "events": EventsController,
        "event-details": EventDetailsController,
        "clubs": ClubsController,
        "announcements": AnnouncementsController,
        "categories": CategoriesController,
        "registrations": RegistrationsController,
        "users": UsersController,
        "profile": ProfileController
    };

    // escapeHtml: messages can contain event titles etc. -> never interpret them as HTML
    toastr.options = { positionClass: "toast-bottom-right", timeOut: 3500, escapeHtml: true };

    const app = $.spapp({
        templateDir: "./views/",
        defaultView: "dashboard",
        pageNotFound: "error_404"
    });

    /** Is the current user allowed to see this view? If not, send them somewhere else. */
    function canOpen(view) {
        if (PUBLIC_VIEWS.includes(view)) {
            if (Auth.isLoggedIn()) {                 // already logged in -> no login page
                window.location.hash = "#dashboard";
                return false;
            }
            return true;
        }
        if (!Auth.isLoggedIn()) {
            window.location.hash = "#login";
            return false;
        }
        if (ADMIN_VIEWS.includes(view) && !Auth.isAdmin()) {
            toastr.error("This page is only available to administrators.");
            window.location.hash = "#dashboard";
            return false;
        }
        return true;
    }

    Object.keys(CONTROLLERS).forEach(function (view) {
        app.route({
            view: view,
            onReady: function () {
                if (canOpen(view)) CONTROLLERS[view].init();
            }
        });
    });

    /** Layout, menu and user chip – depend on the view and on the logged-in user. */
    function updateLayout() {
        const view = location.hash.slice(1) || "dashboard";
        const user = Auth.getUser();

        $("body")
            .toggleClass("auth-mode", PUBLIC_VIEWS.includes(view))
            .toggleClass("role-admin", user !== null && user.role === Constants.ADMIN_ROLE)
            .toggleClass("role-student", user !== null && user.role === Constants.STUDENT_ROLE);

        if (user) {
            $("#user-initials").text(Utils.initials(user));
            $("#user-name").text(user.first_name + " " + user.last_name);
            $("#user-role").text(user.role);
        }

        $("#main-nav .nav-link").removeClass("active").filter('[href="#' + view + '"]').addClass("active");
        const title = $('#main-nav .nav-link[href="#' + view + '"]').text().trim();
        $("#page-title").text(title || "CampusEvents");

        const sidebar = bootstrap.Offcanvas.getInstance("#sidebar");
        if (sidebar) sidebar.hide();
        window.scrollTo(0, 0);
    }

    window.addEventListener("hashchange", updateLayout);
    updateLayout();

    app.run();
});
