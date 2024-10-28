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
        
    $('#grid-print, .grid-print').on('click', function(){
     
     
//   $('table').attr('border','1');
   var grid = $(this).attr('data');
   
   var gridData = $.parseJSON(grid);
   
   var gridName = gridData.grid_name;
   var mainTitle = gridData.main_title;
   var logoImage = gridData.logo_image;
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
         +'<style type="text/css"> @media all { body{font-family: Source Sans Pro,Helvetica Neue ,Helvetica,Arial,sans-serif;'
         +' } table, th, td{ font-size: 16px; border-collapse:collapse;          border: 2px solid black;  padding:'+tblPadding+';'
          +'text-align:left;        } a {text-decoration:none; color:black}}  </style>';
// var divHead = '<div style="width:11in">'

 var divHead = '<div >'+'<img src="/img/'+logoImage+'.png" alt="LOGO"  width="120pt" align="center" style="padding:0 15px;" >'
                +'<div style ="font-size:25px; font-weight:bold;text-align: center;" >'
   +mainTitle+' </div>';
//  divHead+='<h2>Student Admission List From 01st April 2017 to 15th April 2017<h2>';
  divHead+='<div style="'+subTitleFloat+'; margin:10px"><span style="text-align:left; float:'+subTitleFloat+'; font-size:22px;"><span>'+subTitle +" "+selectedSection
          +',</span> <span style="font-size:14px;">Date:'+cdate+'</span></span>'
            +'</div></div>';
    console.log('<html><head>'+stylesheet+'</head><body>'+divHead+"<div style='float:left'>"+divToPrint.innerHTML+'</div></body></html>');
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

      titleInput.value = "For " + providerName + " with " + abbreviatedClientName;
  }
}

document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('client-dropdown').addEventListener('change', updateTitle);
  document.getElementById('provider-dropdown').addEventListener('change', updateTitle);
});

$(document).ready(function() {
  
  function getFullName() {
      var firstName = $('#firstname').val();
      var lastName = $('#lastname').val();
      var surname = $('#surname').val();
      
      var fullName = firstName + ' ' + lastName;
      if (surname) {
          fullName += ', ' + surname;
      }
      return fullName;
  }
$('#firstname, #lastname, #surname').on('input', function() {
      var fullName = getFullName();
      $('#full_name').val(fullName);  
  });
});


