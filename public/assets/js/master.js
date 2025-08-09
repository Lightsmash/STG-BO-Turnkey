(function () {
    'use strict';

    // Tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    // End Tooltips

    // Popover
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    // End Popover

    // Toast
    const toastTrigger = document.getElementById('liveToastBtn')
    const toastLiveExample = document.getElementById('liveToast')

    if (toastTrigger) {
        const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample)
        toastTrigger.addEventListener('click', () => {
            toastBootstrap.show()
        })
    }
    // End Toast
  
    // Form Validation
    var forms = document.querySelectorAll('.form-validation');
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false);
    });
    // End Form Validation

})();

// $(document).keydown(function(e){ 
//     if(e.which === 123){ 
//        return false; 
//     } 
// });

$(document).bind("contextmenu",function(e) {
	e.preventDefault();
});

// var _z = console;
// Object.defineProperty( window, "console", {
//     get : function(){
//         if( _z._commandLineAPI ){
//         throw "Sorry, Can't execute scripts!";
//             }
//         return _z; 
//     },
//     set : function(val){
//         _z = val;
//     }
// });

// window.console.log = function() {
//     console.error('Sorry , developers tools are blocked here....');
//     window.console.log = function() {
//         return false;
//     }
// }

function showHidePass(element,dom)
{
    const input = document.getElementById(element);
    if (input.type === "password") {
        input.type = "text";

        $('.'+dom).html('<i class="fi fi-rr-eye-crossed"></i>');
    } else {
        input.type = "password";

        $('.'+dom).html('<i class="fi fi-rr-eye"></i>');
    }
}

function isJson(str)
{
    try {
        JSON.parse(str);
    } catch (e) {
        return false;
    }
    return true;
}
