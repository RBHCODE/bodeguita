import React, { useState, useEffect } from 'react';
import './App.css';
import "react-datepicker/dist/react-datepicker.css";
import DatePicker from 'react-datepicker';
import { format } from 'date-fns';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import resourceTimeGridPlugin from '@fullcalendar/resource-timegrid';

let startTime = 7 * 60;
let endTime = 22 * 60;

const resources = [
        { id: 'a', title: 'Dock A1' },
        { id: 'b', title: 'Dock A2'},
        { id: 'c', title: 'Dock A3' },
       
      ];
const events = [
  {
    id: 1,
    title: 'Boat 1',
    start: '2023-06-02T10:00:00',
    end: '2023-02-02T10:30:00',
    resourceIds: ['a'],
  },
  {
    id: 2,
    title: 'Boat 2',
    start: '2023-06-02T07:00:00',
    end: '2023-06-02T07:30:00',
     resourceIds: ['b'],
  },
  { id: 3, title: 'event 3', start: '2021-06-17', end: '2021-06-20' },
];



/**
 * Convert from time in format 4:00pm to minutes
 */
function fromTimeToMinutes(time) {
    // Split the time into hours and minutes
    const timeParts = time.split(':');
    let hours = parseInt(timeParts[0]);

    // Extract the minutes
    const minutes = parseInt(timeParts[1].substr(0, 2));

    // Check if it's AM or PM
    const isPM = timeParts[1].substr(2).toLowerCase() === 'pm';

    // Convert hours to 24-hour format
    if (hours === 12 && !isPM) {
        hours = 0;
    } else if (hours < 12 && isPM) {
        hours += 12;
    }

    // Calculate the total minutes
    const totalMinutes = (hours * 60) + minutes;

    return totalMinutes;
}



function App() {
    const [docks, setDocks] = useState([]);
    const [listOfSails, setListOfSails] = useState([]);
    const [selectedDate, setSelectedDate] = useState(new Date());

    useEffect(() => {
        const formattedDate = format(selectedDate, 'yyyy-MM-dd');
        fetch(`/api/sails?_format=json&departure_time=${formattedDate}`, {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                //TODO: This should be from the user session
                'Authorization': 'Basic ' + btoa('admin:admin'),
            }
        })
            .then((response) => response.json())
            .then((sails) => {
                setDocks([...new Set(sails.map(sail => sail.dock_name))]); // Extract distinct dock names
                console.info("Setting sails")
                setListOfSails(sails.map(sail => ({
                    boat: sail.label,
                    time: fromTimeToMinutes(sail.departure_time),
                    dock: sail.dock_name,
                    waitingTime: parseInt(sail.wait_time),
                })));
            });
    }, [selectedDate]);

    function generateTimeSlots() {
        let slots = [];
        for (let time = startTime; time <= endTime; time += 30) {
            slots.push(time);
        }
        return slots;
    }

    function findBoatAt(dock, time) {
        for (let sail of listOfSails) {
            if (sail.dock === dock && sail.time === time) {
                return sail.boat;
            }
        }
        return null;
    }

    const timeSlots = generateTimeSlots();

    return (
        <div className='App'>
            <header className='App-header'>
                <DatePicker selected={selectedDate} onChange={date => setSelectedDate(date)} />
                {/* <table border={1} style={{borderCollapse: 'collapse'}}>
                    <thead>
                    <tr>
                        <th>Time/Dock</th>
                        {docks.map((dockName, i) => (
                            <th key={`dock-${i + 1}`}>{dockName}</th>
                        ))}
                    </tr>
                    </thead>
                    <tbody>
                    {timeSlots.map((time) => (
                        <tr key={`time-${time}`}>
                            <td>
                                {Math.floor(time / 60)}:{time % 60 === 0 ? '00' : '30'}
                            </td>
                            {docks.map((dockName, i) => {
                                const boat = findBoatAt(dockName, time);
                                return (
                                    <td key={`dock-${i + 1}-time-${time}`}>
                                        <div className="slot">
                                        {boat ? <div className='occupied'>{boat}</div> : null}
                                        </div>
                                    </td>
                                );
                            })}
                        </tr>
                    ))}
                    </tbody>
                </table> */}
            </header>
            
             <FullCalendar
        schedulerLicenseKey = 'CC-Attribution-NonCommercial-NoDerivatives'
        plugins={[dayGridPlugin, timeGridPlugin, interactionPlugin,resourceTimeGridPlugin]}
        initialView="resourceTimeGridDay"
        headerToolbar={{
          center: 'dayGridMonth,timeGridWeek,resourceTimeGridDay new',
        }}
        
        customButtons={{
          new: {
            text: 'new',
            click: () => console.log('new event'),
          },
        }}
        events={events}
        resources = {resources}
        eventColor="red"
        nowIndicator
        dateClick={(e) => console.log(e.dateStr)}
        eventClick={(e) => console.log(e.event.id)}
      />
        </div>
    );
}

export default App;
