$(function() {
    
        
    /** Print */
    var cdate ;

    
    var currentdate = new Date(); 
    var datetime = "Now: " + currentdate.getDate() + "/"
                + (currentdate.getMonth()+1)  + "/" 
                + currentdate.getFullYear() + " @ "  
                + currentdate.getHours() + ":"  
                + currentdate.getMinutes() + ":" 
                + currentdate.getSeconds();

    cdate = currentdate.getDate() + "-"
                + (currentdate.getMonth()+1)  + "-" 
                + currentdate.getFullYear();
        
    $('#grid-print, .grid-print').on('click', function(e){
     
     event.preventDefault();
//   $('table').attr('border','1');
   var grid = $(this).attr('data');
   
   var gridData = $.parseJSON(grid);
   
   var printType = gridData.printType;
   var gridName = gridData.grid_name;
   var mainTitle = gridData.main_title;
   var logoImage = gridData.logo_image;
   var thisMonth = gridData._month;
   var thisYear = gridData._year;
   var subTitle = gridData.sub_title;
   var subTitleFloat = gridData.sub_title_float;
   var selectedSection, monthSelected ; var tblPadding = gridData.tblPadding;
   if( typeof($('.section_id')) !="undefined" && $('.section_id option:selected').text()!= "Section" && $('.section_id option:selected').text()!= ""){ 
        monthSelected = $('tr:nth-child(1) td:nth-child(10)').html();
        selectedSection = " of Class "+$('.section_id option:selected').text()+  ", Month: "+monthSelected;
      
        }else{selectedSection = "";}
   
   if($('.print_title_option').val()!= "" && $('.print_title_option').val()!= undefined )  subTitle = $('.print_title_option').val();
   var gridColToHide = gridData.hide_col.split("," );
   
   console.log( );
   
  $('.pagination').hide();  
  $('#'+gridName+'-filters').hide();
  $('.non-print').hide();
  $('.print-only').show();
  if(printType == "client-print"){ $('.client-non-print').hide();
    clientName = gridData.client._name;
    clientPhone = gridData.client._phone;
    clientAddress = gridData.client._address;
  }
  if(printType == "provider-print"){ $('.provider-non-print').hide(); 
    providerName = gridData.provider._name;
    providerDBA = gridData.provider._dba;
    providerPhone = gridData.provider._phone;
    providerAddress = gridData.provider._address;
    }
//   $('table tr td:nth-child(9), th:nth-child(9)').hide()// gr

   $.each(gridColToHide, function(index, val){
       console.log("index"+index+ "value"+val)
       $('table tr td:nth-child('+val+'), th:nth-child('+val+')').hide()
   }) 
//   $('table tr td:nth-child(7), th:nth-child(7)').hide()

//   $('table tr td:nth-child(3), th:nth-child(3)').hide()
    if(gridData.hide_last != 0){
    $('table tr td:last-child').hide()
    $('table tr th:last-child').hide()
   }
   if(subTitleFloat == null || subTitleFloat == "")
       subTitleFloat = "float:left";
   
   if(tblPadding == null || tblPadding == "")
       tblPadding = "1px";

  var divToPrint=document.getElementById(gridName);

  var newWin=window.open('','Print-Window');
  
  

  newWin.document.open();
  var stylesheet = '<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">'
//         +ifbootstrap(gridData)
         +'<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"> '  
         +'<style type="text/css"> @media all { body{font-family: Source Sans Pro,Helvetica Neue ,Helvetica,Arial,sans-serif;'
         +' } table, th, td{ font-size: 12px; border-collapse:collapse;          border: 2px solid black;  padding:'+tblPadding+';'
          +'text-align:left;        } a {text-decoration:none; color:black}}  </style>';
// var divHead = '<div style="width:11in">'

 var divHead = '<div >';//+'<img src="/img/'+logoImage+'.png" alt="LOGO"  width="120pt" align="center" style="padding:0 15px;" >'
            divHead='<div style ="font-size:25px; font-weight:bold;text-align: center;" >'+mainTitle+' </div></div>';

//   divHead+='<div style="'+subTitleFloat+'; margin:10px"><span style="text-align:left; float:'+subTitleFloat+'; font-size:22px;"><span>'+subTitle +" "+selectedSection
//           +',</span> <span style="font-size:14px;">Date:'+cdate+'</span></span>'
//             +'</div></div>';
  
           
        if(printType == "client-print" && clientName != null){
            divHead+='<h2>Confidential Service Invoice </h2>';     
            divHead+='<div style="margin:2px 15px;"><span style="text-align:left; font-size:22px;">'+ 
            '<span style="font-size:14px;">Client:'+clientName+'</span>,  </span>'
                        +'</div>';
            divHead+='<div style="margin:2px 15px;"><span style="text-align:left; font-size:22px;">'+ 
            '<span style="font-size:14px;">Client Phone:'+clientPhone+'</span>, <span style="font-size:14px;">Client Address:'+clientAddress+'</span></span>'
                        +'</div>';
        }
        if(printType == "provider-print" && providerName != null){
            divHead+='<h2>Confidential Service Invoice </h2>';     
            divHead+='<div style="margin:2px 15px;"><span style="font-size:14px;">Provider:'+providerName+'</span></div>';
            divHead+='<div style="margin:2px 15px;"><span style="font-size:14px;">DBA:'+providerDBA+'</span></div>';
            divHead+='<div style="margin:2px 15px;"><span style="font-size:14px;">Provider Phone:'+providerPhone+'</span>,</div>';
            divHead+='<div style="margin:2px 15px;"><span style="font-size:14px;">Provider Address:'+providerAddress+'</span></div>';
            divHead+='<div style="margin:2px 15px;"><span style="font-size:14px;">Month:'+thisMonth+'</span>, <span style="font-size:14px;">Year:'+thisYear+'</span>'
                        +'</div>';
            divHead+='<div style="margin:2px 15px;"> <span style="font-size:14px;">Date:'+cdate+'</span></div>';
        }
        // divHead+='<div style="margin:2px 15px;">'
    // console.log('<html><head>'+stylesheet+'</head><body>'+divHead+"<div style='float:left'>"+divToPrint.innerHTML+'</div></body></html>');
  newWin.document.write('<html><head>'+stylesheet+'</head><body>'+divHead+"<div style='float:left'>"+divToPrint.innerHTML+'</div></body></html>');

//  newWin.document.print();
  newWin.print();

//   setTimeout(function(){newWin.close(); $('.pagination').show(); $('.non-print').show(); $('table tr td:last-child').show()
//    $('table tr th:last-child').show();  $('#student-grid-filters').show();  },8500);
   
    })
   
  $('.duration-calculator').click(function(e){
      e.preventDefault();
      console.log('Lets Calculate');
      if($(this).hasClass('increase')) {
        
        if($("#time-entry-minutes").val() >= 45) {
            document.getElementById("time-entry-hours").stepUp(1);
            $("#time-entry-minutes").val('00'); 
        }else{
            document.getElementById("time-entry-minutes").stepUp(1);
            
        }
        
      }
      if($(this).hasClass('decrease')) {
        if($("#time-entry-minutes").val() == 0 && $("#time-entry-hours").val() > 1) {
            document.getElementById("time-entry-hours").stepDown(1); 
             $("#time-entry-minutes").val(45);
        }else{
            document.getElementById("time-entry-minutes").stepDown(1);
           
        }
      }
      $("#timeentry-duration").val(parseInt($("#time-entry-hours").val())+parseInt($("#time-entry-minutes").val())/60);
      
      var sHours = parseInt($("#time-entry-hours").val())+parseInt($("#time-entry-minutes").val())/60;
      var sMins = parseInt($("#time-entry-minutes").val());
        $("#timeentry-end_time").val(
            addHoursToDate( $("#timeentry-start_time").val(), sHours, sMins )
        );

     
  });

  $('#time-entry-minutes, #time-entry-hours').change(function(e){
        
    var sHours = parseInt($("#time-entry-hours").val())+parseInt($("#time-entry-minutes").val())/60;
    var sMins = parseInt($("#time-entry-minutes").val());
        
       $("#timeentry-duration").val(sHours);

       $("#timeentry-end_time").val(
            addHoursToDate( $("#timeentry-start_time").val(), sHours, sMins )
        );

  })
  
});

