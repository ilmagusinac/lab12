/*
 * Lab 12 – client-side validation with jQuery Validation (https://jqueryvalidation.org).
 *
 * The rules MIRROR the backend rules (backend/utils/Validator.php + services):
 *  - client side  = fast feedback for the user (no request is sent for an invalid form)
 *  - server side  = the real protection (anybody can skip the browser and call the API directly)
 */

/* Bootstrap 5 look: red border on the field, message below it */
$.validator.setDefaults({
    errorElement: "div",
    errorClass: "invalid-feedback",
    highlight: function (element) { $(element).addClass("is-invalid"); },
    unhighlight: function (element) { $(element).removeClass("is-invalid"); },
    errorPlacement: function (error, element) {
        if (element.parent(".input-group").length) {
            error.insertAfter(element.parent());
        } else if (element.hasClass("select2-hidden-accessible")) {
            error.insertAfter(element.next(".select2"));
        } else {
            error.insertAfter(element);
        }
    }
});

/* Custom rules – same rules as in Validator.php and the services */
$.validator.addMethod("strongPassword", function (value, element) {
    return this.optional(element) || (value.length >= 8 && /[A-Za-z]/.test(value) && /\d/.test(value));
}, "At least 8 characters, including a letter and a number.");

/* <input type="datetime-local"> gives "2026-11-20T18:00" – a new event must be in the future (EventService::add) */
$.validator.addMethod("futureDateTime", function (value, element) {
    return this.optional(element) || new Date(value) > new Date();
}, "The event must start in the future.");

/* TODO Task 3.1 – a custom rule "noHtml": the value must not contain < or >
 *                (the twin of Validator::no_html() in the backend).  Message: "The text must not contain HTML."
 *                Start with this.optional(element) || ...  like the two rules above. */
$.validator.addMethod("noHtml", function (value, element) {
    return this.optional(element) || !/[<>]/.test(value);
}, "The text must not contain HTML.");

const CURRENT_YEAR = new Date().getFullYear();

const Validation = {
    /**
     * Attach validation to a form. onValid(data) is called only when every rule passes.
     * Calling it again for the same form is harmless (jQuery Validation keeps one validator per form).
     */
    attach: function (formSelector, rules, onValid) {
        const form = $(formSelector);
        if (form.data("validator")) return;              // already attached on an earlier visit
        form.validate({
            rules: rules,
            submitHandler: function () {
                onValid(Utils.formData(formSelector));
                return false;                            // never do a normal (page reloading) submit
            }
        });
    },

    /** Clear values, messages and red borders (e.g. when a modal is opened again). */
    reset: function (formSelector) {
        const form = $(formSelector);
        form[0].reset();
        if (form.data("validator")) form.validate().resetForm();
        form.find(".is-invalid").removeClass("is-invalid");
    },

    RULES: {
        login: {
            email: { required: true, email: true },
            password: { required: true }
        },
        register: {
            first_name: { required: true, minlength: 2, maxlength: 50 },
            last_name: { required: true, minlength: 2, maxlength: 50 },
            email: { required: true, email: true, maxlength: 100 },
            password: { required: true, strongPassword: true },
            password_confirm: { required: true, equalTo: "#register-password" }
        },
        event: {
            title: { required: true, minlength: 3, maxlength: 150 },
            club_id: { required: true },
            category_id: { required: true },
            location: { required: true, minlength: 2, maxlength: 120 },
            city: { minlength: 2, maxlength: 60 },
            // only a NEW event must be in the future (the hidden id field is empty) – an old event keeps its date
            starts_at: { required: true, futureDateTime: { depends: () => !$("#event-form [name=id]").val() } },
            capacity: { required: true, digits: true, range: [1, 5000] },
            description: { maxlength: 2000 }
        },
        club: {
            name: { required: true, minlength: 2, maxlength: 100 },
            faculty: { minlength: 2, maxlength: 40 },
            founded_year: { digits: true, range: [1990, CURRENT_YEAR] }
        },
        category: {
            name: { required: true, minlength: 2, maxlength: 60 },
            description: { maxlength: 255 }
        },
        user: {
            first_name: { required: true, minlength: 2, maxlength: 50 },
            last_name: { required: true, minlength: 2, maxlength: 50 },
            email: { required: true, email: true, maxlength: 100 },
            role: { required: true },
            // required only when CREATING a user (the hidden id field is empty)
            password: { required: () => !$("#user-form [name=id]").val(), strongPassword: true }
        },
        registration: {
            user_id: { required: true },
            event_id: { required: true }
        },
        review: {
            rating: { required: true, digits: true, range: [1, 5] },
            comment: { maxlength: 1000 }
        },
        profile: {
            first_name: { required: true, minlength: 2, maxlength: 50 },
            last_name: { required: true, minlength: 2, maxlength: 50 },
            password: { strongPassword: true },
            password_confirm: { equalTo: "#profile-password" }
        },
        // TODO Task 2.1 – the rules of the announcement form; the same limits as AnnouncementService in the backend:
        //                club_id required · title required, 3–150 characters · body required, 10–2000 characters
        // TODO Task 3.2 – (after Task 3.1) title and body also get noHtml: true
        announcement: {
            club_id: { required: true },
            title: { required: true, minlength: 3, maxlength: 150, noHtml: true },
            body: { required: true, minlength: 10, maxlength: 2000, noHtml: true }
        }
    }
};
