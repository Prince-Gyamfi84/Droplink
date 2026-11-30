# Test Plan and Results
## Test approach
Use functional tests through the browser, database checks in phpMyAdmin, and the included PHP automated unit test.

## Manual test cases
| ID | Test | Expected result |
|---|---|---|
| T01 | Register with valid customer details | Account is created |
| T02 | Register using an existing email | Duplicate email is rejected |
| T03 | Log in with valid customer account | Customer dashboard opens |
| T04 | Log in with wrong password | Access is rejected |
| T05 | Submit a delivery request | New delivery and tracking code are saved |
| T06 | Admin assigns a rider | Delivery becomes assigned |
| T07 | Rider opens rider dashboard | Only that rider's jobs appear |
| T08 | Rider marks job picked up | Status and history update |
| T09 | Rider advances to in transit and delivered | Valid status transitions are saved |
| T10 | Track using correct code | Current status and history appear |
| T11 | Track using invalid code | Not-found message appears |
| T12 | Customer tries to open admin page | Access denied |

## Automated test
Run `php tests/run_tests.php`. It validates tracking-code format and permitted/blocked delivery-state transitions without requiring MySQL.

## Results recording
The automated test script is included. Run it in the team's PHP environment and paste the actual terminal output/date into the final submission. Manual results must be completed by the team after testing on its own machine; do not mark unexecuted cases as passed.
