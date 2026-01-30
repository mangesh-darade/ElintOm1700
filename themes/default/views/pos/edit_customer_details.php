<style>
.editsty {
    background-color: transparent !important;
    color: #007bff !important;
    border: 1px solid #007bff !important;
    padding: 4px 29px !important;
    font-size: 13px !important;
    border-radius: 3px !important;
    margin-top: -1rem;
    margin-left: -1em;
}

.editsty:hover {
    background-color: #007bff !important;
    color: white !important;
}

.panel {
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    padding: 15px;
}

.panel-heading {
    font-weight: bold;
    font-size: 16px;
    border-left: 4px solid #007bff;
    padding: 10px;
    background-color: #fff;
    border-radius: 8px 8px 0 0;
}

.panel-default>.panel-heading {
    color: #333;
    background-color: #f5f5f5;
    border-color: #009DFF;
}

/* .table {
        width: 100%;
        margin-bottom: 0;
    }

    .table td {
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    .table td:first-child {
        font-weight: bold;
        width: 35%;
    } */

.table input,
.table select {
    width: 100%;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 6px;
}
span#select2-chosen-6,
span#select2-chosen-7,
span#select2-chosen-8,
span#select2-chosen-9 {
    text-align: left;
}

</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="container edit-customer-details">
    <!-- Edit Button -->
    <div class="modal-header">
        <button type="button" id="add_button" class="btn btn-primary add_button editsty">Edit</button>
    </div>

    <div class="row">
        <!-- left Column: Personal Information -->
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading"><strong>Basic Information</strong></div>
                <div class="panel-body">
                    <table class="table">
                        <input type="hidden" id="customer_id" class="customer_id" name="customer_id">

                        <tr>
                            <td><strong>Customer Name*</strong></td>
                            <td>
                                <?php echo form_input('name', '', 'class="form-control disebledForm tip cust_name" id="cust_name" autocomplete="name" onkeypress="return onlyAlphabets1(event,this);" '); ?>
                                <span id="error2" style="color:#a94442;font-size:10px; display: none">please enter
                                    alphabets only</span>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Phone *</strong></td>
                            <td>
                                <input type="tel" name="phone" class="form-control disebledForm tip cust_phone" required="required"
                                       id="cust_phone" autocomplete="tel" onkeypress="return IsNumeric(event, this)">
                                <span id="error" style="color:#a94442; display: none;font-size:11px;">please enter
                                    numbers only</span>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Email</strong></td>
                            <td>
                                <input type="email" name="email" class="form-control disebledForm cust_email" id="cust_email" autocomplete="email"
                                       pattern="^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$"
                                       title="Enter a valid email like name@example.com">
                                <span id="cust_email-errorss" class="cust_email-errorss"
                                      style="color:#a94442; font-size:12px; text-align:left; display:none; margin-top: 4px;">Please enter a valid email address</span>
                                <span id="cust_email-exists" class="cust_email-exists"
                                      style="color:#a94442; font-size:12px; display:none; margin-top:4px;">This email already exists</span>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>DOB</strong></td>
                            <td>
                                <?php echo form_input('dob', '', 'type="text" class="form-control disebledForm input-tip date dob" id="dob" autocomplete="bday" placeholder="YYYY-MM-DD" pattern="(19|20)\d{2}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])" maxlength="10" title="Enter a valid date in YYYY-MM-DD format (Year must be between 1900-2099)" required'); ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Anniversary</strong></td>
                            <td>
                                <?php echo form_input('anniversary', '', 'type="text" class="form-control disebledForm input-tip date anniversary" id="anniversary" autocomplete="off" placeholder="YYYY-MM-DD" pattern="(19|20)\d{2}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])" maxlength="10" title="Enter a valid date in YYYY-MM-DD format (Year must be between 1900-2099)" required'); ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Address</strong></td>
                            <td>
                                <?php echo form_input('address', '', 'class="form-control disebledForm address" id="address" autocomplete="street-address"'); ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Country</strong></td>
                            <td>
                                <select name="country" id="country_name" class="form-control country_name disebledForm " autocomplete="country">
                                    <option value="">Select Country</option>
                                    <?php foreach ($country as $country_val) { ?>
                                        <option value="<?= $country_val->name ?>">
                                            <?= $country_val->name ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>State</strong></td>
                            <td>
                                <script>
                                    var states = <?= json_encode($states) ?>;
                                    console.log(states);
                                </script>

                                <select name="state" class="form-control state_id disebledForm" id="state_id">
                                    <option value="">Select state</option>
                                    <?php foreach ($states as $state) { ?>
                                        <option value="<?= $state->name ?>">
                                            <?= $state->name . '~' . $state->code ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>State Code</strong></td>
                            <td>
                                <input type="text" name="state_code" value="<?= $biller->state_code ?>" id="state_code"
                                       class="form-control state_code disebledForm" readonly>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>City</strong></td>
                            <td>
                                <input type="text" name="city" id="city_name" class="form-control city_name disebledForm" autocomplete="address-level2">
                            </td>
                        </tr>

                        <tr class="zipcode_tr">
                            <td><strong>Zip Code</strong></td>
                            <td>
                                <input type="text" name="postal_code" id="postal_code"
                                       class="form-control disebledForm postal_code" pattern="\d{6}" autocomplete="postal-code">
                                <span id="postal_code-errorss" class="postal_code-errorss"
                                      style="color:#a94442; font-size:12px; text-align:left; display:none; margin-top:4px;">
                                    Please enter a valid Zip number
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <!-- Right Column: Details -->
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading"><strong>Others Details</strong></div>
                <div class="panel-body">
                    <table class="table">
                        <tr>
                            <td><strong>Price Group</strong></td>
                            <td>
                                <select name="price_group_id" class="form-control price_group disebledForm" id="price_group">
                                    <option></option>
                                    <?php foreach ($price_groups as $group) { ?>
                                    <option value="<?= $group->id ?>"
                                        <?= ($group->id == $customer->price_group_id) ? 'selected' : '' ?>>
                                        <?= $group->name ?>
                                    </option>
                                    <?php } ?>
                                </select>
                                <!-- <?php echo form_input('price_group', '', 'class="form-control disebledForm tip" id="price_group"'); ?> -->
                            </td>
                        <tr>
                            <td><strong>Company Name</strong></td>
                            <td><?php echo form_input('company', '', 'class="form-control company disebledForm tip" id="company"'); ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Members Card No</strong></td>
                            <td>
                                <?php echo form_input('ccf1', '', 'class="form-control ccf1 disebledForm tip" id="ccf1"'); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Customer Group </strong></td>
                            <td>

                            <select name="customer_group_id" class="form-control customer_groupId disebledForm" id="customer_groupId">
                                <option value="">Select Price Group</option>
                                <?php foreach ($customer_groups as $group) { ?>
                                    <option value="<?= $group->id ?>">
                                        <?= $group->name ?>
                                    </option>
                                <?php } ?>
                            </select>
                           

                                <!-- <?php echo form_input('customer_group', '', 'class="form-control disebledForm tip" id="customer_group"'); ?> -->
                            </td>
                        </tr>
                        <tr class="vat">
                            <td><strong>VAT/TIN #</strong></td>
                            <td>
                                <?php echo form_input('vat_no', '', 'class="form-control vat_no disebledForm tip" id="vat_no" pattern="[0-9A-Za-z]{8,15}"'); ?>
                                <div id="vat_no-errorss" class ="vat_no-errorss" style="color:#a94442; font-size:12px; text-align:left; display: none; margin-top: 5px;">
                                    Please enter a valid VAT/TIN number (8-15 alphanumeric characters)
                                </div>
                            </td>
                        </tr>
                        <tr class="gstn">
                            <td><strong>GSTIN (GST #)</strong></td>
                            <td>
                                <?php echo form_input('gstn_no', '', 'class="form-control gstn_no disebledForm tip" id="gstn_no" pattern="[0-9A-Z]{15}"'); ?>
                                <div id="gstn_no-errorss" class ="gstn_no-errorss" style="color:#a94442; font-size:12px; text-align:left; display: none; margin-top: 5px;">
                                    Please enter a valid GSTIN number (15 alphanumeric characters)
                                </div>
                            </td>
                        </tr>



                        <tr>
                            <td><strong>PAN #</strong></td>
                            <td>
                                <?php echo form_input('pan_no', '', 'class="form-control pan_no disebledForm tip" id="pan_no" pattern="[A-Z]{5}\d{4}[A-Z]{1}"'); ?>
                                <!-- <div id="pan_no-errorss" class ="pan_no-errorss" style="color:#a94442; font-size:12px; text-align:left; display: none; margin-top: 5px;">
                                    Please enter a valid PAN number
                                </div> -->
                            </td>
                        </tr>
                        <tr class="award-point">
                            <td><strong><?= lang('Award_points'); ?></strong></td>
                            <td>
                                <?php echo form_input('award_points','', 'class="form-control award_points tip disebledForm" id="award_points"readonly'); ?>
                            </td>
                        </tr>


                        <tr>
                            <td><strong><?php echo (!empty($custome_fields->cf1) ? lang($custome_fields->cf1, 'ccf1') : lang('Members Card No', 'ccf1')) ?></strong></td>
                            <td>
                                <?php
                                if ($custome_fields->cf1_input_type == 'list_box' && $custome_fields->cf1_input_options != '') {
                                    echo form_dropdown('cf1', json_decode($custome_fields->cf1_input_options, TRUE), $customer->cf1, 'class="form-control tip cf1" id="cf1"' . ((strpos($custome_fields->cf1, '*')) ? ' required="required" ' : ''));
                                } else {
                                    echo form_input('cf1', $customer->cf1, 'class="form-control disebledForm cf1" id="cf1"' . ((strpos($custome_fields->cf1, '*')) ? ' required="required" ' : ''));
                                }
                                
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong><?php echo (!empty($custome_fields->cf2) ? lang($custome_fields->cf2, 'ccf2') : lang('ccf2', 'ccf2')) ?></strong></td>
                            <td>
                                <?php
                                if ($custome_fields->cf2_input_type == 'list_box' && $custome_fields->cf2_input_options != '') {
                                    echo form_dropdown('cf2', json_decode($custome_fields->cf2_input_options, TRUE), $customer->cf2, 'class="form-control tip cf2" id="cf2"' . ((strpos($custome_fields->cf2, '*')) ? ' required="required" ' : ''));
                                } else {
                                    echo form_input('cf2', $customer->cf2, 'class="form-control disebledForm cf2" id="cf2"' . ((strpos($custome_fields->cf2, '*')) ? ' required="required" ' : ''));
                                }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong><?php echo (!empty($custome_fields->cf3) ? lang($custome_fields->cf3, 'ccf3') : lang('ccf3', 'ccf3')) ?></strong></td>
                            <td>
                                <?php
                                if ($custome_fields->cf3_input_type == 'list_box' && $custome_fields->cf3_input_options != '') {
                                    echo form_dropdown('cf3', json_decode($custome_fields->cf3_input_options, TRUE), $customer->cf3, 'class="form-control tip cf3" id="cf3"' . ((strpos($custome_fields->cf3, '*')) ? ' required="required" ' : ''));
                                } else {
                                    echo form_input('cf3', $customer->cf3, 'class="form-control disebledForm cf3" id="cf3"' . ((strpos($custome_fields->cf3, '*')) ? ' required="required" ' : ''));
                                }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong><?php echo (!empty($custome_fields->cf4) ? lang($custome_fields->cf4, 'ccf4') : lang('ccf4', 'ccf4')) ?></strong></td>
                            <td>
                                <?php
                                if ($custome_fields->cf4_input_type == 'list_box' && $custome_fields->cf4_input_options != '') {
                                    echo form_dropdown('cf4', json_decode($custome_fields->cf4_input_options, TRUE), $customer->cf4, 'class="form-control tip cf4" id="cf4"' . ((strpos($custome_fields->cf4, '*')) ? ' required="required" ' : ''));
                                } else {
                                    echo form_input('cf4', $customer->cf4, 'class="form-control disebledForm cf4" id="cf4"' . ((strpos($custome_fields->cf4, '*')) ? ' required="required" ' : ''));
                                }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong><?php echo (!empty($custome_fields->cf5) ? lang($custome_fields->cf5, 'ccf5') : lang('ccf5', 'ccf5')) ?></strong></td>
                            <td>
                                <?php
                                if ($custome_fields->cf5_input_type == 'list_box' && $custome_fields->cf5_input_options != '') {
                                    echo form_dropdown('cf5', json_decode($custome_fields->cf5_input_options, TRUE), $customer->cf5, 'class="form-control tip cf5" id="cf5"' . ((strpos($custome_fields->cf5, '*')) ? ' required="required" ' : ''));
                                } else {
                                    echo form_input('cf5', $customer->cf5, 'class="form-control disebledForm cf5" id="cf5"' . ((strpos($custome_fields->cf5, '*')) ? ' required="required" ' : ''));
                                }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong><?php echo (!empty($custome_fields->cf6) ? lang($custome_fields->cf6, 'ccf6') : lang('ccf6', 'ccf6')) ?></strong></td>
                            <td>
                                <?php
                                if ($custome_fields->cf6_input_type == 'list_box' && $custome_fields->cf6_input_options != '') {
                                    echo form_dropdown('cf6', json_decode($custome_fields->cf6_input_options, TRUE), $customer->cf6, 'class="form-control tip cf6" id="cf6"' . ((strpos($custome_fields->cf6, '*')) ? ' required="required" ' : ''));
                                } else {
                                    echo form_input('cf6', $customer->cf6, 'class="form-control disebledForm cf6" id="cf6"' . ((strpos($custome_fields->cf6, '*')) ? ' required="required" ' : ''));
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- <tr>
                            <td><strong>Older Child's Birthday</strong></td>
                            <td><?php echo form_input('dob_child1', '', 'class="form-control disebledForm input-tip date" id="dob_child1"'); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Younger Child's Birthday</strong></td>
                            <td><?php echo form_input('dob_child2', '', 'class="form-control disebledForm input-tip date" id="dob_child2"'); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Father's Birthday</strong></td>
                            <td><?php echo form_input('dob_father', '', 'class="form-control disebledForm input-tip date" id="dob_father"'); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Mother's Birthday</strong></td>
                            <td><?php echo form_input('dob_mother', '', 'class="form-control disebledForm input-tip date" id="dob_mother"'); ?>
                            </td>
                        </tr> -->
                        <tr class="hidden-rows">
                            <td><strong>Private Key</strong></td>
                            <td>---</td>
                        </tr>
                        <tr class="hidden-rows">
                            <td><strong>Reset E-shop Password</strong></td>
                            <td>
                                <input type="password" name="eshop_password" class="form-control disebledForm"
                                    placeholder="Leave blank if you don't want to reset">
                            </td>
                        </tr>
                        <tr class="hidden-rows">
                            <td><strong>Sync Data</strong></td>
                            <td>
                                <select name="sync_data" class="form-control disebledForm">
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('.hidden-rows').hide();
});
</script>
<script>
$(document).on('input', function () {
    validateFields(); // Call validation function on input
});

$('#paymentModal').on('shown.bs.modal', function () {
    validateFields(); // Validate when the modal opens
});

function validateFields() {
    let isValid = true;

    // Specify the field selectors and their corresponding error message selectors
    const fields = [
        { field: '.postal_code', error: '.postal_code-errorss' },
        { field: '.cust_email', error: '.cust_email-errorss' },
        // { field: '.pan_no', error: '.pan_no-errorss' },
        { field: '.vat_no', error: '.vat_no-errorss' },
        { field: '.gstn_no', error: '.gstn_no-errorss' },
    ];

    fields.forEach(function (cfg) {
        const $field = $(cfg.field);
        const $errorSpan = $(cfg.error);

        if ($field.length && !$field[0].checkValidity()) {
            $errorSpan.show();
            isValid = false;
        } else {
            $errorSpan.hide();
        }
    });

    // Enable/disable the save button based on form validity
    $('.add_button').prop('disabled', !isValid);
}


// function getStates(countryId) {
//         $.ajax({
//             type: 'GET',
//             dataType: 'json',
//             url: '<?= base_url('customers/getstates') ?>', 
//             data: { 'country': countryId },
//             success: function(response) {
//                 // console.log('response');
//                 // console.log(response);
//                 // console.log('response');

//                 if (response.status == 'success') {
//                     var stateOptions = '<option value="">Select State</option>';
//                     $.each(response.data, function(index, state) {
//                         stateOptions += `<option value="${state.id}">${state.name}</option>`;
//                     });
//                     $("#state").html(stateOptions);
//                 } else {
//                     $("#state").html('<option value="">Select State</option>');
//                 }
//             }
//         });
//     }
    function getStates(countryId) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: '<?= base_url('customers/getstatesCrm') ?>',
            data: {'country': countryId},
            success: function (response) {
            // Always update dropdown
            $('.state_id').html(response.data);
                if (response.status === 'success') {
                    $('.state_id').html(response.data);
                    // Auto-select previously selected state (if exists)
                    // let selectedState = $('#selected_state').val();
                    // if (selectedState) {
                    //     $('.state_id').val(selectedState).trigger('change');
                    // }
                } else {
                    // $('.state_id').html(response.data);
                    console.error('Error fetching states for selecetd country');
                }
                $('.state_id').val('');
            }
        });
    }

        $('.country_name').on('change', function() {
            var countryId = $(this).val();
            // console.log('country',countryId )
            if($(this).find('option:selected').data('haspostalcode') == '1'){
                $('.zipcode_tr').show();
                $('.postal_code').val('');
            }else{
                $('.zipcode_tr').hide();
                $('.postal_code').val('000000');
            }
            
            if(countryId == 'India') {
                $('.vat').hide();
                $('.gstn').show();
            }else if(countryId == "UAE"){
                $('.vat').show();
                $('.gstn').hide();
            }
            getStates(countryId);
        });


    $('.state_id').on('change', function() {
        var selectedValue = $(this).find('option:selected').text(); 
        var selectedState = selectedValue;
        set_state(selectedState);
        
    });
    // });
    function set_state(state) {
        if (state == 'other' || state == '') {

            $('#state_code').attr('readonly', false);
            $('.state_id').attr('readonly', false);

            $('#state_code').val('');
            // $('.state_id').val('');
        } else {
            let str = state;
            const myArr = str.split('~');

            $('#state_code').val(myArr[1]);
            $('#state_code').attr('readonly', true);
            // $('#state').attr('readonly', true);
        }
    }
    $('#pan_no').on('input', function () {
        $(this).val($(this).val().toUpperCase());
    });
    $(document).on('input', '#gstn_no', function() {
    $(this).val($(this).val().toUpperCase()); // Converts input to uppercase
});

