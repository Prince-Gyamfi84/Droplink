# Software Requirements Specification (SRS)
## 1. Introduction
**Product:** DropLink – Smart Delivery Management System  
**Purpose:** Provide a simple platform for customers to request parcel delivery, administrators to allocate riders, and riders to update delivery progress.  
**Scope:** Academic prototype for a small local delivery operator. It is not a production logistics platform.

## 2. Stakeholders and user classes
- Customer: creates delivery requests and checks progress.
- Rider: views assigned jobs and updates delivery milestones.
- Administrator: manages delivery requests and rider assignments.
- Project team / lecturer: evaluates implementation and evidence.

## 3. Functional requirements
| ID | Requirement |
|---|---|
| FR-01 | The system shall allow a customer to register and log in. |
| FR-02 | The system shall allow a customer to submit pickup, destination, parcel and recipient contact details. |
| FR-03 | The system shall generate a unique tracking code for each delivery. |
| FR-04 | The administrator shall view delivery requests and assign active riders. |
| FR-05 | A rider shall view deliveries assigned to that rider. |
| FR-06 | A rider shall update status through assigned → picked_up → in_transit → delivered. |
| FR-07 | A customer shall track a delivery using its tracking code. |
| FR-08 | The system shall retain timestamped delivery status updates. |
| FR-09 | The system shall enforce role-based access to customer, rider and administrator functions. |
| FR-10 | The system shall provide a documented payment-sandbox integration point. |

## 4. Non-functional requirements
- Security: password hashing, prepared SQL statements, session authentication and role checks.
- Usability: responsive pages and plain-language status labels.
- Reliability: database constraints protect key relationships.
- Maintainability: configuration and shared functions are separated from page logic.
- Performance: prototype pages should respond within a few seconds on a local XAMPP setup.
- Portability: PHP 8+ and MySQL/MariaDB.

## 5. External service and data
Paystack test mode is the proposed external payment service. The application initializes a Paystack transaction using the server-side secret key, redirects to provider-hosted checkout, and verifies the returned reference server-side before marking a delivery paid. Credentials are not included; test keys and internet access are required. The database stores users, deliveries and delivery updates.

## 6. Assumptions and constraints
- An administrator creates rider accounts directly in the database for the prototype.
- A fixed sample delivery fee of GH₵25.00 is used.
- Tracking is status-based; GPS/live map tracking is outside the current scope.
- Internet access and valid sandbox credentials are needed to complete real Paystack test checkout.

## 7. Acceptance criteria
A customer can register, log in and create a delivery; an administrator can assign a rider; the assigned rider can progress the job through valid statuses; and the customer can retrieve the status history using the tracking code.
