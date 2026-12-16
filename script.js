$(function () {
    const $form = $("#applicationForm");
    const $message = $("#clientMessage");

    // Prevent selecting a future date of birth.
    const today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Allow digits only in phone and PIN fields.
    $("#phone, #pincode").on("input", function () {
        this.value = this.value.replace(/\D/g, "");
    });

    $form.on("submit", function (event) {
        $message.hide().text("");

        const phone = $("#phone").val().trim();
        const pin = $("#pincode").val().trim();
        const email = $("#email").val().trim();

        if (!this.checkValidity()) {
            event.preventDefault();
            $message.text("Please complete all required fields with valid information.").show();
            this.reportValidity();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            event.preventDefault();
            $message.text("Enter a valid 10-digit mobile number.").show();
            $("#phone").trigger("focus");
            return;
        }

        if (!/^[0-9]{6}$/.test(pin)) {
            event.preventDefault();
            $message.text("Enter a valid 6-digit PIN code.").show();
            $("#pincode").trigger("focus");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            event.preventDefault();
            $message.text("Enter a valid email address.").show();
            $("#email").trigger("focus");
        }
    });
});
