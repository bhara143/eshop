$(document).ready(function(){
 
    $('.paypal_btn').click(function(e){
        e.preventDefault();
       var  firstname=$('.firstname').val();
       var  lastname=$('.lastname').val();
       var   email=$('.email').val();
       var   phone=$('.phone').val();
       var   address1=$('.address1').val();
       var   address2=$('.address2').val();
       var   city=$('.city').val();
       var   state=$('.state').val();
       var  country=$('.county').val();
       var  pincode=$('.pincode').val();

       if(!firstname)
       {

          fname_error="first Name is required";
          $('#fname_error').html('');
          $('#fname_error').html(fname_error);
       }else 
       {
          
            fname_error="";
            $('#fname_error').html('');  
       }
       if(!lastname)
       {
          
        lname_error="Last Name is required";
        $('#lname_error').html('');
        $('#lname_error').html(lname_error);
       }
       else 
       {
        lname_error="";
        $('#lname_error').html('');
       }
       if(!email)
       {
           email_error="Email is required";
           $('#email_error').html('');
           $('#email_error').html(lname_error);
       }else 
       {
          
           email_error="";
            $('#email_error').html('');
       }

      if(!phone)
       {
        
         phone_error="Phone is reqired";
         $('#phone_error').html('');
         $('#phone_error').html(phone_error);
        }
        else 
        {
           phone_error="";
           $('#email_error').html('');
        }

        if(!address1)
        {

            add1_error="Address is required";
            $('#add1_error').html('');
            $('#add1_error').html(add1_error);
        }else 
        {
            add1_error="";
            $('#add1_error').html(add1_error);
              
        }
        if(!address2)
        {
             add2_error="Address is required";
             $('#add2_error').html('');
             $('#add2_error').html(add2_error);
        }
        else 
        {
              add2_error="Address is required";
              $('add2_error').html('');
        }

         if(!city)
         {

            city_error="City is required";
            $('#city_error').html('');
            $('#city_error').html(city_error);
         }
         else 
         {
              
            city_error="City is required";
              $('#city_error').html('');
         }

         if(!state)
         {

            state_error="State is required";
            $('#state_error').html('');
            $('#state_error').html(state_error);
         }
         else
         {
            state_error="";
            $('#state_error').html('');
         }

         if(!country)
         {

            country_error="Country is required";
            $('#country_error').html('');
            $('#country_error').html(country_error);
          }else 
          {

            country_error="";
            $('#country_error').html('');
          }

          if(!pincode)
          {
 
            pincode_error="Pincode is required";
             $('#pincode_error').html('');
             $('#pincode_error').html(pincode_error);
           }else 
           {
 
            pincode_error="";
             $('#pincode_error').html('');
           }

           if(firstname!=''|| lname_error!=''|| email_error!='' || phone_error!='' || add1_error!='' || add2_error!=''
           || city_error!='' || state_error!='' ||  country_error!='' || pincode_error!='')
            {

                return false;

            }else
            {


            }
                 
       
    });
});