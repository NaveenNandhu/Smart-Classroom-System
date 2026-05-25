# How to run this project

Follow these steps to get everything working on your local machine.

## 1. Database
1. Make sure you have XAMPP or WAMP installed.
2. Open phpMyAdmin.
3. Import `database/database.sql`.
4. If your root password isn't empty, go to `api/config/db_connect.php` and change the `$pass` variable.

## 2. Setting up the ESP32-CAM
1. Open up Arduino IDE.
2. If you haven't used ESP32 before, add `https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json` to your preferences.
3. Install the ESP32 boards from the Boards Manager.
4. Select **AI Thinker ESP32-CAM**.
5. Open `esp32/esp32_cam_stream/esp32_cam_stream.ino`.
6. Update the wifi credentials:
   ```cpp
   const char* ssid = "your_wifi_name";
   const char* password = "your_wifi_password";
   ```
7. Flash it using an FTDI module (remember to pull GPIO0 to ground during upload!).
8. Open the Serial monitor (115200 baud), hit the reset button, and copy the IP address it gives you.

## 3. Running the App
1. Move the whole project folder into `htdocs` (if using XAMPP) or `www` (WAMP).
2. Go to `http://localhost/face-recognition-system/frontend/index.html` in Chrome/Edge.

## 4. Usage
1. **Add Students:** Head over to the "Students" page. Click "Enroll" and it will open your laptop webcam. Scan the face and fill in the details.
2. **Add a Class:** Go to the "Timetable" tab and create a class session that matches your current time so you can test it.
3. **Start Camera:** Go to the "Live Surveillance" page. Paste your ESP32 IP address (make sure to include `:81/stream` at the end like `http://192.168.1.100:81/stream`). 
4. Click Connect. The browser will download the face-api models and start scanning. As long as the class session is active, it will log attendance to the DB!
