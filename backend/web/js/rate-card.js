$(function() {

    if($('#ratecard-contract_type').val() != 1) $('.field-ratecard-follow_up_rate').hide();

    $('#ratecard-contract_type').change(function() { //updateRateCardTitle();
        if($('#ratecard-contract_type').val() == 1) {
            $('.field-ratecard-follow_up_rate').show();
        }else {
            $('.field-ratecard-follow_up_rate').hide();
        }
    });

    $('#provider-dropdown , #client-dropdown').change(function() {
        // hide all options where data-provider is not the selected provider
        loadRateCards();
    });
    
    // if(document.getElementById('rate-card-type')) document.getElementById('rate-card-type').addEventListener('change', updateRateCardTitle);
    if(document.getElementById('ratecard-amount')) document.getElementById('ratecard-amount').addEventListener('change', updateRateCardTitle);
    if(document.getElementById('ratecard-in_person_rate')) document.getElementById('ratecard-in_person_rate').addEventListener('change', updateRateCardTitle);
    loadRateCards();
});

function updateRateCardTitle() {
        var clientSelect = document.getElementById('rate-card-client-dropdown');
        var providerSelect = document.getElementById('rate-card-provider-dropdown');
        var typeSelect = document.getElementById('ratecard-contract_type');
        var titleInput = document.getElementById('rate-card-title-input');

        if ((clientSelect && clientSelect.selectedIndex > 0 )|| (providerSelect && providerSelect.selectedIndex > 0) ) {
            var clientName = clientSelect? clientSelect.options[clientSelect.selectedIndex].text: '';
            var providerName = providerSelect? providerSelect.options[providerSelect.selectedIndex].text: '';
            var typeName = typeSelect.options[typeSelect.selectedIndex].text;

            var abbreviatedClientName = clientName.split(' ').map(word => word.charAt(0).toUpperCase()).join('');

            if(clientName.length > 15)
                titleInput.value = providerName + " " + abbreviatedClientName+" $"+ $('#ratecard-amount').val()+ " "+ typeName+", $"+$('#ratecard-in_person_rate').val()+" In Person" ;
            else
            titleInput.value = providerName + " " + clientName+" $"+ $('#ratecard-amount').val()+ " "+ typeName+", $"+$('#ratecard-in_person_rate').val()+" In Person" ;
        }
}

function loadRateCards() { // to load rate cards for the selected provider or client on the contrat form.
        // hide all options where data-provider is not the selected provider
    if($('#provider-dropdown').val() != " "){ 
        $('#contract-provider_rate_card_id option').hide();
        $('#contract-provider_rate_card_id option[data-provider="' + $('#provider-dropdown').val() + '"]').show();
    }
    if($('#client-dropdown').val() != " "){ 
        $('#contract-client_rate_card_id option').hide();
        $('#contract-client_rate_card_id option[data-client="' + $('#client-dropdown').val() + '"]').show();
    }
}    