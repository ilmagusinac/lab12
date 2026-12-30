/*
 * Categories page: DataTable + add/edit/delete modals (admin).
 */
const CategoriesController = {
    categories: [],

    init: function () {
        CategoriesController.load();

        $("#add-category-button").off("click").on("click", function () {
            Validation.reset("#category-form");
            $("#category-form [name=id]").val("");
            $("#category-modal-title").text("Add category");
            Utils.showModal("#category-modal");
        });
        Validation.attach("#category-form", Validation.RULES.category, CategoriesController.save);
        $("#confirm-delete-category").off("click").on("click", CategoriesController.remove);

        $("#categories-table").off("click")
            .on("click", ".btn-edit", function () { CategoriesController.openEditModal($(this).data("id")); })
            .on("click", ".btn-delete", function () { CategoriesController.openDeleteModal($(this).data("id")); });
    },

    load: function () {
        CategoryService.getAll(function (categories) {
            CategoriesController.categories = categories;
            Utils.datatable("categories-table", [
                { data: "name", title: "Name", render: name => "<strong>" + Utils.escape(name) + "</strong>" },
                { data: "description", title: "Description", render: Utils.text },
                { data: "event_count", title: "Events", render: count => '<span class="badge text-bg-light">' + count + "</span>" },
                {
                    data: "id", title: "", render: id => Auth.isAdmin() ? `
                        <button class="btn btn-sm btn-light btn-edit" data-id="${id}" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger btn-delete" data-id="${id}" title="Delete"><i class="bi bi-trash"></i></button>` : ""
                }
            ], categories);
        });
    },

    openEditModal: function (id) {
        const category = CategoriesController.categories.find(c => c.id === id);
        Validation.reset("#category-form");
        Utils.fillForm("#category-form", { id: category.id, name: category.name, description: category.description });
        $("#category-modal-title").text("Edit category");
        Utils.showModal("#category-modal");
    },

    save: function (category) {
        const done = function () {
            Utils.hideModal("#category-modal");
            toastr.success("Category saved.");
            CategoriesController.load();
        };
        if (category.id) {
            CategoryService.update(category.id, category, done);
        } else {
            CategoryService.create(category, done);
        }
    },

    openDeleteModal: function (id) {
        const category = CategoriesController.categories.find(c => c.id === id);
        $("#delete-category-name").text(category.name);
        $("#confirm-delete-category").data("id", id);
        Utils.showModal("#delete-category-modal");
    },

    remove: function () {
        CategoryService.remove($("#confirm-delete-category").data("id"), function () {
            Utils.hideModal("#delete-category-modal");
            toastr.success("Category deleted.");
            CategoriesController.load();
        }, function (message) {
            Utils.hideModal("#delete-category-modal");
            toastr.error(message);
        });
    }
};
