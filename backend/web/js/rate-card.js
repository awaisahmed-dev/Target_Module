$(function() {

    $('.field-ratecard-follow_up_rate').hide();

    $('#ratecard-contract_type').change(function() {
        if($('#ratecard-contract_type').val() == 1) {
            $('.field-ratecard-follow_up_rate').show();
        }else {
            $('.field-ratecard-follow_up_rate').hide();
        }
    });
});