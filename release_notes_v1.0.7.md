# Release Notes v1.0.7

## Changes
- Implemented "Walk-in Customer" vs "Online Customer" dropdown in POS New Sale.
- Updated POS logic to handle online customer type correctly.
- Enhanced `in-stock/{category}` and `pre-order/{category}` pages:
    - Added search functionality (search by name or barcode).
    - Improved stock visibility logic to account for product variants (products with 0 main stock but available variants now show as in-stock).
    - Removed `is_active` restriction to ensure all inventory is visible regardless of active status.
    - Increased pagination from 12 to 24 items per page.
- Updated `/products/in-stock` route to support variant-aware stock checks and display inactive products with stock.
- **Cloudinary Integration**:
    - Product images and Brand Logo are now stored in Cloudinary instead of local storage.
- **Brand Settings UI Improvements**:
    - Added instant image preview for Brand Logo upload.
    - Converted Brand Logo upload input to a clickable card with drag-and-drop styling.
    - Integrated **SweetAlert** for Brand Logo deletion confirmation.
- **Product Management Improvements**:
    - Improved Product Image upload:
        - Files are now **appended** to the list (multi-upload support) instead of replacing existing selections.
        - Upload area is now a fully clickable card.
        - Added ability to remove newly uploaded (preview) images individually before saving.