$(document).ready(function () {
    let providerData; // Variable to hold provider data in memory
    const apiUrl = (window.location.hostname.includes('local') || window.location.hostname === 'localhost') 
                   ? 'http://api_timetrack.local/v1/provider' 
                   : 'https://apitt.pmpimed.com/v1/provider'; // Set API URL based on environment

    // Check if localStorage has provider data or if it needs to be refreshed
    if (!localStorage.getItem('encryptedProviders') || isDataOutdated()) {
        loadAllProviders();
    } else {
        storeProviders(); 
    }

    $('#provider-dropdown').on('change', function () {
        const providerId = $(this).val();
        if (providerId) {
            populateProviderDetails(providerId);
            $('.provider-details').show();
        } else {
            $('.provider-details').hide();
        }
    });

    // Function to load all providers and store them in encrypted format
    function loadAllProviders() {
        $.ajax({
            url: apiUrl, // Use the defined API URL
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                const latestUpdatedAt = getLatestUpdatedAt(data); // Extract latest updated_at
                const encryptedData = encryptData(JSON.stringify(data)); // Encrypt provider data

                localStorage.setItem('encryptedProviders', encryptedData); // Store encrypted providers
                localStorage.setItem('providersUpdatedAt', latestUpdatedAt); // Store latest updated_at

                providerData = data; // Set provider data in memory
                storeProviders(); 
            },
            error: function () {
                alert('Error loading provider data.');
            }
        });
    }

    // Function to check if data in localStorage is outdated
    function isDataOutdated() {
        const storedUpdatedAt = localStorage.getItem('providersUpdatedAt'); // Get the timestamp from localStorage

        if (!storedUpdatedAt) {
            return true; // If there's no timestamp, consider the data outdated
        }

        let latestUpdatedAt;
        
        $.ajax({
            url: apiUrl, // Uses the defined API URL
            type: 'GET',
            dataType: 'json',
            async: false,
            success: function (data) {
                latestUpdatedAt = getLatestUpdatedAt(data); 
            },
            error: function () {
                alert('Error checking data update.');
            }
        });

        // Compare the server's updated_at value with the one stored in localStorage
        return parseInt(latestUpdatedAt) > parseInt(storedUpdatedAt); // Return true if server's data is newer
    }

    // Helper function to extract the latest updated_at timestamp from providers
    function getLatestUpdatedAt(data) {
        return Math.max(...data.map(provider => parseInt(provider.updated_at))); // Get the latest timestamp
    }

    // Encrypt provider data
    function encryptData(data) {
        return btoa(data); 
    }

    // Decrypt provider data
    function decryptData(encryptedData) {
        return atob(encryptedData); 
    }

    // Store the decoded providers in memory
    function storeProviders() {
        const encryptedData = localStorage.getItem('encryptedProviders');
        const decryptedData = decryptData(encryptedData);
        providerData = JSON.parse(decryptedData); // Parse and store provider data in memory
    }

    // Function to populate provider details based on the selected provider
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

    // Load client data if it doesn't exist in localStorage or if it is outdated
    if (!localStorage.getItem('encryptedClients') || isClientDataOutdated()) {
        loadAllClients();
    } else {
        storeClients(); 
    }

    // Event listener for client dropdown
    $('#client-dropdown').on('change', function () {
        const clientId = $(this).val();
        if (clientId) {
            populateClientDetails(clientId);
            $('.client-details').show();
        } else {
            $('.client-details').hide();
        }
    });

    // Function to load all clients and store them in encrypted format
    function loadAllClients() {
        const url = 'http://api_timetrack.local/v1/client'; // Fetch all clients
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                const latestUpdatedAt = getLatestUpdatedAt(data); // Extract latest updated_at
                const encryptedData = encryptData(JSON.stringify(data)); // Encrypt client data
                
                localStorage.setItem('encryptedClients', encryptedData); // Store encrypted clients
                localStorage.setItem('clientsUpdatedAt', latestUpdatedAt); // Store latest updated_at

                clientData = data; 
            },
            error: function () {
                alert('Error loading client data.');
            }
        });
    }

    // Function to check if data in localStorage is outdated
    function isClientDataOutdated() {
        const storedUpdatedAt = localStorage.getItem('clientsUpdatedAt'); // Get the timestamp from localStorage

        if (!storedUpdatedAt) {
            return true; // If there's no timestamp, consider the data outdated
        }

        let latestUpdatedAt;
        const url = 'http://api_timetrack.local/v1/client'; // Fetch the latest client data to compare

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            async: false, // Synchronously get the updated_at value
            success: function (data) {
                latestUpdatedAt = getLatestUpdatedAt(data); // Extract the latest updated_at timestamp from the server
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error("Error fetching latest client data:", textStatus, errorThrown); // Log detailed error info
                alert('Error checking data update. Please check the console for more details.'); // Alert the user
            }
        });

        // Compare the server's updated_at value with the one stored in localStorage
        return parseInt(latestUpdatedAt) > parseInt(storedUpdatedAt); // Return true if server's data is newer
    }

    // Helper function to extract the latest updated_at timestamp from clients
    function getLatestUpdatedAt(data) {
        
        return Math.max(...data.map(client => parseInt(client.updated_at))); // Get the latest timestamp
    }

    // Encrypt client data
    function encryptData(data) {
        return btoa(data); 
    }

    // Decrypt client data
    function decryptData(encryptedData) {
        return atob(encryptedData); 
    }

    // Store the decoded clients in memory
    function storeClients() {
        const encryptedData = localStorage.getItem('encryptedClients');
        const decryptedData = decryptData(encryptedData);
        clientData = JSON.parse(decryptedData);
    }

    // Function to populate client details based on the selected client
    function populateClientDetails(clientId) {
        const client = clientData.find(c => c.id == clientId);
        if (client) {
            $('#per-hour-charge').text(client.per_hour_charge || 'N/A');
            $('#monthly-charge').text(client.monthly_charge || 'N/A');
            $('#fix-charge').text(client.fix_charge || 'N/A');
            $('#per-pt-charge').text(client.per_pt || 'N/A');
        }
    }
});
