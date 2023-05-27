import React, { useState, useEffect } from 'react';
import './App.css';
import "react-datepicker/dist/react-datepicker.css";
import DatePicker from 'react-datepicker';
import { format } from 'date-fns';

let startTime = 7 * 60;
let endTime = 22 * 60;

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
                'Authorization': 'Basic ' + btoa('admin:admin'),
            }
        })
            .then((response) => response.json())
            .then((sails) => {
                setDocks([...new Set(sails.map(sail => sail.dock_name))]); // Extract distinct dock names
                setListOfSails(sails.map(sail => ({
                    boat: sail.label,
                    time: new Date(sail.departure_time).getHours() * 60,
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
                <table border={1} style={{borderCollapse: 'collapse'}}>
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
                                        {boat ? <div className='occupied'>{boat}</div> : null}
                                    </td>
                                );
                            })}
                        </tr>
                    ))}
                    </tbody>
                </table>
            </header>
        </div>
    );
}

export default App;
