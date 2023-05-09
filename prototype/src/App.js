import React from 'react';
import './App.css';

let numberOfDocks = 9;

let startTime = 7 * 60;
let endTime = 22 * 60;

let listOfSails = [
  {
    boat: 'Maria',
    time: 18 * 60,
    dock: 1,
    waitingTime: 30,
  },
  {
    boat: 'Jesus',
    time: 18 * 60,
    dock: 2,
    waitingTime: 30,
  },
  {
    boat: 'Joseph',
    time: 17 * 60 + 30,
    dock: 2,
    waitingTime: 30,
  },
  {
    boat: 'El Diablo',
    time: 8 * 60,
    dock: 1,
    waitingTime: 30,
  },
  {
    boat: 'Zeus',
    time: 10 * 60,
    dock: 3,
    waitingTime: 30,
  },
  {
    boat: 'Rah',
    time: 12 * 60,
    dock: 5,
    waitingTime: 30,
  },
];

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

function App() {
  const timeSlots = generateTimeSlots();

  return (
      <div className='App'>
        <header className='App-header'>
          <table border={1} style={{borderCollapse: 'collapse'}}>
            <thead>
            <tr>
              <th>Time/Dock</th>
              {Array.from({ length: numberOfDocks }, (_, i) => (
                  <th key={`dock-${i + 1}`}>Dock {i + 1}</th>
              ))}
            </tr>
            </thead>
            <tbody>
            {timeSlots.map((time) => (
                <tr key={`time-${time}`}>
                  <td>
                    {Math.floor(time / 60)}:{time % 60 === 0 ? '00' : '30'}
                  </td>
                  {Array.from({ length: numberOfDocks }, (_, i) => {
                    const boat = findBoatAt(i + 1, time);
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
