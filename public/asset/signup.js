document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('signup-form');
    const message = document.getElementById('message');

    if (!form) return;

    form.addEventListener('submit', function(e){
        e.preventDefault(); // form کو reload نہ ہونے دے
        message.innerHTML = '<div class="message success">Account created successfully! You can now login.</div>';

        form.reset(); // form کو reset کر دے
        // optional: redirect after 4 seconds
        setTimeout(function(){
            window.location.href = window.routes.login;
        }, 4000);
    });
    message.innerHTML = '<div class="message error">Error creating account. Please try again.</div>';
    setTimeout(function(){ message.innerHTML = ''; }
    , 4000);
});
