# Assumptions and design decisions

1. **Visitor identity:** Each new visitor receives a random `GG-XXXXXX` code and creates a 4-digit PIN. The PIN is hashed. A short numeric PIN is convenient but needs rate limiting before public deployment.
2. **Visitor information:** Only a display name is collected; email and phone are outside the assignment scope.
3. **Public display consent:** The visitor must explicitly consent before registration in this starter version. The consent timestamp and choices are stored in `consents`.
4. **Previous photos:** Visitors choose whether they want previous photos included on future visits. This preference is stored on the visitor record. Existing photos remain in the shared display only if their public-display flag is true.
5. **Shared slideshow:** One common FIFO queue is used for all consented photos. Visitor photos remain associated with their visitor account.
6. **Timing:** Each slide remains visible for five seconds. The browser requests updated queue data every ten seconds.
7. **Uploads:** JPG, JPEG, PNG and WEBP are accepted, with a 5 MB per-file limit. Files are checked by extension, MIME type and image decoding.
8. **Storage:** Image files are stored on the local server; MySQL stores metadata and relative paths. Apache `.htaccess` blocks direct access to the uploads folder.
9. **Deletion:** Visitors submit individual-photo deletion requests. An administrator approves or rejects each request. Admin deletion is immediate.
10. **Admin provisioning:** The first admin is created through a one-time setup page, which must be deleted after use.
11. **Concurrency:** MySQL auto-increment IDs and InnoDB are used; each upload is tied to the authenticated visitor ID from the server session.
12. **Local environment:** XAMPP on Windows is the assumed development environment. No hosting provider or live URL is assumed.
13. **Simultaneous uploads:** Requests are processed independently by PHP; server upload limits and database constraints still apply.
14. **Privacy boundary:** The sample app is a classroom project, not a certified secure public service. Public deployment requires rate limiting, HTTPS, stronger monitoring, and review of privacy/legal obligations.
