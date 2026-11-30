# Test plan

Run these tests locally and record the actual result/date before submission.

| ID | Test | Expected result | Actual result |
|---|---|---|---|
| T01 | Open homepage | Home page loads without PHP errors | Not run |
| T02 | Register with valid name and PIN | Unique Visitor ID created | Not run |
| T03 | Register with invalid PIN | Validation message shown | Not run |
| T04 | Login with correct Visitor ID/PIN | Personal gallery opens | Not run |
| T05 | Login with incorrect PIN | Access denied | Not run |
| T06 | Upload valid JPG/PNG/WEBP under 5 MB | Photo stored and metadata created | Not run |
| T07 | Upload unsupported file type | File rejected | Not run |
| T08 | Upload file larger than 5 MB | File rejected | Not run |
| T09 | Open personal gallery as another visitor | Other visitor's photos are inaccessible | Not run |
| T10 | Open shared slideshow | Consented photos play in FIFO order | Not run |
| T11 | Upload another consented photo | It appears after feed refresh | Not run |
| T12 | Submit deletion request | Request appears in admin queue | Not run |
| T13 | Admin approves deletion | Photo record and file are removed | Not run |
| T14 | Access admin page without login | Redirected to admin login | Not run |
| T15 | Resize browser to mobile width | Layout remains usable | Not run |

## Manual test procedure
1. Import `database/guest_gallery.sql`.
2. Create the first administrator and remove the setup page.
3. Register two test visitors using different names and PINs.
4. Upload photos for both visitors and verify ownership in My Gallery.
5. Open slideshow in a separate browser tab and verify queue order.
6. Submit a deletion request and approve it from the admin dashboard.
7. Record screenshots and actual results. Do not mark tests passed until they have been run.
