# AI interaction log

> Keep this log truthful. Add the actual prompts used, the output you received, the mistake you noticed, and how you verified the fix. Do not claim an AI mistake occurred unless you observed it.

## Initial project planning
- **Prompt:** Help plan an assignment-compliant Visitor Photo Slideshow web application.
- **Decision:** PHP, MySQL, HTML, CSS and JavaScript on XAMPP; include visitor accounts, consent, upload, slideshow, admin and required documentation.

## Implementation prompts
1. **Prompt:** Generate a PHP/MySQL visitor registration flow with a generated visitor code and hashed PIN.
   - **Review to perform:** Confirm prepared statements, server-side validation and hashed PIN storage.
2. **Prompt:** Generate a multi-photo upload handler with file size, extension, MIME and image validation.
   - **Review to perform:** Test valid and invalid files and inspect server-side file storage.
3. **Prompt:** Generate a consent-aware FIFO slideshow endpoint and display page.
   - **Review to perform:** Confirm non-consented images are never included or served.
4. **Prompt:** Generate admin photo management and visitor deletion-request handling.
   - **Review to perform:** Confirm admin-only access and correct photo-file deletion.
5. **Prompt:** Generate project documentation and a manual test plan.
   - **Review to perform:** Compare documentation with actual implementation and revise mismatches.

## Mistake tracking
- **Mistake 1:** To be filled only after a real AI-generated defect is found. Record the incorrect output, how it was detected, the correction, and the retest result.
- **Mistake 2:** To be filled only after a second real AI-generated defect is found. Record the incorrect output, how it was detected, the correction, and the retest result.

## Student reflection
Explain which AI suggestions you accepted or rejected, what you changed yourself, and how you tested each important feature. Replace this note with your own experience before submission.
