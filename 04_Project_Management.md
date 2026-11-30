# Project Management: Sprint Plan, Roles and Risk Register
## Suggested 8-week plan
| Week | Sprint goal | Evidence |
|---|---|---|
| 1 | Problem definition, stakeholders, scope and feasibility | Project charter, backlog |
| 2 | Requirements elicitation and SRS | Approved requirements |
| 3 | UML, database and interface design | Use case, class/ER diagrams, wireframes |
| 4 | Authentication, registration and customer delivery request | Working customer flow |
| 5 | Admin assignment and rider workflow | Working role dashboards |
| 6 | Tracking, external-service sandbox preparation and integration checks | Tracking history, sandbox setup |
| 7 | System, security and automated testing; fixes | Test report and automated test output |
| 8 | Final documentation, GitHub review and 10-minute demo | Final repository and presentation |

## Rotating roles (team of 4–5)
Roles rotate every three weeks as required by the brief:
- Project Manager: coordinates sprint goals, meetings, risks and task tracking.
- Lead Developer: reviews architecture, merges code and supports implementation.
- Tester: prepares test cases, executes regression tests and records defects.
- Documentation Lead: maintains SRS, diagrams, minutes and submission documents.
- Fifth member (if applicable): UI/UX and database support; participates in role rotation or pairs with the role holder.

Record the actual role holder and dates in `Role_Rotation_Log.md`. All members should contribute commits under their own GitHub accounts.

## Risk register
| Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|
| Paystack keys unavailable | Medium | Medium | Demonstrate documented sandbox boundary; do not claim payment success |
| Database setup errors | Medium | High | Share SQL import steps and test a clean database |
| Scope grows beyond 8 weeks | High | High | Freeze MVP to core workflow and defer GPS/maps |
| Member commits missing | Medium | High | Weekly contribution check and pull requests |
| Credentials exposed in GitHub | Medium | High | Use environment variables; rotate leaked keys |
| Testing time is insufficient | Medium | High | Start test cases from Week 2 and reserve Week 7 for regression |
| Merge conflicts | Medium | Medium | Feature branches, small commits and code reviews |

## Definition of done
A feature is done when it meets its acceptance criteria, has been reviewed, is committed to GitHub, and has relevant test evidence.
