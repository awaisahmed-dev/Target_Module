/* global Chart:false */

$(function () {
  'use strict'

   var ticksStyle = {
    fontColor: '#495057',
    fontStyle: 'bold'
  }

  var mode = 'index'
  var intersect = true
  var monthsLabel = [0, 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

  var active_providers = [], active_locations = [], hours = [], scheduled = [], newPatients = [], followupPatients = [], stat_months = [] ; 
  if(typeof $('#pastMonthsStats').val()!= undefined && $('#pastMonthsStats').val()!= null){
      
  
  var statsData = JSON.parse($('#pastMonthsStats').val());
    $.each(statsData, function(index, st){
        console.log(st.active_providers);
        active_providers.push(st.active_provider); 
        active_locations.push(st.active_location)
        stat_months.push(monthsLabel[st.stat_month]+'-'+st.stat_year)
        hours.push(st.hours)
        scheduled.push(st.scheduled)
        newPatients.push(st.new)
        followupPatients.push(st.follow_up)
    });
    

    var $visitorsChart = $('#visitors-chart')
    
    // eslint-disable-next-line no-unused-vars
    var visitorsChart = new Chart($visitorsChart, {
        data: {
        labels: stat_months, //months
        datasets: [
            {
                label: 'Hours',
                type: 'line',
                data: hours,
                backgroundColor: 'tansparent',
                borderColor: 'green',
                pointBorderColor: 'green',
                pointBackgroundColor: 'green',
                fill: false
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Scheduled Patients',
                type: 'line',
                data: scheduled,
                backgroundColor: 'tansparent',
                borderColor: '#6c757d',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'New Patients',
                type: 'line',
                data: newPatients,
                backgroundColor: 'tansparent',
                borderColor: '#6c757d',
                pointBorderColor: '#6c757d',
                pointBackgroundColor: '#6c757d',
                fill: false
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Follow-up Patients',
                type: 'line',
                data: followupPatients,
                backgroundColor: 'tansparent',
                borderColor: 'brown',
                pointBorderColor: 'brown',
                pointBackgroundColor: 'brown',
                fill: false
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            }
        ]
        },
        options: {
             responsive: true,
        maintainAspectRatio: false,
        tooltips: {
            mode: mode,
            intersect: intersect
        },
        hover: {
            mode: mode,
            intersect: intersect
        },
        legend: {
            // display: false
        },
        scales: {
            yAxes: [{
            // display: false,
            gridLines: {
                display: true,
                lineWidth: '4px',
                color: 'rgba(0, 0, 0, .2)',
                zeroLineColor: 'transparent'
            },
            ticks: $.extend({
                beginAtZero: true,
                suggestedMax: 200
            }, ticksStyle)
            }],
            xAxes: [{
            display: true,
            gridLines: {
                display: false
            },
            ticks: ticksStyle
            }]
        }
        }
    })
    var $PLChart = $('#provider-n-location-chart')
    var PLChart = new Chart($PLChart, {
        data: {
        labels: stat_months, //months
        datasets: [{
            label: 'Active Providers',
            type: 'line',
            data:active_providers,// past six months active providers data
            backgroundColor: 'transparent',
            borderColor: '#007bff',
            pointBorderColor: '#007bff',
            pointBackgroundColor: '#007bff',
            fill: false
            // pointHoverBackgroundColor: '#007bff',
            // pointHoverBorderColor    : '#007bff'
        },
            {
                label: 'Active Locations',
                type: 'line',
                data: active_locations,
                backgroundColor: 'tansparent',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            
        ]
        },
        options: {
             responsive: true,
        maintainAspectRatio: false,
        tooltips: {
            mode: mode,
            intersect: intersect
        },
        hover: {
            mode: mode,
            intersect: intersect
        },
        legend: {
            // display: false
        },
        scales: {
            yAxes: [{
            // display: false,
            gridLines: {
                display: true,
                lineWidth: '4px',
                color: 'rgba(0, 0, 0, .2)',
                zeroLineColor: 'transparent'
            },
            ticks: $.extend({
                beginAtZero: true,
                suggestedMax: 200
            }, ticksStyle)
            }],
            xAxes: [{
            display: true,
            gridLines: {
                display: false
            },
            ticks: ticksStyle
            }]
        }
        }
    });

    var provider_hours = [], provider_schdeuled_patients = [], providers = [], 
    provider_schdeuled_patients_new = [], provider_schdeuled_patients_fu = [], 
    provider_schdeuled_patients_canceled = [], provider_schdeuled_patients_no_show = [], 
    provider_schdeuled_patients_new_no_show = [];
    var providerStatsData = JSON.parse($('#pastMonthsProviderStats').val());
    $.each(providerStatsData, function(index, providerSt){
        console.log(providerSt.active_providers);
        provider_hours.push(providerSt.hours); 
        provider_schdeuled_patients.push(providerSt.scheduled); 
        provider_schdeuled_patients_new.push(providerSt.new); 
        provider_schdeuled_patients_fu.push(providerSt.follow_up); 
        provider_schdeuled_patients_canceled.push(providerSt.canceled); 
        provider_schdeuled_patients_no_show.push(providerSt.no_show); 
        provider_schdeuled_patients_new_no_show.push(providerSt.no_show_new); 
        
        if(providerSt.title.length < 15) providers.push(providerSt.title); 
        else providers.push(providerSt.title.split(' ')[0]+' '+providerSt.title.split(' ')[1].substr(0,2)+'.'); 
        
    });
    var $patientByProvider = $('#patients-by-provider-chart')
    var patientByProvider = new Chart($patientByProvider, {
        data: {
        labels: providers, //months
        datasets: [
            // {
            // label: 'Hours',
            // type: 'line',
            // data:provider_hours,// past six months active providers data
            // backgroundColor: 'transparent',
            // borderColor: '#007bff',
            // pointBorderColor: '#007bff',
            // pointBackgroundColor: '#007bff',
            // fill: false
            // // pointHoverBackgroundColor: '#007bff',
            // // pointHoverBorderColor    : '#007bff'
            // },
            {
                label: 'Hours',
                type: 'line',
                data: provider_hours,
                backgroundColor: 'tansparent',
                borderColor: '#7a6f0cff',
                pointBorderColor: '#7a6f0cff',
                pointBackgroundColor: '#7a6f0cff',
                fill: false,
                //  stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients',
                type: 'line',
                data: provider_schdeuled_patients,
                backgroundColor: 'tansparent',
                borderColor: '#007bff',
                pointBorderColor: '#007bff',
                pointBackgroundColor: '#007bff',
                fill: false,
                //  stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'New Patients',
                type: 'bar',
                data: provider_schdeuled_patients_new,
                backgroundColor: 'tansparent',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients Follow-up',
                type: 'bar',
                data: provider_schdeuled_patients_fu,
                backgroundColor: 'lightblue',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients No Show New',
                type: 'bar',
                data: provider_schdeuled_patients_new_no_show,
                backgroundColor: 'red',
                borderColor: '#ced4da',
                 stack: 'Stack 0',
            },
            {
                label: 'Patients No Show',
                type: 'bar',
                data: provider_schdeuled_patients_no_show,
                backgroundColor: 'orange',
                borderColor: '#ced4da',
                 stack: 'Stack 0',
            },
            {
                label: 'Patients Canceled',
                type: 'bar',
                data: provider_schdeuled_patients_canceled,
                backgroundColor: 'pink',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            
            
            
        ]
        },
        options: {
             responsive: true,
        maintainAspectRatio: false,
            tooltips: {
                mode: mode,
                intersect: intersect
            },
        hover: {
            mode: mode,
            intersect: intersect
        },
        legend: {
            // display: false
        },
        scales: {
            yAxes: [{
            // display: false,
            gridLines: {
                display: true,
                lineWidth: '4px',
                color: 'rgba(0, 0, 0, .2)',
                zeroLineColor: 'transparent'
            },
            ticks: $.extend({
                beginAtZero: true,
                suggestedMax: 200
            }, ticksStyle)
            }],
            xAxes: [{
            display: true,
            gridLines: {
                display: false
            },
            ticks: ticksStyle
            }]
        }
        }
    })
    var clinic_hours = [], clinic_schdeuled_patients = [], clinics = [], 
    clinic_schdeuled_patients_new = [], clinic_schdeuled_patients_fu = [], 
    clinic_schdeuled_patients_canceled = [], clinic_schdeuled_patients_no_show = [], 
    clinic_schdeuled_patients_new_no_show = [];
    var clinicStatsData = JSON.parse($('#pastMonthsClinicStats').val());
    $.each(clinicStatsData, function(index, clinicSt){
        console.log(clinicSt.active_clinics);
        clinic_hours.push(clinicSt.hours); 
        clinic_schdeuled_patients.push(clinicSt.scheduled); 
        clinic_schdeuled_patients_new.push(clinicSt.new); 
        clinic_schdeuled_patients_fu.push(clinicSt.follow_up); 
        clinic_schdeuled_patients_canceled.push(clinicSt.canceled); 
        clinic_schdeuled_patients_no_show.push(clinicSt.no_show); 
        clinic_schdeuled_patients_new_no_show.push(clinicSt.no_show_new); 
        
        if(clinicSt.title.length < 15) clinics.push(clinicSt.title); 
        else clinics.push(clinicSt.title.split(' ')[0]+' '+clinicSt.title.split(' ')[1].substr(0,2)+'.'); 
        
    });
    var $patientByClinic = $('#patients-by-clinic-chart')
    var patientByClinic = new Chart($patientByClinic, {
        data: {
        labels: clinics, //months
        datasets: [
            // {
            // label: 'Hours',
            // type: 'line',
            // data:provider_hours,// past six months active providers data
            // backgroundColor: 'transparent',
            // borderColor: '#007bff',
            // pointBorderColor: '#007bff',
            // pointBackgroundColor: '#007bff',
            // fill: false
            // // pointHoverBackgroundColor: '#007bff',
            // // pointHoverBorderColor    : '#007bff'
            // },
            {
                label: 'Hours',
                type: 'line',
                data: clinic_hours,
                backgroundColor: 'tansparent',
                borderColor: '#7a6f0cff',
                pointBorderColor: '#7a6f0cff',
                pointBackgroundColor: '#7a6f0cff',
                fill: false,
                //  stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients',
                type: 'line',
                data: clinic_schdeuled_patients,
                backgroundColor: 'tansparent',
                borderColor: '#007bff',
                pointBorderColor: '#007bff',
                pointBackgroundColor: '#007bff',
                fill: false,
                //  stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'New Patients',
                type: 'bar',
                data: clinic_schdeuled_patients_new,
                backgroundColor: 'tansparent',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients Follow-up',
                type: 'bar',
                data: clinic_schdeuled_patients_fu,
                backgroundColor: 'lightblue',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients No Show New',
                type: 'bar',
                data: clinic_schdeuled_patients_new_no_show,
                backgroundColor: 'red',
                borderColor: '#ced4da',
                 stack: 'Stack 0',
            },
            {
                label: 'Patients No Show',
                type: 'bar',
                data: clinic_schdeuled_patients_no_show,
                backgroundColor: 'orange',
                borderColor: '#ced4da',
                 stack: 'Stack 0',
            },
            {
                label: 'Patients Canceled',
                type: 'bar',
                data: clinic_schdeuled_patients_canceled,
                backgroundColor: 'pink',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            
            
            
        ]
        },
        options: {
             responsive: true,
        maintainAspectRatio: false,
            tooltips: {
                mode: mode,
                intersect: intersect
            },
        hover: {
            mode: mode,
            intersect: intersect
        },
        legend: {
            // display: false
        },
        scales: {
            yAxes: [{
            // display: false,
            gridLines: {
                display: true,
                lineWidth: '4px',
                color: 'rgba(0, 0, 0, .2)',
                zeroLineColor: 'transparent'
            },
            ticks: $.extend({
                beginAtZero: true,
                suggestedMax: 200
            }, ticksStyle)
            }],
            xAxes: [{
            display: true,
            gridLines: {
                display: false
            },
            ticks: ticksStyle
            }]
        }
        }
    })
    // Location Stats starts here
    var location_hours = [], location_schdeuled_patients = [], locations = [], 
    location_schdeuled_patients_new = [], location_schdeuled_patients_fu = [], 
    location_schdeuled_patients_canceled = [], location_schdeuled_patients_no_show = [], 
    location_schdeuled_patients_new_no_show = [];
    var locationStatsData = JSON.parse($('#pastMonthsLocationStats').val());
    $.each(locationStatsData, function(index, locationSt){
        
        location_hours.push(locationSt.hours); 
        location_schdeuled_patients.push(locationSt.scheduled); 
        location_schdeuled_patients_new.push(locationSt.new); 
        location_schdeuled_patients_fu.push(locationSt.follow_up); 
        location_schdeuled_patients_canceled.push(locationSt.canceled); 
        location_schdeuled_patients_no_show.push(locationSt.no_show); 
        location_schdeuled_patients_new_no_show.push(locationSt.no_show_new); 
        
        if(locationSt.name.length < 12) locations.push(locationSt.name); 
        else if(typeof(locationSt.name.split(' ')[1]) != "undefined") 
            locations.push(locationSt.name.split(' ')[0]+' '+locationSt.name.split(' ')[1].substr(0,2)+'.'); 
        
        else    locations.push(locationSt.name.split(' ')[0]); 
        
    });
    var $patientByLocation = $('#patients-by-location-chart')
    var patientByLocation = new Chart($patientByLocation, {
        data: {
        labels: locations, //months
        datasets: [
            // {
            // label: 'Hours',
            // type: 'line',
            // data:provider_hours,// past six months active providers data
            // backgroundColor: 'transparent',
            // borderColor: '#007bff',
            // pointBorderColor: '#007bff',
            // pointBackgroundColor: '#007bff',
            // fill: false
            // // pointHoverBackgroundColor: '#007bff',
            // // pointHoverBorderColor    : '#007bff'
            // },
            {
                label: 'Hours',
                type: 'line',
                data: location_hours,
                backgroundColor: 'tansparent',
                borderColor: '#7a6f0cff',
                pointBorderColor: '#7a6f0cff',
                pointBackgroundColor: '#7a6f0cff',
                fill: false,
                //  stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients',
                type: 'line',
                data: location_schdeuled_patients,
                backgroundColor: 'tansparent',
                borderColor: '#007bff',
                pointBorderColor: '#007bff',
                pointBackgroundColor: '#007bff',
                fill: false,
                //  stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'New Patients',
                type: 'bar',
                data: location_schdeuled_patients_new,
                backgroundColor: 'tansparent',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients Follow-up',
                type: 'bar',
                data: location_schdeuled_patients_fu,
                backgroundColor: 'lightblue',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            {
                label: 'Patients No Show New',
                type: 'bar',
                data: location_schdeuled_patients_new_no_show,
                backgroundColor: 'red',
                borderColor: '#ced4da',
                 stack: 'Stack 0',
            },
            {
                label: 'Patients No Show',
                type: 'bar',
                data: location_schdeuled_patients_no_show,
                backgroundColor: 'orange',
                borderColor: '#ced4da',
                 stack: 'Stack 0',
            },
            {
                label: 'Patients Canceled',
                type: 'bar',
                data: location_schdeuled_patients_canceled,
                backgroundColor: 'pink',
                borderColor: '#ced4da',
                pointBorderColor: '#ced4da',
                pointBackgroundColor: '#ced4da',
                fill: false,
                 stack: 'Stack 0',
                // pointHoverBackgroundColor: '#ced4da',
                // pointHoverBorderColor    : '#ced4da'
            },
            
            
            
        ]
        },
        options: {
             responsive: true,
        maintainAspectRatio: false,
            tooltips: {
                mode: mode,
                intersect: intersect
            },
        hover: {
            mode: mode,
            intersect: intersect
        },
        legend: {
            // display: false
        },
        scales: {
            yAxes: [{
            // display: false,
            gridLines: {
                display: true,
                lineWidth: '4px',
                color: 'rgba(0, 0, 0, .2)',
                zeroLineColor: 'transparent'
            },
            ticks: $.extend({
                beginAtZero: true,
                suggestedMax: 200
            }, ticksStyle)
            }],
            xAxes: [{
            display: true,
            gridLines: {
                display: false
            },
            ticks: ticksStyle
            }]
        }
        }
    })
}// end if to verify the existence of data and service feedacks div.

  })