</script>
<script>
    $(".cust_email").focusout(function () {
        var $this = $(this);
        var email = $this.val().trim();

        if (email === '') { // empty allowed; hide errors and skip
            $(".cust_email-errorss").hide();
            $(".cust_email-exists").hide();
            return;
        }

        // Validate format before AJAX uniqueness check
        var emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
        if (!emailPattern.test(email)) {
            $(".cust_email-errorss").show();
            $(".cust_email-exists").hide();
            $(".add_button").prop('disabled', true);
            return;
        } else {
            $(".cust_email-errorss").hide();
        }

        $.ajax({
            type: "get",
            url: '<?php echo base_url(); ?>customers/getEmail',
            data: {emailid: email},
            success: function (response) {
                if (response == 0) {
                    $(".cust_email-exists").show();
                    $(".add_button").prop('disabled', true);
                } else {
                    $(".cust_email-exists").hide();
                    validateFields(); // re-evaluate overall validity
                }
            },
        });
    });

    $('#price_group').select2({
  placeholder: 'Select Price Group',
  allowClear: true
});

</script>
<script>
$("#name").on("input", function () {
    let value = $(this).val();

    // Allow alphabets and spaces only
    let cleaned = value.replace(/[^A-Za-z ]/g, '');

    // Prevent multiple spaces
    cleaned = cleaned.replace(/\s+/g, ' ');

    // Remove space at start
    cleaned = cleaned.trimStart();

    $(this).val(cleaned);
});
$('.cust_phone').on('input', function () {

    let country = $('.country_name').val();
    let val = $(this).val();

    // Allow only digits
    val = val.replace(/\D/g, '');

    // Max lengths
    if (country === "India") {
        val = val.substring(0, 10);
    }
    if (country === "UAE") {
        val = val.substring(0, 9);
    }

    // Prevent starting with 0
    if (val.startsWith('0')) {
        $("#error").text("Phone number cannot start with 0").show();
        val = val.replace(/^0+/, "");  // remove leading zeros
    } else {
        $("#error").hide();
    }

    $(this).val(val);
});


/* -----------------------------------
   ALLOW ONLY DIGITS, +, SPACE
----------------------------------- */
function IsNumeric(evt) {
    var charCode = evt.which ? evt.which : evt.keyCode;

    // Allow digits only
    if (charCode >= 48 && charCode <= 57) return true;

    return false;
}

$(document).ready(function () {

    function validateDOB() {
        let dob = $('#dob').val().trim();

        if (!dob) return;

        // Convert DD/MM/YYYY → YYYY-MM-DD if needed
        if (dob.includes('/')) {
            let parts = dob.split('/');
            if (parts.length === 3) {
                dob = `${parts[2]}-${parts[1]}-${parts[0]}`;
            }
        }

        let today = new Date().toISOString().split('T')[0];

        if (dob > today) {
            toastr.error("Future date is not allowed for Date of Birth");
            $('#dob').val('');
        }
    }

    // Validate DOB on input, change, and focusout
    $('#dob').on('change input focusout', function () {
        validateDOB();
    });

});
</script>

