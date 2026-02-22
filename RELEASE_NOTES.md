# Release Notes

## [v1.0.5] - 2026-01-27

### 🚀 New Features & Enhancements
*   **Role Management Overhaul**:
    *   Added **Create New Role** functionality with granular permission assignment.
    *   Improved UI for Role Management with responsive tables and modals.
    *   Integrated dynamic role fetching in **Create Employee** form, ensuring newly created roles are immediately available.
    *   Implemented **RolePermissionSeeder** to populate initial permissions (view_users, edit_products, etc.).
*   **Global Modal Improvements**:
    *   Standardized modal widths for better responsiveness.
    *   **Mobile-First Design**: Modals now take full width on mobile devices for better usability and auto-adjust on desktop.
    *   Fixed `modalMaxWidth` property not being respected in some components.
*   **Product Management**:
    *   **Relaxed Validation**: Product variants (Color/Size) are now optional during creation and editing, resolving strict validation errors.

### 🐛 Bug Fixes
*   **419 Page Expired Error**:
    *   Implemented `NoCache` middleware to prevent browser caching on authentication pages.
    *   Added `TokenMismatchException` handler to gracefully redirect users to login with a friendly message instead of showing a generic error page.
*   **UI/UX Fixes**:
    *   Added missing padding to **Settings/Profile** and **Admin/Settings** input fields.
    *   Fixed "Undefined variable `$activeTab`" error in **User Management** page.
    *   Added `cursor-pointer` to "Create New Role" button for better interactivity.
    *   Resolved layout issues where modals were breaking other form designs.

### 🛠️ Technical Details
*   **Middleware**: Added `App\Http\Middleware\NoCache` to handle cache-control headers.
*   **Exceptions**: Updated `bootstrap/app.php` to handle session expiration exceptions.
*   **Database**: Updated `RolePermissionSeeder` and `admin.php` routes for dynamic role handling.

---

## [v1.0.0] - Initial Release
*   Initial launch of Shopping with Radhika (SWR) e-commerce platform.
*   Basic Customer and Admin functionalities.
