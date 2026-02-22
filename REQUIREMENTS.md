# Client Requirements Tracking

This document tracks the status of new client requirements for the SimCommerce project.

| ID | Requirement Description | Status / Date Done | Notes |
|:--:|:------------------------|:------------------:|:------|
| 1 | **Dashboard Metrics Update**<br>Remove Daily/Monthly Profit. Add Daily, Monthly, and Yearly Sell & Revenue stats to the dashboard. | Done (2026-02-01) | Replaced profit stats with Sales Count & Revenue. |
| 2 | **Sales Reporting Graph**<br>Add a graph to report sales by date, week, month, and year. | Done (2026-02-02) | Implemented dynamic filtering (Daily, Weekly, Monthly, Yearly, Custom) with real-time Chart.js updates. |
| 3 | **POS Discount Options**<br>Add discount options to POS by fixed amount or percentage. | Done (2026-02-01) | Added Discount Type/Amount fields to Order and POS UI. |
| 4 | **Pre-Order System Improvement**<br>If a product variant is out of stock, display the "Pre-order" button instead of "Add to Cart" and "Buy Now". | Done (2026-02-01) | Implemented dynamic button text based on variant stock. |
| 5 | **Admin Stock Visibility**<br>Admin can see available stock by selecting a variant on the single product view page. | Done (2026-02-01) | Added Admin-only stock display section on product page. |




- Size & Color Selection from POS
- Address, Phone and Thanks Note adding system in Settings
- Barcode Generate Functionality by Admin for every product by asking a number of quantity
- Remove Total Revenue from the dashboard

| 6 | **Barcode Update**<br>Display regular price and discounted price on barcode, and make sure the print count should be one for one generated. | Done (2026-02-07) | Added strikethrough regular price. Fixed CSS height/margin for thermal printing. |
| 7 | **Invoice Font Size**<br>Reduce the font size for Invoice print. | Done (2026-02-07) | Reduced font size from 11px to 10px in invoice modal. |
| 8 | **Customer Address**<br>Display the customer address on Invoice and Order Detals (If have). | Done (2026-02-07) | Added address field to Invoice and Order Details view. |

# Date: 7th February 2026
- Display regular price and discounted price on barcode, and make sure the print count should be one for one generated. If 3 generated, make sure the print should not waste 5 or 6 page (Done)
- Reduce the font size for Invoice print. (Done)
- Display the customer address on Invoice and Order Detals (If have) (Done)

# Date: 5th February 2026
- Sales History Can't update the status
- Pre-order list showing wrong customer name and amount information
- Add Profit Amount on dashboard by Daily, Monthly and yearly
