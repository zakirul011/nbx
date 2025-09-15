$(document).ready(function() {

    function explode(){
        $("#block-answer").addClass("").removeClass("show-block-valid show-block-error");
    }

    var timeoutHandle = window.setTimeout(function(){explode();},4000);

    $("#contact-form [type='submit']").click(function(e) {

        e.preventDefault();

        $('#valid-form').html('<span>Sending <i class="fa fa-spinner fa-pulse fa-fw"></i></span>'); // Message displayed in the submit button during the sending

        $(".block-message").addClass("").removeClass("show-block-valid show-block-error");
        
        // Get input field values of the contact form
        var user_checking   = $('input[name=checking]').val(); // Anti-spam field
        var datastring = $("#contact-form").serialize();

        var user_name       = $('input[name=name]').val();
        var user_email      = $('input[name=email-address]').val();
        var phone      = $('input[name=phone]').val();
        var job_title      = $('input[name=job_title]').val();
        var company      = $('input[name=company]').val();
        var team_size    = $( "#team_size option:selected" ).text();
        var main_reason    = $( "#main_reason option:selected" ).text();
        var privacy_checkbox      = $('#chb-3:checked').val();
        var newsletter_check      = $('#chb-1:checked').val();
        
       
        // Datadata to be sent to server
        post_data = datastring;
       
        // Ajax post data to server
        $.post(
            'php/contact-me.php', 
            datastring, function(response){  
           
            // Load json data from server and output message    
            if(response.type == 'error') {

                output = '<div class="error-message"><p class="notify-valid">'+response.text+'</p></div>';

                $('#valid-form').html('<span>Send my Message</span>'); // Message displayed in the submit button if an error has occured

                $('#block-answer').addClass('show-block-error').removeClass('show-block-valid');

                window.clearTimeout(timeoutHandle);
                timeoutHandle = window.setTimeout(function(){explode();},4000);
                $("#block-answer").html(output);
                
            } else {
           
                output = '<div class="success-message"><p class="notify-valid">'+response.text+'</p></div>';
               
                // After, all the fields are reseted
               /* $('#contact-form input').val('');
                $('#contact-form textarea').val('');
                
                $('#valid-form').html('<span>Sent!</span>'); // Message displayed in the submit button when the submission is successfull

                $('#block-answer').addClass('show-block-valid').removeClass('show-block-error');

                window.clearTimeout(timeoutHandle);
                timeoutHandle = window.setTimeout(function(){explode();},4000);

                window.setTimeout(function(){
                    $('#valid-form').html('<span>Send my Message</span>'); // Getting back to original button after successful submission
                },4000);*/
                
                 $(".responding").show();
                 $("#contact-form").hide();
                 
                //$("#block-answer").html(output);
            }
           
            

        }, 'json');

    });
   
    // Reset and hide all messages on .keyup()
    $("#contact-form input, #contact-form textarea").keyup(function() {
        $("#answer").fadeOut();
    });
});