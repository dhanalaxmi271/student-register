
$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        let phone = $("input[name='phone']").val().trim();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

    });

});
