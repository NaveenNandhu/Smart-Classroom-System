# Smart Classroom Attendance System

Hey! This is a project I built for automating classroom attendance using an ESP32-CAM and face recognition. It basically hooks up a camera to a classroom, checks the timetable, and marks students present if they are there at the start and end of the class.

## What it does
- **Smart Attendance:** Connects to the timetable. It only marks someone "Present" if they are spotted in the first 15 mins AND the last 15 mins. Otherwise it throws a "Partial" or "Absent".
- **Real-Time Tracking:** Uses `face-api.js` on the browser to handle the heavy lifting. The ESP32 just streams the video.
- **Timetable:** Add your daily class schedules. The camera uses this to know what class is running.
- **Dashboard:** Shows live occupancy, active sessions, and logs.
- **Analytics:** Basic tables to see exact presence status.

## Tech Stack
- **Hardware:** ESP32-CAM (just runs a basic MJPEG Stream)
- **Frontend:** HTML, JS, Tailwind CSS, face-api.js
- **Backend:** PHP (vanilla)
- **Database:** MySQL

## Folder Structure
```text
/api                - All the PHP backend scripts
/assets             - CSS and placeholder images
/database           - Contains the sql dump file
/docs               - Setup instructions
/esp32              - The arduino sketch for the camera
/frontend           - HTML files for the dashboard
```

Check out `SETUP.md` to see how to run this locally.
