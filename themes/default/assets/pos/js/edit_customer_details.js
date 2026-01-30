$(document).ready(function () {

    // $('#add_button').on('click', function () {
    //     var formData = {
    //         name: $('#customers_name').val(),
    //         priceGroup: $('#price_group').val(),
    //         companyName: $('#company').val(),
    //         membersCardNo: $('#ccf1').val(),
    //         customerGroup: $('#customer_group').val(),
    //         vatNo: $('#vat_no').val(),
    //         gstnNo: $('#gstn_no').val(),
    //         panNo: $('#pan_no').val(),
    //         stateCode: $('#state_code').val(),
    //         dobChild1: $('#dob_child1').val(),
    //         dobChild2: $('#dob_child2').val(),
    //         dobFather: $('#dob_father').val(),
    //         dobMother: $('#dob_mother').val(),
    //         eshopPassword: $("input[name='eshop_password']").val(),
    //         syncData: $("select[name='sync_data']").val(),
    //         phone: $('#phone').val(),
    //         email: $('#email').val(),
    //         address: $('#address').val(),
    //         country: $('#add_country').val(),
    //         stateName: $('#statename').val(),
    //         city: $('#city').val(),
    //         postalCode: $('#postal_code').val()
    //     };
    //     localStorage.setItem('formData', JSON.stringify(formData));
    //     toastr.success('Customer Details Save Successfully');
    //     setTimeout(function() {
    //         toastr.clear();  
    //     }, 3000);
    // });
    $('.disebledForm').prop('disabled', true);
    $('.add_button').click(function () {
        var buttonText = $(this).text();
        if (buttonText === 'Edit') {
            $(this).text('Save');

            $('.disebledForm').prop('disabled', false);
        } else if (buttonText === 'Save') {
            var $c = $(this).closest('.edit-customer-details');

            // Validate phone number before saving
            var phone = $c.find('.cust_phone').val();
            var country = $c.find('.country_name').val();
            var isValidPhone = true;
            var phoneErrorMessage = '';

            if (country == 'India') {
                if (phone.length != 10) {
                    isValidPhone = false;
                    phoneErrorMessage = 'Phone number must be exactly 10 digits for India';
                }
            } else if (country == 'UAE') {
                if (phone.length != 9) {
                    isValidPhone = false;
                    phoneErrorMessage = 'Phone number must be exactly 9 digits for UAE';
                }
            }

            if (!isValidPhone) {
                toastr.error(phoneErrorMessage);
                return false; // Stop form submission
            }

            $(this).text('Edit');

            // Collect all form data
            function formatDate(inputDate) {
                if (!inputDate) return ''; // Return empty if no value

                var parts = inputDate.split('/'); // Split by "/"
                if (parts.length === 3) {
                    return parts[2] + '-' + parts[1] + '-' + parts[0]; // Rearrange to YYYY-MM-DD
                }
                return inputDate; // Return original if format is incorrect
            }
            var formData = {
                id: $c.find('.customer_id').val(),
                name: $c.find('.cust_name').val(),
                phone: $c.find('.cust_phone').val(),
                email: $c.find('.cust_email').val(),
                country: $c.find('.country_name').val(),
                state: $c.find('.state_id').val(),
                postal_code: $c.find('.postal_code').val(),
                price_group_id: $c.find('.price_group').val(),
                price_group_name: $c.find('.price_group option:selected').text(),
                company: $c.find('.company').val(),
                customer_group_id: $c.find('.customer_groupId').val(),
                customer_group_name: $c.find('.customer_groupId option:selected').text(),
                vat_no: $c.find('.vat_no').val(),
                gstn_no: $c.find('.gstn_no').val(),
                pan_card: $c.find('.pan_no').val(),
                state_code: $c.find('.state_code').val(),
                password: $("input[name='eshop_password']").val(),
                is_synced: $("select[name='sync_data']").val(),
                dob: formatDate($c.find('.dob').val()),
                anniversary: formatDate($c.find('.anniversary').val()),
                address: $c.find('.address').val(),
                city: $c.find('.city_name').val(),
                award_points: $c.find('.award_points').val(),
                cf1: $c.find('.ccf1').val(),
                cf2: $c.find('.cf1').val(),
                cf3: $c.find('.cf2').val(),
                cf4: $c.find('.cf3').val(),
                cf5: $c.find('.cf4').val(),
                cf6: $c.find('.cf5').val(),
            };
            localStorage.setItem('formData', JSON.stringify(formData));
            console.log("formData.........");
            console.log(formData);
            updateData(formData);
            $('.disebledForm').prop('disabled', true);
            setTimeout(function () {
                toastr.clear();
            }, 3000);
        }
    });

    $('.final-submit-btn').click(function (e) {
        e.preventDefault();
        var formData = JSON.parse(localStorage.getItem('formData')) || [];
        var formData = JSON.stringify(formData);
        $('#profile_details').val(formData);
        $('#submitForm').submit();
    });

});

$('#payment').click(function () {
    $('#showDivButton1').trigger('click');
    var getname = $('#customer_name').val();
    var phoneNumber = (getname).match(/\((\d+)\)/)[1];
    $.ajax({
        url: site.base_url + "customers/getCustomerDetails",
        type: "POST",
        data: { 'phone': phoneNumber },
        dataType: "json",
        success: function (response) {
            retrieveFormData(response);
        },
        error: function () {
            alert("Error occurred while fetching data!");
        }
    });
});

