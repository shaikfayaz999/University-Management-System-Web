# University Management System (UTMS)

## Project Description

This is a web-based University Timetable Management System (UTMS) built to help colleges manage their daily academic activities more easily. Instead of using pen and paper or messy spreadsheets, this system lets the admin create timetables, assign subjects to teachers, and track student attendance — all from one place.

The project was built because managing timetables and attendance manually in a college is a big headache. There are multiple classes, dozens of subjects, many teachers, and hundreds of students. Keeping track of who teaches what, when, and in which room gets confusing very fast. This system solves that by putting everything online.

It also includes a face recognition feature for attendance. Teachers can take a group photo of the class, and the system will automatically figure out which students are present by recognizing their faces.

## Features

- **Timetable creation** – HOD/Admin can create timetables by selecting semester, class, room, subjects, and faculty.
- **Faculty management** – Add faculty members and assign them to specific subjects and classes.
- **Student management** – Add or remove students and assign them to a semester, class, and room.
- **Attendance tracking** – Faculty can mark attendance for their classes. Students can view their attendance percentage.
- **Face recognition attendance** – Take a photo of the class and the system marks attendance automatically using face detection.
- **Role-based login** – Three separate logins for Admin/HOD, Faculty, and Students, each with different access.
- **Offline support (PWA)** – The app can be installed on a phone and works even without internet for some pages.
- **Password recovery** – Forgot your password? You can reset it via email.

## Technologies Used

- **Backend:** PHP (no framework), MySQL database
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Face Recognition:** Python, Flask, OpenCV, InsightFace
- **Database Hosting:** InfinityFree (MySQL)
- **Authentication:** Firebase (configured), plus custom PHP-based login
- **Other:** PHPMailer (for password reset emails), Cloudinary (for image upload), PWA service worker for offline support

## Project Structure

Here's a quick look at the important files and folders:

```
UniversityManagementSystemWeb/
│
├── index.html                 # Homepage / landing page
├── login1.html                # Login page (choose role)
├── signin1.html               # Sign-up page (choose role)
│
├── adlogin.html               # Admin login page
├── adsignin.html              # Admin signup page
├── faclogin.html              # Faculty login page
├── facsignin.html             # Faculty signup page
├── stulogin.html              # Student login page
├── stusignin.html             # Student signup page
│
├── hodlog.html                # HOD dashboard (select semester/class/room)
├── hodCT1.html                # HOD timetable creation – manage subjects
├── hodCT2.html                # HOD timetable creation – assign faculty
├── hodCT3.html                # HOD timetable creation – view timetable
│
├── staff1.html                # Faculty dashboard
├── staff2.html                # Faculty timetable view
├── staff3.html                # Faculty extra features
├── faclog.html                # Faculty attendance marking page
├── biometric_faclog.html      # Face recognition attendance page
│
├── stu1.html                  # Student dashboard
├── stuatt.html                # Student attendance view
├── stulog.html                # Student timetable view
│
├── styles.css                 # All the styling
├── db_connect.php             # Database connection settings
├── firebase.js                # Firebase configuration
│
├── *.php                      # Backend PHP files for all operations
│
├── face_recognition_api/      # Python Flask API for face recognition
│   ├── app.py
│   └── requirements.txt
│
├── detect_faces.py            # Python script for face detection
├── generate_embeddings.py     # Python script for face data generation
│
├── pwa/                       # PWA files (offline support)
│   ├── manifest.json
│   ├── offline.html
│   └── pwabuilder-sw.js
│
└── uploads/students/          # Student photo uploads
```

## Installation

### For the web app:

1. Install a local server like **XAMPP** or **WAMP** (or use any PHP hosting).

2. Copy all the project files into your server's root folder (e.g., `htdocs` for XAMPP).

3. Open `db_connect.php` and update the database details:

   ```php
   $servername = "your_server_name";
   $username   = "your_db_username";
   $password   = "your_db_password";
   $dbname     = "your_database_name";
   ```

4. Create a MySQL database with the name you used above. You will need to create the required tables (the PHP files expect tables like `admin`, `faculty`, `student`, `subjects`, `timetable`, `attendance`, etc.).

5. Start Apache and MySQL from your control panel (XAMPP/WAMP).

6. Open your browser and go to `http://localhost/UniversityManagementSystemWeb/`.

### For face recognition (optional):

1. Go to the `face_recognition_api` folder.

2. Install the required Python libraries:

   ```bash
   pip install -r requirements.txt
   ```

3. Run the Flask API:

   ```bash
   python app.py
   ```

   The API will start on `http://127.0.0.1:5000`.

## How to Use

1. Open the homepage (`index.html`) and click on **Login** or **Sign Up**.

2. Choose your role — **Admin**, **Faculty**, or **Student**.

3. **Sign up** if you don't have an account yet, or **log in** if you do.

4. Depending on your role:

   - **Admin/HOD**: Select a semester, class, and room. Then add subjects, assign faculty members, and generate a timetable.
   - **Faculty**: View your assigned timetable, mark attendance for your classes (manually or using face recognition).
   - **Student**: View your timetable and check your attendance record.

## User Roles

**Admin / HOD**
- Can create and manage timetables
- Can add or remove subjects, faculty, and students
- Can assign faculty to subjects and classes
- Can start or end a semester

**Faculty**
- Can view their personal timetable
- Can mark attendance for the classes assigned to them
- Can use biometric (face recognition) to mark attendance

**Student**
- Can view their class timetable
- Can check their attendance percentage subject-wise

## Screenshots

*(You can add screenshots here later to show how the app looks. For example: homepage, login page, timetable view, attendance page, etc.)*

## Future Improvements

- **PDF export** – Download timetable or attendance report as a PDF.
- **Notifications** – Send email or SMS alerts to students about low attendance.
- **Mobile app** – Build a proper mobile app using the same backend.
- **Real-time updates** – Use WebSockets so timetables update instantly without refreshing.
- **Better UI** – Improve the design to look more modern and clean.

## Author

**Vaishnavi Dasyam**  
Email: dasyam.vaishnavi12@gmail.com  
Department of CSE, JNTUH, Hyderabad