function addHoursToDate(dateStr, sHours, sMins) {

    var sdate = new Date(dateStr);
       sdate.setHours(sdate.getHours()+sHours);
       sdate.setMinutes(sdate.getMinutes()+sMins);
        console.log(sHours+":"+sMins);
       // Add leading zero if necessary to month and minutes
       sMonth = sdate.getMonth() < 10 ? "0"+(sdate.getMonth()+1) : sdate.getMonth()+1; 
       sMinutes = sdate.getMinutes() < 10 ? "0"+(sdate.getMinutes()) : sdate.getMinutes(); 

       return `${sdate.getFullYear()}-${sMonth}-${sdate.getDate()}T${sdate.getHours()}:${sMinutes }`;

}

function updateTitle() {
  var clientSelect = document.getElementById('client-dropdown');
  var providerSelect = document.getElementById('provider-dropdown');
  var titleInput = document.getElementById('title-input');

  if (clientSelect.selectedIndex > 0 && providerSelect.selectedIndex > 0) {
      var clientName = clientSelect.options[clientSelect.selectedIndex].text;
      var providerName = providerSelect.options[providerSelect.selectedIndex].text;

      var abbreviatedClientName = clientName.split(' ').map(word => word.charAt(0).toUpperCase()).join('');
      if(clientName.length > 15)  
      titleInput.value = "For " + providerName + " with " + abbreviatedClientName;
      else
      titleInput.value = "For " + providerName + " with " + clientName;
  }
}

document.addEventListener('DOMContentLoaded', function () {
  if(document.getElementById('client-dropdown')) document.getElementById('client-dropdown').addEventListener('change', updateTitle);
  if(document.getElementById('provider-dropdown')) document.getElementById('provider-dropdown').addEventListener('change', updateTitle);
});

