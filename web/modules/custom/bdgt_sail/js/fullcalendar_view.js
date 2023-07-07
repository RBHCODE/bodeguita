/**
 * @file
 * Fullcalendar View plugin JavaScript file.
 */

// Jquery wrapper for drupal to avoid conflicts between libraries.
(function ($) {
  var initialLocaleCode = 'en';
  // Dialog index.
  var dialogIndex = 0;
  // Dialog objects.
  var dialogs = [];
  // Date entry clicked.
  var slotDate;

  /**
   * Event render handler
   */
  function eventRender (info) {
     let vtype = info.view.type;
    if(vtype == 'dayGridMonth'){
         let titlem = info.event.extendedProps.titlem;
     return   titlem;
    }
      return { html: info.event.title}
//    let viewIndex = parseInt(this.el.getAttribute("calendar-view-index"));
//    let viewSettings = drupalSettings.fullCalendarView[viewIndex];
//    // Event title html markup.
//    let eventTitleEle = info.el.getElementsByClassName('fc-title');
//    if(eventTitleEle.length > 0) {
//      eventTitleEle[0].innerHTML = info.event.title;
//    }
//    // Event list tile html markup.
//    let eventListTitleEle = info.el.getElementsByClassName('fc-list-item-title');
//    if(eventListTitleEle.length > 0) {
//      if (info.event.url) {
//        eventListTitleEle[0].innerHTML = '<a href="' + info.event.url + '">' + info.event.title + '</a>';
//      }
//      else {
//        eventListTitleEle[0].innerHTML = info.event.title;
//      }
//    }
//    // Modal popup
//    if (viewSettings.dialogModal) {
//      if ($(info.el).is('a')) {
//        $(info.el).addClass('use-ajax');
//        $(info.el).attr('data-dialog-type', 'modal');
//        $(info.el).attr('data-dialog-options', viewSettings.dialog_modal_options);
//        $(info.el).attr('href', $(info.el).attr('href').replaceAll('&amp;', '&'));
//      }
//      else {
//        $(info.el).find('a').each(function(){
//          $(this).attr('data-dialog-type', 'modal');
//          $(this).attr('data-dialog-options', viewSettings.dialog_modal_options);
//          $(this).addClass('use-ajax');
//          $(this).attr('href', $(this).attr('href').replaceAll('&amp;', '&'));
//        });
//      }
//    }
  }
  /**
   * Event resize handler
   */
  function eventResize(info) {
    const end = info.event.end;
    const start = info.event.start;
    let strEnd = '';
    let strStart = '';
    let viewIndex = parseInt(this.el.getAttribute("calendar-view-index"));
    let viewSettings = drupalSettings.fullCalendarView[viewIndex];
    const formatSettings = {
        month: '2-digit',
        year: 'numeric',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: 'UTC',
        locale: 'sv-SE'
      };
    // define the end date string in 'YYYY-MM-DD' format.
    if (end) {
      // The end date of an all-day event is exclusive.
      // For example, the end of 2018-09-03
      // will appear to 2018-09-02 in the calendar.
      // So we need one day subtract
      // to ensure the day stored in Drupal
      // is the same as when it appears in
      // the calendar.
      if (end.getHours() == 0 && end.getMinutes() == 0 && end.getSeconds() == 0) {
        end.setDate(end.getDate() - 1);
      }
      // String of the end date.
      strEnd = FullCalendar.formatDate(end, formatSettings);
    }
    // define the start date string in 'YYYY-MM-DD' format.
    if (start) {
      strStart = FullCalendar.formatDate(start, formatSettings);
    }
    const title = info.event.title.replace(/(<([^>]+)>)/ig,"");;
    const msg = Drupal.t('@title end is now @event_end. Do you want to save this change?', {
      '@title': title,
      '@event_end': strEnd
    });

    if (
        viewSettings.updateConfirm === 1 &&
        !confirm(msg)
    ) {
      info.revert();
    }
    else {
      /**
       * Perform ajax call for event update in database.
       * $.ajax(
       */
      jQuery
        .post(
          drupalSettings.path.baseUrl +
            "sail-calendar-view-event-update",
          {
            eid: info.event.extendedProps.eid,
            entity_type: viewSettings.entityType,
            start: strStart,
            end: strEnd,
            start_field: viewSettings.startField,
            end_field: viewSettings.endField,
            token: viewSettings.token
          }
        )
        .done(function(data) {
             let result = JSON.parse(data);
         if (result.status !== 1) {
            alert("Error: " + result.status);
            info.revert();
          }
        });
    }
  }
  
  // Day entry click call back function.
  function dayClickCallback(info) {
    slotDate = info.dateStr;
  }
  
  // Event click call back function.
  function eventClick(info) {
    slotDate = null;
 
    info.jsEvent.preventDefault();
    let thisEvent = info.event;
    console.log(thisEvent.start);
    let viewIndex = parseInt(this.el.getAttribute("calendar-view-index"));
    let viewSettings = drupalSettings.fullCalendarView[viewIndex];
    let des = thisEvent.extendedProps.des;
    des.replace("EIDTEMP", info.event.id);
    console.log(thisEvent.id);
    // Show the event detail in a pop up dialog.
    if (viewSettings.dialogWindow) {
      let dataDialogOptionsDetails = {};
      if ( des == '') {
        return false;
      }
      const jsFrame = new JSFrame({
        parentElement:info.el,//Set the parent element to which the jsFrame is attached here
      });
      // Position offset.
      let posOffset = dialogIndex * 20;
      // Dialog options.
      let dialogOptions = JSON.parse(viewSettings.dialog_options);
      dialogOptions.left += posOffset + info.jsEvent.pageX;
      dialogOptions.top += posOffset + info.jsEvent.pageY;
      dialogOptions.title = dialogOptions.title ? dialogOptions.title : thisEvent.title.replace(/(<([^>]+)>)/ig,"");
      dialogOptions.html = des;
   
       
    //  dialogOptions.url = '/ajax/bdgt_sail/sail/edit/5';
      //Create window
      
      const htmlButtonListener = (_frame, evt) => {
                const jsFrame = new JSFrame();
                var element = $(evt.target);
                var sid = element.attr('sid');
                 var eid = element.attr('eid');
                var ajaxSettings = {
  url: '/ajax/bdgt_sail/sail/edit/'+sid+'/'+eid,
  dialogType: 'modal',
  
  dialog: { width: 400 , title:'Edit Sail'},
};
var myAjaxObject = Drupal.ajax(ajaxSettings);
myAjaxObject.execute();
               _frame.closeFrame();
            };
            
             const recurrlButtonListener = (_frame, evt) => {
                const jsFrame = new JSFrame();
                var element = $(evt.target);
                let rid = element.attr('rid');
              
                var ajaxSettings = {
  url: '/node/'+rid+'/edit',
  dialogType: 'modal',
  
  dialog: { width: 400 , title:'Edit Recurring Sail'},
};
var myAjaxObject = Drupal.ajax(ajaxSettings);
myAjaxObject.execute();
               _frame.closeFrame();
            };
      dialogs[dialogIndex] = jsFrame.create(dialogOptions);
      dialogs[dialogIndex].on('.sailEditButton', 'click', htmlButtonListener);
       dialogs[dialogIndex].on('.recSailEditButton', 'click', recurrlButtonListener);
      dialogs[dialogIndex].show();
      dialogIndex++;
      $('#sailedit5').on('click', function(){
         // dialogs[dialogIndex].hide();
       
        


return false;
      });

      return false;
    }
    // Open a new window to show the details of the event.
    if (thisEvent.url) {
      let eventURL = new URL(thisEvent.url, location.origin);
      if (eventURL.origin === "null") {
        // Invalid URL.
        return false;
      }
      if (viewSettings.openEntityInNewTab) {
        // Open a new window to show the details of the event.
       window.open(thisEvent.url);
       return false;
      }
      else {
        // Open in same window
        window.location.href = thisEvent.url;
        return false;
      }
    }

    return false;
  }
  
  // Event drop call back function.
  function eventDrop(info) {
   
    const end = info.event.end;
    const start = info.event.start;
    const r = info.event.getResources();
    var resourceIds = r.map(function(resource) { return resource.id });
    let strEnd = '';
    let strStart = '';
    let viewIndex = parseInt(this.el.getAttribute("calendar-view-index"));
    let viewSettings = drupalSettings.fullCalendarView[viewIndex];
    console.log(resourceIds);
    const formatSettings = {
        month: '2-digit',
        year: 'numeric',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: 'UTC',
        locale: 'sv-SE'
      };
    // define the end date string in 'YYYY-MM-DD' format.
    if (end) {
      // The end date of an all-day event is exclusive.
      // For example, the end of 2018-09-03
      // will appear to 2018-09-02 in the calendar.
      // So we need one day subtract
      // to ensure the day stored in Drupal
      // is the same as when it appears in
      // the calendar.
      if (end.getHours() == 0 && end.getMinutes() == 0 && end.getSeconds() == 0) {
        end.setDate(end.getDate() - 1);
      }
      // String of the end date.
      strEnd = FullCalendar.formatDate(end, formatSettings);
    }
    // define the start date string in 'YYYY-MM-DD' format.
    if (start) {
      strStart = FullCalendar.formatDate(start, formatSettings);
    }
    const title = info.event.title.replace(/(<([^>]+)>)/ig,"");
  //  info.event.setProp('title','hello');
    const msg = Drupal.t('@title start is now @event_start and end is now @event_end - Do you want to save this change?', {
      '@title': title,
      '@event_start': strStart,
      '@event_end': strEnd
    });

    if (
        viewSettings.updateConfirm === 1 &&
        !confirm(msg)
    ) {
      info.revert();
    }
    else {
      /**
       * Perform ajax call for event update in database.
       */
      jQuery
        .post(
          drupalSettings.path.baseUrl +
            "sail-calendar-view-event-update",
          {
            eid: info.event.extendedProps.eid,
            eventid: info.event.id,
            entity_type: viewSettings.entityType,
            start: strStart,
            end: strEnd,
            start_field: viewSettings.startField,
            end_field: viewSettings.endField,
            token: viewSettings.token,
            resourse: resourceIds
          }
        )
        .done(function(data) {
            
         //   console.log(data);
   let result = JSON.parse(data);
    // console.log(result.status);
          if (result.status !== 1) {
            alert("Error: " + result.status);
            info.revert();
          }else{
              info.event.setProp('title',result.title); 
              info.event.setExtendedProp('des',result.des );
          }
        });

    }
  }
  
   function sharifFormatDate(date) {
    var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

    if (month.length < 2) 
        month = '0' + month;
    if (day.length < 2) 
        day = '0' + day;

    return [year, month, day].join('-');
}

  function datesRender (info) {
    Drupal.attachBehaviors(info.el);
    console.log(info.el);
//    if ($(info.el).hasClass('fc-timeGridDay-view')){   
//         $(info.el).find(".fc-day-grid").hide();
//         $(info.el).find('.fc-axis.fc-widget-header').text('Hours');
//         $(info.el).find('.fc-axis.fc-widget-header').after("<th>Dock A3</th>");
//         $(info.el).find('.fc-axis.fc-widget-header').after("<th>Dock A2</th>");
//          $(info.el).find('.fc-axis.fc-widget-header').after("<th>Dock A1</th>");
//          $(info.el).find('.fc-day-header').remove();
//        $(info.el).find(".fc-slats .fc-time").after('<td class="fc-widget-content"></td>');
//        $(info.el).find(".fc-slats .fc-time").after('<td class="fc-widget-content"></td>');
//    }
  }
  
  function myviewDisplay( element){
    let currentdate =   sharifFormatDate(element.start);
    $('#edit-filter-start-date').val(currentdate);
    setSection();
  }
  
  const setSection = () =>{
      let sectionName = 'Muelle Alto';
    let sectionId =  $('[name="section_id"]').val();
    if(sectionId != 1){
      sectionName = 'Muelle Bajo';
    }
    $('.fc-alto-button').html('<span class="section-name gray-900">'+sectionName+'</span>');
  }
  function datesDestroy (info) {
    Drupal.detachBehaviors(info.el);
  }
  
  function myslotformat(date){
    // console.log(date.date);
      if (date.date.minute == 0){
        return date.date.hour.toString().padStart(2, '0') + ':00/'+date.date.hour.toString().padStart(2, '0') + ':30';
        
    }
    var hour = date.date.hour +1;
    return date.date.hour.toString().padStart(2, '0') + ':30/'+hour.toString().padStart(2, '0') + ':00';
  }
  
  
function formatAMPM(date) {
  
  var hours = date.hour;
  var minutes = date.minute;
  var ampm = hours >= 12 ? 'pm' : 'am';
  hours = hours % 12;
  hours = hours ? hours : 12; // the hour '0' should be '12'
  minutes = minutes < 10 ? '0'+minutes : minutes;
  var strTime = hours + ':' + minutes + ' ' + ampm;
  return strTime;
}

  // Build the calendar objects.
  function buildCalendars() {
    $('.js-drupal-fullcalendar')
    .each(function() {              
      let calendarEl = this;
      let viewIndex = parseInt(calendarEl.getAttribute("calendar-view-index"));
      let viewSettings = drupalSettings.fullCalendarView[viewIndex];
      var calendarOptions = JSON.parse(viewSettings.calendar_options);
     
      

      calendarOptions.eventTimeFormat= { hour12: false, hour: '2-digit', minute: '2-digit' } 
    //    calendarOptions.plugins = ['dayGridPlugin', 'timeGridPlugin', 'interactionPlugin','resourceTimeGridPlugin'];
        
      // Bind the render event handler.
      calendarOptions.eventContent  = eventRender;
      // Bind the resize event handler.
      calendarOptions.eventResize = eventResize;
      // Bind the day click handler.
  //    calendarOptions.dateClick = dayClickCallback;
      // Bind the event click handler.
      calendarOptions.eventClick = eventClick;
      // Bind the drop event handler.
      calendarOptions.eventDrop = eventDrop;
      // Trigger Drupal behaviors when calendar events are updated.
     // calendarOptions.datesRender = datesRender;
      // Trigger Drupal behaviors when calendar events are destroyed.
  //    calendarOptions.datesDestroy = datesDestroy;
      calendarOptions.slotLabelFormat = myslotformat;
      calendarOptions.datesSet = myviewDisplay;
      calendarOptions.slotLabelInterval = '00:30:00';
      calendarOptions.eventSources = [

    // your event source
    {
      url: '/sail-calendar-get-events', // use the `url` property
    
      method: 'POST',
      extraParams: function() {
            /*
              Here we will grab the values of each of our filter input
              These will then be sent to the server
            */
            return {
                filter_boat: $('[name="boat_id"]').val(),
                filter_operator: $('[name="operator_id"]').val(),
            };
        }// an option!
    }

    // any other sources...

  ];
  
   calendarOptions.resources = {
    url: '/sail-calendar-get-docks',
    method: 'POST',
    extraParams: function() {
            /*
              Here we will grab the values of each of our filter input
              These will then be sent to the server
            */
            return {
                filter_section: $('[name="section_id"]').val(),
              
            };
        }// an option!
  };
      // Language select element.
      var localeSelectorEl = document.getElementById('locale-selector-' + viewIndex);
      // Allow passing a default date via query string.
      const params = (new URL(document.location)).searchParams;
      const initialDate = params.get('initialDate')
      if (initialDate) {
        calendarOptions.defaultDate = initialDate;
      }
      // Initial the calendar.
      if (calendarEl) {
        if (drupalSettings.calendar) {
          drupalSettings.calendar[viewIndex] = new FullCalendar.Calendar(calendarEl, calendarOptions);
        }
        else {
          drupalSettings.calendar = [];
          drupalSettings.calendar[viewIndex] = new FullCalendar.Calendar(calendarEl, calendarOptions);
      }
        let calendarObj = drupalSettings.calendar[viewIndex];
        calendarObj.render();
        // Language dropdown box.
        if (viewSettings.languageSelector) {
          // build the locale selector's options
          calendarObj.getAvailableLocaleCodes().forEach(function(localeCode) {
            var optionEl = document.createElement('option');
            optionEl.value = localeCode;
            optionEl.selected = localeCode == calendarOptions.locale;
            optionEl.innerText = localeCode;
            localeSelectorEl.appendChild(optionEl);
          });
          // when the selected option changes, dynamically change the calendar option
          localeSelectorEl.addEventListener('change', function() {
            if (this.value) {
              let viewIndex = parseInt(this.getAttribute("calendar-view-index")); 
              drupalSettings.calendar[viewIndex].setOption('locale', this.value);
            }
          });
        }
        else if (localeSelectorEl){
          localeSelectorEl.style.display = "none";
        }
        
        // Double click event.
        calendarEl.addEventListener('dblclick' , function(e) {
          let viewIndex = parseInt(this.getAttribute("calendar-view-index"));
          let viewSettings = drupalSettings.fullCalendarView[viewIndex];
          // New event window can be open if following conditions match.
          // * The new event content type are specified.
          // * Allow to create a new event by double click.
          // * User has the permission to create a new event.
          // * The add form for the new event type is known.
          if (
              slotDate &&
              viewSettings.eventBundleType &&
              viewSettings.dblClickToCreate &&
              viewSettings.addForm !== ""
            ) {
              // Open a new window to create a new event (content).
              window.open(
                  drupalSettings.path.baseUrl +
                  viewSettings.addForm +
                  "?start=" +
                  slotDate +
                  "&start_field=" +
                  viewSettings.startField +
                  "&destination=" + window.location.pathname,
                "_blank"
              );
            }

        });
      }
    });
    
    $('.fc-timegrid-axis-frame').text('Hours');
    $('.fc-scrollgrid-sync-inner').prepend('<i class="bi bi-window-dock"></i>');
    
    // Set Section name 
   
  }
  
  // document.ready event does not work with BigPipe.
  // The workaround is to ckeck the document state
  // every 100 milliseconds until it is completed.
  // @see https://www.drupal.org/project/drupal/issues/2794099#comment-13274828
  var checkReadyState = setInterval(function() {
    if (
        document.readyState === "complete" &&
        $('.js-drupal-fullcalendar').length > 0
        ) {
      clearInterval(checkReadyState);
      // Build calendar objects.
      buildCalendars();
      $('#optWeek').on('click', function(e){
          e.preventDefault();
          $('.fc-timeGridWeek-button').trigger('click');
      });
      
      $('#optMonth').on('click', function(e){
          e.preventDefault();
          $('.fc-dayGridMonth-button').trigger('click');
      });
      
      $('#optDay').on('click', function(e){
          e.preventDefault();
          $('.fc-resourceTimeGridDay-button').trigger('click');
      })
 
      
    }
  }, 100);
  
  // After an Ajax call, the calendar objects need to rebuild,
  // to reflect the changes, such as Ajax filter.
  $( document ).ajaxComplete(function( event, request, settings ) {    
    // Remove the existing calendars except updating Ajax events.
    if (
        drupalSettings.calendar &&
        settings.url !== '/sail-calendar-view-event-update' &&
        settings.url.indexOf('_wrapper_format=drupal_modal') < 0
        ) {
      // Rebuild the calendars.
      drupalSettings.calendar.forEach(function(calendar) {
      //  calendar.destroy();
      });
      //Re-build calendars.
     // buildCalendars();
    }
  });
  
   $.fn.uploadToS3 = function(s,p,r,d) {
    // Your code here.
    console.log('hellos3');
   var event =  drupalSettings.calendar[0].getEventById( s );
   event.setProp('title', p); 
   event.setResources(r);
   event.setExtendedProp('des',d );

  };
  
     $.fn.refreshCalendar = function(b,o, s='') {
    // Your code here.
   $('[name="boat_id"]').val(b);
   $('[name="operator_id"]').val(o);
  // if(s)  $('[name="section_id"]').val(s);
   drupalSettings.calendar[0].refetchResources();
  drupalSettings.calendar[0].refetchEvents();
   setSection();
  };
  
    $.fn.refreshDateCalendar = function(b,o,d) {
    // Your code here.
    console.log(d);
   $('[name="boat_id"]').val(b);
   $('[name="operator_id"]').val(o);
   
  drupalSettings.calendar[0].gotoDate(d);
  };



   $.fn.sailTestEvent = function(values, sail) {
    // Your code here.
    
    console.log(values);
   
   console.log(sail);
            
          
   
  };
  
  $.fn.sailCreateEvent = function(s) {
    // Your code here.
    
//    console.log(start);
//    console.log(end);
//     console.log(sid);
//       var date = drupalSettings.calendar[0].getDate();
//         console.log("The current date of the calendar is " + date.toISOString());
//     drupalSettings.calendar[0].addEvent({
//        id: sid,
//        eid: sid,
//        title: title,
//        start: start,
//         end: end,
//        des: des,
//        resourceIds:r,
//            });

 drupalSettings.calendar[0].refetchEvents();
            
          
   
  };
  
  
  
})(jQuery, Drupal);
