$(document).ready(function () {
    $("#eye").click(function () {
        var password = $("#pass");
        var eyeIcon = $(this); // mejor usar $(this) que $("#eye")

        if (password.attr('type') === 'password') {
            password.attr('type', 'text');
            eyeIcon.attr('name', 'eye'); // ojo abierto
        } else {
            password.attr('type', 'password');
            eyeIcon.attr('name', 'eye-off'); // ojo cerrado
        }
    });
});