$(document).ready(function () {
    let providerData;
    
    const apiUrl = (window.location.hostname.includes('local') || window.location.hostname === 'localhost')
        ? 'http://api_timetrack.local/v1/provider'
        : 'https://apitt.pmpimed.com/v1/provider';

    if ($('#provider-dropdown').length > 0) {
        initializeProviderSync();
        
        // Watch for changes in the updated_at input field
        $('#test').on('change', function() {
            const newUpdatedAt = $(this).val() || '0';
            const storedUpdatedAt = localStorage.getItem('providersUpdatedAt') || '0';
            
            if (parseInt(newUpdatedAt) > parseInt(storedUpdatedAt)) {
                console.log('Provider data update detected, refreshing...');
                loadAllProviders(newUpdatedAt);
            }
        });
    }

    function initializeProviderSync() {
        const currentUpdatedAt = $('#test').val() || '0';
        const storedUpdatedAt = localStorage.getItem('providersUpdatedAt') || '0';

        console.log('Provider currentUpdatedAt:', currentUpdatedAt);
        console.log('Provider storedUpdatedAt:', storedUpdatedAt);

        if (parseInt(currentUpdatedAt) > parseInt(storedUpdatedAt)) {
            console.log('Loading fresh provider data from API...');
            loadAllProviders(currentUpdatedAt);
        } else {
            console.log('Loading provider data from localStorage...');
            storeProviders();
        }
        const selectedproviderId = $('#provider-dropdown').val();
        if (selectedproviderId) {
            console.log('Populating details for selected provider on initial load...');
            populateProviderDetails(selectedproviderId);
            $('.provider-details').show(); 
        }
    }

    $('#provider-dropdown').on('change', function () {
        const providerId = $(this).val();
        if (providerId) {
            // Always verify data is current before populating
            const currentUpdatedAt = $('#test').val() || '0';
            const storedUpdatedAt = localStorage.getItem('providersUpdatedAt') || '0';
            
            if (parseInt(currentUpdatedAt) > parseInt(storedUpdatedAt)) {
                loadAllProviders(currentUpdatedAt);
            } else {
                populateProviderDetails(providerId);
            }
            $('.provider-details').show();
        } else {
            $('.provider-details').hide();
        }
    });

    function loadAllProviders(currentUpdatedAt) {
        const encryptedAuthKey = $('#clientauth').val();

        // Decrypt the auth key (Base64 decoding)
        const authKey = atob(encryptedAuthKey);
        $.ajax({
            url: apiUrl,
            type: 'GET',
            dataType: 'json',
            headers: {
                'Authorization': `Bearer ${authKey}`
            },
            success: function (data) {
                if (data && Array.isArray(data)) {
                    const encryptedData = encryptData(JSON.stringify(data));
                    localStorage.setItem('encryptedProviders', encryptedData);
                    localStorage.setItem('providersUpdatedAt', currentUpdatedAt);
                    providerData = data;
                    
                    // Refresh the current selection if exists
                    const selectedProviderId = $('#provider-dropdown').val();
                    if (selectedProviderId) {
                        populateProviderDetails(selectedProviderId);
                    }
                }
            },
            error: function (xhr, status, error) {
                console.error('Error loading provider data:', error);
            }
        });
    }

    // Keep existing encrypt/decrypt functions
    function encryptData(data) {
        return btoa(data);
    }

    function decryptData(encryptedData) {
        return atob(encryptedData);
    }

    function storeProviders() {
        const encryptedData = localStorage.getItem('encryptedProviders');
        if (encryptedData) {
            const decryptedData = decryptData(encryptedData);
            providerData = JSON.parse(decryptedData);
        } else {
            providerData = [];
        }
    }

    function populateProviderDetails(providerId) {
        const provider = providerData.find(p => p.id == providerId);
        if (provider) {
            $('#per-hr').text(provider.per_hour_fee || 'N/A');
            $('#initial-visit').text(provider.per_occurence_initial_fee || 'N/A');
            $('#follow-up').text(provider.per_occurence_follow_up_fee || 'N/A');
            $('#np-supervision').text(provider.np_supervision_fee || 'N/A');
            $('#student-supervision').text(provider.student_supervision_wk || 'N/A');
            $('#per-day').text(provider.per_day_fee || 'N/A');
            $('#in-person').text(provider.in_person || 'N/A');
        }
    }
});
$(document).ready(function () {
    let clientData; // Variable to hold client data in memory
    
    const apiUrl = (window.location.hostname.includes('local') || window.location.hostname === 'localhost')
        ? 'http://api_timetrack.local/v1/client'
        : 'https://apitt.pmpimed.com/v1/client';

    if ($('#client-dropdown').length > 0) {
        initializeClientSync();
        
        // Watch for changes in the updated_at input field
        $('#clientup').on('change', function() {
            const newUpdatedAt = $(this).val() || '0';
            const storedUpdatedAt = localStorage.getItem('clientsUpdatedAt') || '0';
            
            if (parseInt(newUpdatedAt) > parseInt(storedUpdatedAt)) {
                console.log('Client data update detected, refreshing...');
                loadAllClients(newUpdatedAt);
            }
        });
    }

    function initializeClientSync() {
        const currentUpdatedAt = $('#clientup').val() || '0';
        const storedUpdatedAt = localStorage.getItem('clientsUpdatedAt') || '0';

        console.log('Client currentUpdatedAt:', currentUpdatedAt);
        console.log('Client storedUpdatedAt:', storedUpdatedAt);

        if (parseInt(currentUpdatedAt) > parseInt(storedUpdatedAt)) {
            console.log('Loading fresh client data from API...');
            loadAllClients(currentUpdatedAt);
        } else {
            console.log('Loading client data from localStorage...');
            storeClients();
        }
        const selectedClientId = $('#client-dropdown').val();
        if (selectedClientId) {
            console.log('Populating details for selected client on initial load...');
            populateClientDetails(selectedClientId);
            $('.client-details').show(); 
        }
    }

    $('#client-dropdown').on('change', function () {
        const clientId = $(this).val();
        if (clientId) {
            // Always verify data is current before populating
            const currentUpdatedAt = $('#clientup').val() || '0';
            const storedUpdatedAt = localStorage.getItem('clientsUpdatedAt') || '0';
            
            if (parseInt(currentUpdatedAt) > parseInt(storedUpdatedAt)) {
                loadAllClients(currentUpdatedAt);
            } else {
                populateClientDetails(clientId);
            }
            $('.client-details').show();
        } else {
            $('.client-details').hide();
        }
        $('.charge-input').on('input', function () {
            if (!$(this).data('warned')) {
                const confirmEdit = confirm("Are you sure you want to change Parent Clinic Group/Client Charges/Rate for This Site/Location?");
                if (!confirmEdit) {
                    // Reset value to original
                    const originalValue = $(this).data('original-value') || '';
                    $(this).val(originalValue);
                } else {
                    $(this).data('warned', true);
                }
            }
        });
       
    });

    function loadAllClients(currentUpdatedAt) {
        const encryptedAuthKey = $('#clientauth').val();

    // Decrypt the auth key (Base64 decoding)
    const authKey = atob(encryptedAuthKey);
    
    
        $.ajax({
            url: apiUrl,
            type: 'GET',
            dataType: 'json',
            headers: {
            Authorization: `Bearer ${authKey}`, // Set Bearer token
        },
            success: function (data) {
                if (data && Array.isArray(data)) {
                    const encryptedData = encryptData(JSON.stringify(data));
                    localStorage.setItem('encryptedClients', encryptedData);
                    localStorage.setItem('clientsUpdatedAt', currentUpdatedAt);
                    clientData = data;
                    
                    // Refresh the current selection if exists
                    const selectedClientId = $('#client-dropdown').val();
                    if (selectedClientId) {
                        populateClientDetails(selectedClientId);
                    }
                }
            },
            error: function (xhr, status, error) {
                console.error('Error loading client data:', error);
            }
        });
    }

    // Keep existing encrypt/decrypt functions
    function encryptData(data) {
        return btoa(data);
    }

    function decryptData(encryptedData) {
        return atob(encryptedData);
    }

    function storeClients() {
        const encryptedData = localStorage.getItem('encryptedClients');
        if (encryptedData) {
            const decryptedData = decryptData(encryptedData);
            console.log(JSON.parse(decryptedData));
            clientData = JSON.parse(decryptedData);
        } else {
            clientData = [];
        }
    }
    function setElementValue(selector, value, defaultValue = 'N/A') {
        const element = $(selector);
        if (element.is('input')) {
            element.val(value || '');
        } else {
            element.text(value || defaultValue);
        }
    }
    function populateClientDetails(clientId) {
        const client = clientData.find(c => c.id == clientId);
        if (client) {
            // Check if fields are already populated (assume saved charges from DB if non-empty)
            const isFieldPopulated = (selector) => !!$(selector).val().trim();
    
            if (!isFieldPopulated('#per-hour-charge')) {
                setElementValue('#per-hour-charge', client.per_hour_charge);
            }
            if (!isFieldPopulated('#monthly-charge')) {
                setElementValue('#monthly-charge', client.monthly_charge);
            }
            if (!isFieldPopulated('#fix-charge')) {
                setElementValue('#fix-charge', client.fix_charge);
            }
            if (!isFieldPopulated('#per-pt-charge')) {
                setElementValue('#per-pt-charge', client.per_pt);
            }
            if (!isFieldPopulated('#in-person')) {
                setElementValue('#in-person', client.in_person);
            }
        }
    }
    
    
    
});

