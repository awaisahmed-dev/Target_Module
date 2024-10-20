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

$(document).ready(function () {
  $('#client-dropdown').on('change', function () {
      const clientId = $(this).val();
      if (clientId) {
          loadClientData(clientId);
      } else {
          clearFeeFields();
      }
  });

  function loadClientData(clientId) {
      console.log("Selected Client ID:", clientId);
      const url = 'http://api_timetrack.local/v1/client/view?id=' + clientId;

      $.ajax({
          url: url,
          type: 'GET',
          dataType: 'json',
          xhrFields: {
              withCredentials: true
          },
          success: function (data) {
              console.log("Received data:", data);
              $('#per-hour-charge').val(data.per_hour_charge || '');
              $('#monthly-charge').val(data.monthly_charge || '');
              $('#fix-charge').val(data.fix_charge || '');
              $('#per-pt-charge').val(data.per_pt || '');
          },
          error: function (jqXHR, textStatus, errorThrown) {
              console.error("Error Status:", textStatus);
              console.error("Error Thrown:", errorThrown);
              console.error("Response:", jqXHR.responseText);
              alert('Error loading client data. Please check the console for details.');
          }
      });
  }

  function clearFeeFields() {
      $('#per-hour-charge').val('');
      $('#monthly-charge').val('');
      $('#fix-charge').val('');
      $('#per-pt-charge').val('');
  }
});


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
  $('#provider-dropdown').on('change', function () {
      const providerId = $(this).val();
      if (providerId) {
          loadProviderDetails(providerId);
          $('.provider-details').show();
      } else {
        $('.provider-details').hide();
      }
  });

  function loadProviderDetails(providerId) {
      const url = 'http://api_timetrack.local/v1/provider/view?id=' + providerId;
      $.ajax({
          url: url,
          type: 'GET',
          dataType: 'json',
          success: function (data) {
              
              $('#per-hr').text(data.per_hour_fee || 'N/A');
              $('#initial-visit').text(data.per_occurence_initial_fee || 'N/A');
              $('#follow-up').text(data.per_occurence_follow_up__fee || 'N/A');
              $('#np-supervision').text(data.np_supervision_fee || 'N/A');
              $('#student-supervision').text(data.student_supervision_wk || 'N/A');
              $('#per-day').text(data.per_day_fee || 'N/A');
              $('#in-person').text(data.in_person || 'N/A');
          },
          error: function () {
              alert('Error loading provider details.');
          }
      });
  }
});

$(document).ready(function() {
  $('#client-dropdown').change(function() {
      var clientId = $(this).val();
      if (clientId) {
          // Make AJAX call to fetch client details
          $.ajax({
              url: 'http://api_timetrack.local/v1/client/view?id=' + clientId,
              type: 'GET',
              dataType: 'json',
              success: function(data) {
                 
                  $('#per-hour-charge').text(data.per_hour_charge || 'N/A');
                  $('#monthly-charge').text(data.monthly_charge || 'N/A');
                  $('#fix-charge').text(data.fix_charge || 'N/A');
                  $('#per-pt-charge').text(data.per_pt || 'N/A');
                 
                  $('.client-details').show();
              },
              error: function() {
                  alert('Error loading client details.');
                  $('.client-details').hide(); 
              }
          });
      } else {
          // Hide client details if no client is selected
          $('.client-details').hide();
      }
  });
});
