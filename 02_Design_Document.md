# Software Design Document
## Architecture
DropLink uses a simple three-layer web architecture:
1. Presentation: PHP pages, HTML forms and CSS in `public/`.
2. Application: authentication, role checks, tracking-code generation and status-transition rules in `includes/`.
3. Data: MySQL tables accessed with PDO in `config/` and `database/`.

## Design principles
- Separation of concerns: reusable helpers and database configuration are kept outside page files.
- Least privilege: each role is restricted to its own dashboard.
- Input validation: required fields and email format are checked before inserts.
- Secure data access: parameterized PDO statements are used.
- Traceability: delivery status changes are written to `delivery_updates`.

## Database entities
- User (customer, rider or admin)
- Delivery (belongs to a customer; may be assigned to a rider)
- DeliveryUpdate (belongs to a delivery and records a status event)

## Main business rules
- Every delivery has a unique tracking code.
- A pending delivery can be assigned or cancelled.
- Assigned → picked_up → in_transit → delivered is the allowed rider workflow.
- Terminal statuses (delivered and cancelled) cannot be reopened through rider status updates.
- Only an administrator can assign a rider.

## External service boundary
Paystack test mode is identified as the proposed payment provider. Keys must be stored in environment variables and never committed to source control. The payment workflow calls Paystack's transaction initialize endpoint, redirects to hosted checkout, then calls the transaction verify endpoint from the callback. It checks successful status and expected amount before marking payment as paid. The secret key remains server-side.