$(document).ready(function() {
    
    function getFullName() {
        var firstName = $('#firstname').val();
        var lastName = $('#lastname').val();
        var surname = $('#surname').val();

        var fullName = firstName + ' ' + lastName;
        if (surname) {
            fullName += ' ' + surname;
        }
        return fullName;
    }

    
    var initialFullName = getFullName();
    $('#full_name').val(initialFullName);

    
    $('#firstname, #lastname, #surname').on('input', function() {
        var fullName = getFullName();
        $('#full_name').val(fullName);  
    });
});

$(document).ready(function () {
    function highlightSelectedType() {
       
        $('#per-hr-container, #initial-visit-container, #per-day-container').css('background-color', '');
        // $('#per-hour-charge-container, #monthly-charge-container, #fix-charge-container, #per-pt-charge-container').css('background-color', '');

        // Get selected type
        var selectedType = $('#contract-type input:checked').val();

        // Apply green background style to the selected type field
        if (selectedType == "0") { 
            $('#per-hr-container').css('background-color', '#d4edda');
        } else if (selectedType == "1") {
            $('#initial-visit-container').css('background-color', '#d4edda');
        }
        else if (selectedType == "2") {
            $('#per-day-container').css('background-color', '#d4edda');
        }


         // Highlight client details based on type
        //  if (selectedType == "0") { // Per Hour Charge
        //     $('#per-hour-charge-container').css('background-color', '#d4edda');
        // } else if (selectedType == "1") { // Per-Pt Charge
        //     $('#per-pt-charge-container').css('background-color', '#d4edda');
        // } else if (selectedType == "2") { // Fix Charge
        //     $('#fix-charge-container').css('background-color', '#d4edda');
        // } 
        // else if (selectedType == "4") { // Per-MONTH Charge
        //     $('#monthly-charge-container').css('background-color', '#d4edda');
        // } 
        
    }
    function highlightSelectedTypeClient() {
      
        
        $('#per-hour-charge-container, #monthly-charge-container, #fix-charge-container, #per-pt-charge-container').css('background-color', '');

        // Get selected type
        var selectedType = $('#contract-client-type input:checked').val();
        // $('.client-details').show()
         //alert(selectedType)


         // Highlight client details based on type
         if (selectedType == "0") { // Per Hour Charge
            $('#per-hour-charge-container').css('background-color', '#d4edda');
        } else if (selectedType == "1") { // Per-Pt Charge
            $('#per-pt-charge-container').css('background-color', '#d4edda');
        } else if (selectedType == "2") { // Fix Charge
            $('#fix-charge-container').css('background-color', '#d4edda');
        } 
        else if (selectedType == "4") { // Per-MONTH Charge
            $('#monthly-charge-container').css('background-color', '#d4edda');
        } 
        
    }

    
    $('#contract-type input').on('change', highlightSelectedType);
    $('#contract-client-type input').on('change', highlightSelectedTypeClient);

  
    highlightSelectedType();
});

