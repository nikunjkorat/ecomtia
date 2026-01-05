$(document)
    .find("#adminRegisterForm")
    .on("submit", function (e) {

        const form = $(this);

        const submitBtn = form.find('button[type="submit"]');

        e.preventDefault();

        App.clearErrors(this);
        App.setButtonLoading(submitBtn, "Registering...");

        $.ajax({
            url: form.attr("action"),
            method: "POST",
            data: form.serialize(),
            success(response) {
                if (response.success) {
                    window.location.href = response.redirect;
                } else {
                    App.notify(response.message || "Registration failed.");
                    App.resetButton(submitBtn);
                }
            },
            error(xhr) {
                // Validation errors

                if (xhr.status === 422) {
                    App.showErrors(form, xhr.responseJSON.errors);
                    App.resetButton(submitBtn);
                    return;
                }

                // Server / unexpected error

                App.notify(
                    xhr.responseJSON?.message ||
                        "Something went wrong. Please try again."
                );

                App.resetButton(submitBtn);
            },
        });
    });