function retrieveFormData(formData) {
    var cust_grp_id = 0;
    // fetch customer group
    $.ajax({
        url: site.base_url + "pos/getCompanyDetails",
        type: "POST",
        data: { customer_id: formData.id },
        dataType: "json",
        success: function (response) {

            cust_grp_id = response.customer_group_id;
            $(".customer_groupId").val(response.customer_group_id).change();
            if (formData) {
                var formattedCountry = '';
                if (response.country) {
                    formattedCountry = response.country.charAt(0).toUpperCase() + response.country.slice(1).toLowerCase();
                }
                var formattedState = '';
                if (response.state) {
                    formattedState = response.state.charAt(0).toUpperCase() + response.state.slice(1).toLowerCase();
                }
                let stateVal = response.state ? (response.state == "other" ? "" : response.state) : "";                
                customer_id = formData.id || ''; // Assign to global variable
                $('.customer_id').val(customer_id);
                // $('.country_name').val(response.country || '').trigger('change'); // Default to empty string if not defined
                // $('.country_name').val(formattedCountry).trigger('change');
                $('.country_name').val(response.country ? response.country : '');
                // $('.state_id').val(response.state).trigger('change');
                $('.state_id').val(stateVal);
                // $('.state_id').val(formData.state ? formData.state : '').trigger('change');
                $('.state_code').val(formData.state_code || ''); // 'state_code' in the response
                $('.city_name').val(formData.city || ''); // 'city' in the response
                $('.postal_code').val(formData.postal_code || ''); // 'postal_code' in the response



                function formatDate(dateStr) {
                    if (!dateStr) return ''; // Return empty string if no date
                    if (dateStr === "0000-00-00" || dateStr.trim() === "") {
                        dateStr = ""; // Set it to blank
                    }
                    let parts = dateStr.trim().split('-'); // Trim and split by '-'

                    if (parts.length === 3) {
                        let formattedDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
                        // console.log("Formatted Date:", formattedDate); // Debugging
                        return formattedDate;
                    }

                    return dateStr; // Return original if not in expected format
                }

                var dob_date = (formatDate(formData.dob));
                $('.dob').val(dob_date);
                $('.anniversary').val(formatDate(formData.anniversary || ''));

                $('#dob_child1').val(formData.dob_child1 || ''); // 'dob_child1' in the response
                $('#dob_child2').val(formData.dob_child2 || ''); // 'dob_child2' in the response
                $('#dob_father').val(formData.dob_father || ''); // 'dob_father' in the response
                $('#dob_mother').val(formData.dob_mother || ''); // 'dob_mother' in the response
                $('.ccf1').val(formData.cf1 || '');
                $('.cf1').val(formData.cf2 || '');
                $('.cf2').val(formData.cf3 || '');
                $('.cf3').val(formData.cf4 || '');
                $('.cf4').val(formData.cf5 || '');
                $('.cf5').val(formData.cf6 || '');
                // $('#country').val(formData.country || '');        
                $('.address').val(formData.address || '');
                $('.price_group').val(formData.price_group_id || '').trigger("change");
                $('#award_points').val(formData.award_points || '');
                $('#group_name').val(formData.group_name || '');
                $('.vat_no').val(formData.vat_no || '');
                $('.pan_no').val(formData.pan_card || '');
                // Add additional fields as needed
                $('.company').val(formData.company || ''); // 'company' in the response
                $('.cust_phone').val(formData.phone || ''); // 'phone' in the response
                $('.cust_email').val(formData.email || ''); // 'email' in the response
                $('.cust_name').val(formData.name || ''); // 'name' in the response
                $('.gstn_no').val(formData.gstn_no || ''); // 'gstn_no' in the response
                $('#logo').val(formData.logo || ''); // 'logo' in the response (if needed)

                if ($('.country_name').find('option:selected').data('haspostalcode') == '1') {
                    $('.zipcode_tr').show();
                    // $('.postal_code').val('');
                } else {
                    $('.zipcode_tr').hide();
                    $('.postal_code').val('000000');
                }

                let countryVal = $('.country_name').val();
                if (countryVal == 'India') {
                    $('.vat').hide();
                    $('.gstn').show();
                } else if (countryVal == "UAE") {
                    $('.vat').show();
                    $('.gstn').hide();
                }
            } else {
                console.log('No form data found');
            }

        },
        error: function () {
            alert("Error occurred while fetching data!");
        }
    });





}
function updateData(formData) {

    $.ajax({
        type: 'ajax',
        dataType: 'json',
        method: 'post',
        url: site.base_url + "customers/save_customer",
        data: {
            'formData': formData
        },
        success: function (response) {
            // console.log(response);
            // exit;
            if (response.status) {
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function () {
            toastr.error("Something went wrong!");
        }
    });
}

///////// This function create for list customer screen edit action 
function customer_details(phone) {
    var phoneNumber = phone;
    $.ajax({
        url: site.base_url + "customers/getCustomerDetails",
        type: "POST",
        data: { 'phone': phoneNumber },
        dataType: "json",
        success: function (response) {
            console.log(response);
            retrieveFormData(response);
        },
        error: function () {
            alert("Error occurred while fetching data!");
        }
    });
}
$('#').click(function () {
    $('#showDivButton1').trigger('click');

});