document.addEventListener('DOMContentLoaded', function () {
    const contractDropdown = document.getElementById('contract-id-dropdown');
    const locationDropdown = document.getElementById('location-id-dropdown');

    if(document.getElementById('contract-id-dropdown'))contractDropdown.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const locationDataEncoded = selectedOption.getAttribute('data-locations');
        console.log('Encoded Data:', locationDataEncoded); // Debugging

        // Clear and reset location dropdown
        locationDropdown.innerHTML = '<option value="">Select Location</option>';

        if (locationDataEncoded) {
            try {
                // Decode HTML entities in data-locations
                const parser = new DOMParser();
                const decodedString = parser.parseFromString(locationDataEncoded, 'text/html').body.textContent;
                console.log('Decoded String:', decodedString); // Debugging

                // Parse decoded JSON string
                const locations = JSON.parse(decodedString);
                console.log('Parsed Locations:', locations); // Debugging

                // Populate the location dropdown
                locations.forEach(location => {
                    const option = document.createElement('option');
                    option.value = location.id;
                    option.textContent = location.name;
                    locationDropdown.appendChild(option);
                });
            } catch (error) {
                console.error('Error processing locations:', error);
            }
        }
    });
});


function setTimeEntryLink(elementId, offsetMonths = 0) {
    const now = new Date();

    // Adjust month by offset
    let targetMonth = now.getMonth() + 1 + offsetMonths; 
    let year = now.getFullYear();

    // Handle overflow/underflow for month
    if (targetMonth > 12) {
        targetMonth -= 12;
        year += 1;
    } else if (targetMonth < 1) {
        targetMonth += 12;
        year -= 1;
    }

    const url = `/time-track/time-entry/index?_month=${targetMonth}&_year=${year}&TimeEntrySearch[provider_id]=&TimeEntrySearch[client_id]=`;

    const link = document.getElementById(elementId);
    if (link) {
        link.setAttribute('href', url);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Set current month link
    setTimeEntryLink('time-entry-more-info', 0);

    // Set previous month link
    setTimeEntryLink('last-month-time-entry', -1);
});


