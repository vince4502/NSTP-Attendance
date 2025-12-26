$(document).ready(function(){
    $('form').on('submit', function(e){
        e.preventDefault();
        var formData = {
            email: $('input[name=email]').val(),
            password: $('input[name=password]').val(),
            component: $('select[name=component]').val()
        };
        $.ajax({
            url: 'api/login.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function(response){
                if(response.success){
                    window.location.href = response.redirect;
                } else {
                    alert(response.error);
                }
            },
            error: function(){
                alert('Login failed');
            }
        });
    });
});