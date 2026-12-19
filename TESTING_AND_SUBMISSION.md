# Final project setup and evidence
Copy this folder to XAMPP htdocs/mars-project (back up existing files first). Start Apache and MySQL. Use your existing red_horizon_mars database. The original schema was not supplied; verify tour_id, tour_name, price and duration column mappings before recording. No sample records are invented. Internet access is required for the jQuery CDN. Open http://localhost/mars-project/index.php. For employee login follow the earlier Assignment 4.2 setup; remove setup_employee.php after use and do not publish demo credentials.

## Testing strategy (record actual outcomes, not assumed passes)
| Area | Test | Expected | Actual |
|---|---|---|---|
| Reliability | Submit empty booking | Browser blocks | Pending |
| Reliability | Invalid tour-details.php?id=invalid | Friendly unavailable page | Pending |
| Reliability | Stop MySQL and reload tours | Friendly error; navigation remains | Pending |
| Accuracy | Compare tour cards to phpMyAdmin | Names, duration and prices match | Pending |
| Accuracy | Open schedule-data.php | Valid JSON; first of next applicable month at 10 AM | Pending |
| Accuracy | Submit valid booking | Correct tour, month, travellers and reference | Pending |
| UI | Search, price filter, reset | Cards and count update without reload | Pending |
| UI | Narrow browser and navigate | Readable layout and working links | Pending |

## Video (under 5 minutes)
0:00 Home and navigation; 0:35 Tours, search/filter/reset and database comparison; 1:25 details, fleet and about; 2:05 schedule and JSON; 2:40 invalid and valid booking; 3:35 mobile layout and invalid tour ID; 4:05 database outage and recovery; finish before 5:00. Capture actual results.

## GitHub
Copy final source into existing repository, exclude credentials and setup_employee.php, then git add ., git commit -m "Complete Red Horizon final project", git push. Submit actual repository URL and video. No video or GitHub upload has been performed here.