if(window.chartData){
    document.addEventListener('DOMContentLoaded', function () {
    // Retrieve chart data from the global variable
    const { stateData, stateCounts, titleData, titleCounts } = window.chartData;

    // Bar Chart
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: stateData,
            datasets: [{
                label: 'Number of Providers',
                data: stateCounts,
                backgroundColor: 'rgba(40, 167, 69, 0.8)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: titleData,
            datasets: [{
                data: titleCounts,
                backgroundColor: [
                    '#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de',
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    display: true
                }
            }
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    if (!window.invoiceChartData || !window.invoiceChartData.data || !window.invoiceChartData.labels) {
        console.error("No data found for chart!");
        return;
    }

    var ctx = document.getElementById("invoiceBarChart").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: window.invoiceChartData.labels, // Months
            datasets: [
                {
                    label: "Total Amount Submitted",
                    data: window.invoiceChartData.data, // Invoice totals
                    backgroundColor: "rgba(54, 162, 235, 0.7)", // Blue bars
                    borderColor: "rgba(54, 162, 235, 1)",
                    borderWidth: 1,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                },
            },
            plugins: {
                legend: {
                    display: true,
                    position: "top",
                },
            },
        },
    });
});

document.addEventListener("DOMContentLoaded", function() {
    if (window.duePaymentsChartData) {
        var ctx = document.getElementById("duePaymentsBarChart").getContext("2d");

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: window.duePaymentsChartData.labels,
                datasets: [{
                    label: 'Total Amount Due',
                    backgroundColor: 'rgba(255, 193, 7, 0.6)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 1,
                    data: window.duePaymentsChartData.data
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function() {
    if (window.hoursInvoicedChartData) {
        var ctx = document.getElementById("hoursInvoicedBarChart").getContext("2d");

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: window.hoursInvoicedChartData.labels,
                datasets: [{
                    label: 'Total Hours Invoiced',
                    backgroundColor: 'rgba(40, 167, 69, 0.6)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1,
                    data: window.hoursInvoicedChartData.data
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    // Debug: Log the data to see what's coming in
    console.log("Expiry Chart Data:", window.expiryChartData);
    
    let ctx = document.getElementById("credentialExpiryBarChart").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: window.expiryChartData.labels,
            datasets: [{
                label: "Expiring Credentials",
                data: window.expiryChartData.data,
                backgroundColor: window.expiryChartData.colors,
                borderColor: "rgba(0,0,0,0.2)",
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: {
                        precision: 0,  // Show whole numbers only
                        stepSize: 1    // Increment by 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false  // Hide legend for cleaner look
                }
            }
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let ctx = document.getElementById("timesheetBarChart").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: window.timesheetChartData.labels,
            datasets: [{
                label: "Total Amount Submitted",
                data: window.timesheetChartData.data,
                backgroundColor: "rgba(54, 162, 235, 0.6)",
                borderColor: "rgba(54, 162, 235, 1)",
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('feeBreakdownChart')?.getContext('2d');
    if (!ctx || !window.feeBreakdownChartData) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: window.feeBreakdownChartData.labels,
            datasets: window.feeBreakdownChartData.data
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    mode: 'index',
                    intersect: false
                },
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });
});

const clientCtx = document.getElementById('clientBreakdownChart')?.getContext('2d');
    if (clientCtx && window.clientBreakdownChartData) {
        new Chart(clientCtx, {
            type: 'line',
            data: {
                labels: window.clientBreakdownChartData.labels,
                datasets: window.clientBreakdownChartData.data
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: { mode: 'index', intersect: false },
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return '$' + value;
                            }
                        }
                    }
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('providerPerformanceChart');
        if (ctx) {
            console.log("Chart element found");
            
            // Check if data variables exist
            if (typeof window.providerPerformanceLabels === 'undefined' || 
                typeof window.providerPerformanceDatasets === 'undefined') {
                console.error("Chart data is undefined");
                return;
            }
            
            // Log the raw data for debugging
            console.log("Raw labels:", window.providerPerformanceLabels);
            console.log("Raw datasets:", window.providerPerformanceDatasets);
            
            // Parse JSON data if it's in string format
            let parsedLabels;
            let parsedDatasets;
            
            try {
                parsedLabels = typeof window.providerPerformanceLabels === 'string' 
                    ? JSON.parse(window.providerPerformanceLabels) 
                    : window.providerPerformanceLabels;
                
                parsedDatasets = typeof window.providerPerformanceDatasets === 'string' 
                    ? JSON.parse(window.providerPerformanceDatasets) 
                    : window.providerPerformanceDatasets;
                
                // Log the parsed data
                console.log("Parsed labels:", parsedLabels);
                console.log("Parsed datasets:", parsedDatasets);
                
                // Check if we have actual data to display
                if (!parsedLabels || !parsedLabels.length || !parsedDatasets || !parsedDatasets.length) {
                    console.warn("No data available for chart");
                    const noDataMessage = document.createElement('div');
                    noDataMessage.className = 'alert alert-info mt-3';
                    noDataMessage.textContent = 'No performance data available to display.';
                    ctx.parentNode.insertBefore(noDataMessage, ctx);
                    ctx.style.display = 'none';
                    return;
                }
            } catch (error) {
                console.error("Error parsing chart data:", error);
                return;
            }
            
            // Create the chart
            const chart = new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: parsedLabels,
                    datasets: parsedDatasets
                },
                options: {
                    responsive: true,
                    plugins: {
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += Math.round(context.parsed.y) + ' hrs';
                                    }
                                    return label;
                                }
                            }
                        },
                        legend: {
                            position: 'top',
                            labels: {
                                // Highlight "Me" in the legend
                                generateLabels: function(chart) {
                                    const defaultLabels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                                    
                                    defaultLabels.forEach(label => {
                                        if (label.text === 'Me') {
                                            label.fontStyle = 'bold';
                                        }
                                    });
                                    
                                    return defaultLabels;
                                }
                            }
                        },
                        title: {
                            display: true,
                            text: 'Provider Performance Comparison'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return value + ' hrs';
                                }
                            },
                            title: {
                                display: true,
                                text: 'Hours'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Month'
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
            
            // Add a toggle button to show/hide specific providers
            const chartContainer = document.querySelector('.chart-container') || ctx.parentNode;
            if (chartContainer && parsedDatasets) {
                const toggleContainer = document.createElement('div');
                toggleContainer.className = 'provider-toggles mt-3';
                // toggleContainer.innerHTML = '<h5>Toggle Providers</h5>';
                
                parsedDatasets.forEach((dataset, index) => {
                    const btn = document.createElement('button');
                    btn.className = 'btn btn-sm m-1 active';
                    btn.style.backgroundColor = dataset.borderColor;
                    btn.style.color = '#fff';
                    btn.textContent = dataset.label;
                    btn.dataset.index = index;
                    
                    // Make "Me" button stand out
                    if (dataset.label === 'Me') {
                        btn.style.fontWeight = 'bold';
                        btn.style.borderWidth = '2px';
                    }
                    
                    btn.addEventListener('click', function() {
                        const datasetIndex = parseInt(this.dataset.index);
                        
                        const isDatasetVisible = chart.isDatasetVisible(datasetIndex);
                        
                        if (isDatasetVisible) {
                            chart.hide(datasetIndex);
                            this.classList.remove('active');
                            this.style.opacity = '0.5';
                        } else {
                            chart.show(datasetIndex);
                            this.classList.add('active');
                            this.style.opacity = '1';
                        }
                    });
                    
                    toggleContainer.appendChild(btn);
                });
                
                // chartContainer.appendChild(toggleContainer);
            }
        } else {
            console.error("Canvas element with ID 'providerPerformanceChart' not found.");
        }
    });
}
    $(document).ready(function() {
        // Check if dashboard tabs exist on the page
        if ($('#dashboardTabs').length > 0) {
            // Handle tab clicks
            $('#dashboardTabs a').on('click', function (e) {
                e.preventDefault();
                $(this).tab('show');
            });
            
            // Refresh all charts when tab is shown to ensure proper rendering
            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                setTimeout(function() {
                    window.dispatchEvent(new Event('resize'));
                }, 100);
            });
        }
        if(typeof $('.reason-dd') !== 'undefined') {
        
            $('.reason-dd').change(function() {
                // Get the value of the selected option
                $(this).parent().parent().find('div.details-box').addClass('d-none');
                var selectedDivId = $(this).val(); console.log(selectedDivId);
                if(selectedDivId == 3 ) $(this).parent().parent().find('div.details-box').removeClass('d-none');
                
            });
        }

        // Service feedback multiple form remove and revert rows. This will store delete in the local storage in month arrays
        if(typeof $('.remove-feedback-entry') !== 'undefined' &&  $('.remove-feedback-entry').length > 0) {
            $('.remove-feedback-entry').click(function(){

                $(this).parent().parent().find('input, select').attr('disabled', 'disabled'); $(this).parent().parent().find('textarea').html('removed');
                $(this).parent().parent().addClass('bg-gray')
                var __id = $(this).data('id');console.log($(this).data('id'));
                
                var deletedFeedbacks =  JSON.parse(localStorage.getItem('deletedFeedbacks'));
                if(deletedFeedbacks!= null && (deletedFeedbacks[parseInt($('#schedule_month').val())])!=null && typeof(deletedFeedbacks[parseInt($('#schedule_month').val())]) != undefined) deletedFeedbacks[parseInt($('#schedule_month').val())].push([$(this).data('id'), $(this).data('date')]);
                else {  if(deletedFeedbacks== null) deletedFeedbacks = []; deletedFeedbacks[parseInt($('#schedule_month').val())] = []; deletedFeedbacks[parseInt($('#schedule_month').val())][0] = [__id, $(this).data('date')] ;}//[$(this).data('id')];
                localStorage.setItem('deletedFeedbacks', JSON.stringify(deletedFeedbacks));

                $(this).addClass('d-none');
                $(this).parent().find('.re-schedule_'+__id).removeClass('d-none');//$('.re-schedule_'+__id).removeClass('d-none');
            })

            $('.revert-feedback-entry').click(function(){

                $(this).parent().parent().find('input, select').removeAttr('disabled');$(this).parent().parent().find('textarea').html('');
                $(this).parent().parent().removeClass('bg-gray')
                var __id = $(this).data('id'); var thisItem = $(this); console.log($(this).data('id'));
                
                var deletedFeedbacks =  JSON.parse(localStorage.getItem('deletedFeedbacks'));
                deletedFeedbacks[parseInt($('#schedule_month').val())] = $.grep(deletedFeedbacks[parseInt($('#schedule_month').val())], function(value) {
                    return value[1] != thisItem.data('date'); // Return true for elements to keep
                    });
                localStorage.setItem('deletedFeedbacks', JSON.stringify(deletedFeedbacks));

                $(this).addClass('d-none');
                $(this).parent().find('.schedule_'+__id).removeClass('d-none');//$('.schedule_'+__id).removeClass('d-none');
                
            })

            $.each(JSON.parse(localStorage.getItem('deletedFeedbacks'))[parseInt($('#schedule_month').val())], function(i, e){
                $.each($('.schedule_'+e[0]), function(ii,ee){            
                    if($(this).data('date')== e[1]){
                            $(this).parent().parent().find('input, select').attr('disabled', 'disabled');$(this).parent().parent().find('textarea').html('removed');
                            $(this).parent().parent().addClass('bg-gray')
                            $(this).addClass('d-none');
                            $(this).parent().find('.re-schedule_'+e[0]).removeClass('d-none');
                            console.log( $('.schedule_'+e[0]).data('date')+"----"+e[1]);
                            }
                            
                }); 
            })
        }
        
        $('#repeat, #schedule-date').change(function(){
            var d = new Date($('#schedule-date').val().split('-'));
            weekOfMonth= nthDate(d);
            // alert(weekOfMonth+1);
            $('.repeat-string').html(''); $('.weekdays_selection').show()
            if($('#repeat').val() == 2 && $('#schedule-date').val() != ''){
                $('.repeat-string').html('<input id ="schdeule-instructions" type="checkbox" name="Schedule[instructions]" class="custom-control-input" value ="'+weekOfMonth+'" /> <label class="custom-control-label" for="schdeule-instructions"> Repeat every month on ' + weekOfMonth + '</label> <br />');
            $('.weekdays_selection').hide()    
            }
        })

        $('#servicefeedback-provider_id').change(function(){
            if($('#servicefeedback-provider_id>option:selected').data('locations') != undefined)
                {$('#servicefeedback-location_id>option').hide() // hide all locations
                    $.each($('#servicefeedback-provider_id>option:selected').data('locations'), function(i,v){ //loop to provider locations  //console.log(v.name+v.id);
                        $.each( $('#servicefeedback-location_id>option'), function(ii, vv){ // loop to locations dd
                            if(vv.value == v) $(this).show(); }) ;
                    })
                } 
        })

     if(new URLSearchParams(window.location.search).get('rs') == '1') 
        $('.recent_searches .provider-'+new URLSearchParams(window.location.search).get('TimeEntrySearch[provider_id]')+':first').trigger('click');    
        // $('.recent_searches .dropdown-item :first').trigger('click');    

    }); // end reday

    function ordinal(n) {
        var s = ["th", "st", "nd", "rd"];
        var v = n%100;
        return n + (s[(v-20)%10] || s[v] || s[0]);
    }

function nthDate(date = new Date()) {
  let dayname = date.toLocaleString('en', {weekday: 'long'});
  let nth = Math.ceil(date.getDate() / 7);
  nth += ["st", "nd", "rd"][((nth + 90) % 100 - 10) % 10 - 1] || "th";
  return `${nth} ${dayname}`;
}

//RECENT SEARCHES FEATURE FOR TIME ENTRIES 
const STORAGE_KEY = 'recentSearches';
const MAX_ITEMS = 10;

const month    = document.getElementById('_month');
const year     = document.getElementById('_year');
const provider = document.getElementById('provider');
const client   = document.getElementById('client');

function getText(select) {
    if (!select || !select.selectedOptions.length) return '';
    return select.selectedOptions[0].text;
}

function getMonthName(monthNumber) {
    const months = [
        'January','February','March','April','May','June',
        'July','August','September','October','November','December'
    ];
    return months[parseInt(monthNumber, 10) - 1] || '';
}


function saveSearch() {
    let searches = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];

    // REMOVE DUPLICATES (same filters)
    searches = searches.filter(s =>
        s.month !== month.value ||
        s.year !== year.value ||
        s.provider_id !== (provider?.value || '') ||
        s.client_id !== (client?.value || '')
    );

    searches.unshift({
        month: month.value,
        year: year.value,

        provider_id: provider?.value || '',
        client_id: client?.value || '',
    });

    localStorage.setItem(STORAGE_KEY, JSON.stringify(searches.slice(0, MAX_ITEMS)));
}

function getNameFromSelect(selectEl, value) {
    if (!selectEl || !value) return 'All';
    const option = selectEl.querySelector(`option[value="${value}"]`);
    return option ? option.text : 'All';
}


// Load searches
function loadRecentSearches() {
    const box = document.getElementById('recentSearches');
    if (!box) return;

    const searches = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];

    if (!searches.length) {
        box.innerHTML = '<span class="dropdown-item text-muted">No recent searches</span>';
        return;
    }

    box.innerHTML = searches.map((s, i) => `
        <a href="#" class="dropdown-item" onclick='applySearch(${JSON.stringify(s)})'>
            ${i + 1}. ${getMonthName(s.month)}-${s.year}
    - ${getNameFromSelect(provider, s.provider_id)}
    - ${getNameFromSelect(client, s.client_id)}
        </a>
    `).join('');
}

// Apply search
function applySearch(s) {
    if (month) month.value = s.month;
    if (year) year.value = s.year;
    if (provider) provider.value = s.provider_id;
    if (client) client.value = s.client_id;

    document.querySelector('form').submit();
}

// Hook into filter submit
document.querySelector('form').addEventListener('submit', saveSearch);

document.addEventListener('DOMContentLoaded', loadRecentSearches);


