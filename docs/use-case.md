## Use Case: FAQ Bot for Departments/Organization Users

### Actors

- **Staff/Users:** Factory workers, office staff, and new hires.
- **Admin/Department Head:** Manages FAQ content for their department.
- **Super Admin/IT:** Oversees system setup, migrations, and maintenance.

### Scenario

1. **User Interaction:**
   - Staff visits the FAQ Bot portal (web).
   - User asks a question in Bahasa Malaysia or English.
   - Bot searches the department’s FAQ database for an answer.
   - If FAQ is found, bot displays the approved answer.
   - If not found, bot uses Ollama AI (Gemma3:1b model) to generate a fallback response.
   - Bot marks AI-generated answers and logs them for review.

2. **Admin Management:**
   - Admin logs into the backend.
   - Admin adds, edits, or removes FAQs for their department.
   - Admin reviews analytics (popular questions, unanswered queries).
   - Admin reviews AI-generated answers and can save relevant ones as new FAQs.

3. **System Initialization:**
   - Super Admin runs migration and seeder scripts to onboard new departments.
   - Initial FAQs are populated from seed data.
   - Super Admin manages department and user roles.

### Preconditions

- FAQ database is seeded and up-to-date.
- Ollama service is running and accessible.
- System locale supports BM and EN.

### Postconditions

- Staff receives quick, accurate, and localized answers.
- Admins efficiently manage and improve department FAQs.
- System tracks and analyzes FAQ usage and gaps.

### Extensions

- Integration with other internal systems (future).
- Expanded language support (future).
