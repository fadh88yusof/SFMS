\# Use Case Specification



\---



\# Smart Financial Management System (SFMS)



\*\*Version:\*\* 1.0



\*\*Prepared By:\*\* Nur Fadhzillah



\*\*Methodology:\*\* Agile Scrum



\*\*Date:\*\* July 2026



\---



\# 1. Introduction



\## Purpose



This document describes the interactions between users and the Smart Financial Management System (SFMS). It defines all use cases, actors, business flows, preconditions, postconditions, and exception scenarios.



\---



\# 2. Actors



| Actor | Description |

|---------|-------------|

| User | Manage personal financial information |

| Administrator | Manage users, system settings and audit logs |



\---



\# 3. Use Case List



| ID | Use Case | Actor |

|----|-----------|-------|

| UC-001 | User Registration | User |

| UC-002 | User Login | User |

| UC-003 | View Dashboard | User |

| UC-004 | Manage Income | User |

| UC-005 | Manage Expenses | User |

| UC-006 | Manage Budget | User |

| UC-007 | Manage Debts | User |

| UC-008 | Manage Savings | User |

| UC-009 | Manage Investments | User |

| UC-010 | Generate Reports | User |

| UC-011 | Update Profile | User |

| UC-012 | Manage Users | Administrator |

| UC-013 | View Audit Logs | Administrator |



\---



\# UC-001 User Registration



\### Objective



Allow a new user to create an account.



\### Primary Actor



User



\### Preconditions



\- User does not have an existing account.



\### Main Flow



1\. User opens Registration page.

2\. User enters personal information.

3\. User submits registration.

4\. System validates data.

5\. System creates account.

6\. System displays success message.



\### Alternative Flow



\- Email already exists.

\- Invalid email format.

\- Password does not meet policy.



\### Postconditions



\- New account successfully created.



\---



\# UC-002 User Login



\### Objective



Allow registered users to access the system.



\### Preconditions



\- User account exists.



\### Main Flow



1\. User enters email.

2\. User enters password.

3\. System validates credentials.

4\. Dashboard is displayed.



\### Alternative Flow



\- Invalid password.

\- Account locked.

\- Account inactive.



\### Postconditions



\- User session created.



\---



\# UC-003 View Dashboard



\### Objective



Display financial summary.



\### Main Flow



1\. User logs in.

2\. Dashboard loads.

3\. System displays:

&#x20;  - Income Summary

&#x20;  - Expense Summary

&#x20;  - Savings

&#x20;  - Debt Balance

&#x20;  - Investment Summary

&#x20;  - Charts



\---



\# UC-004 Manage Income



\### Functions



\- Add Income

\- Edit Income

\- Delete Income

\- Search Income

\- Filter Income



\### Preconditions



User logged in.



\### Postconditions



Income records updated.



\---



\# UC-005 Manage Expenses



\### Functions



\- Add Expense

\- Edit Expense

\- Delete Expense

\- Search Expense

\- Filter Expense



\---



\# UC-006 Manage Budget



\### Functions



\- Create Budget

\- Edit Budget

\- Delete Budget

\- Compare Budget vs Actual

\- Receive Budget Alert



\---



\# UC-007 Manage Debts



\### Functions



\- Register Debt

\- Update Debt

\- Record Payment

\- View Outstanding Balance

\- Reminder Notification



\---



\# UC-008 Manage Savings



\### Functions



\- Add Savings

\- Withdraw Savings

\- View Saving Progress



\---



\# UC-009 Manage Investments



\### Functions



\- Add Investment

\- Update Investment

\- View ROI

\- Delete Investment



\---



\# UC-010 Generate Reports



\### Reports



\- Income Report

\- Expense Report

\- Budget Report

\- Debt Report

\- Savings Report

\- Investment Report



\### Export



\- PDF

\- Excel



\---



\# UC-011 Update Profile



\### Functions



\- Update Personal Information

\- Change Password

\- Upload Profile Picture



\---



\# UC-012 Manage Users



\### Actor



Administrator



\### Functions



\- Create User

\- Update User

\- Disable User

\- Reset Password



\---



\# UC-013 View Audit Logs



\### Actor



Administrator



\### Functions



\- View Login History

\- View Activity Logs

\- Search Logs

\- Export Logs



\---



\# 4. Business Rules



\- Every transaction belongs to only one user.

\- Income must be greater than zero.

\- Expense must be greater than zero.

\- Budget cannot exceed available income.

\- Debt repayment reduces outstanding balance.

\- Deleted records are retained in audit logs.



\---



\# 5. Preconditions



Before using SFMS:



\- User account must exist.

\- User must login successfully.

\- Internet connection available.



\---



\# 6. Postconditions



After successful transactions:



\- Data saved successfully.

\- Dashboard updated.

\- Audit log created.

\- Reports available.



\---



\# 7. Exception Handling



| Scenario | System Response |

|-----------|-----------------|

| Invalid Login | Display error message |

| Session Timeout | Redirect to Login |

| Duplicate Record | Prevent saving |

| Invalid Amount | Validation message |

| Server Error | Display friendly error message |



\---



\# 8. Use Case Matrix



| Use Case | User | Admin |

|-----------|------|-------|

| Registration | ✓ | |

| Login | ✓ | ✓ |

| Dashboard | ✓ | ✓ |

| Income | ✓ | |

| Expense | ✓ | |

| Budget | ✓ | |

| Debt | ✓ | |

| Savings | ✓ | |

| Investment | ✓ | |

| Reports | ✓ | ✓ |

| User Management | | ✓ |

| Audit Logs | | ✓ |



\---



\# Approval



| Name | Role | Status |

|------|------|--------|

| Business Analyst | Analyst | Approved |

| Technical Lead | Nur Fadhzillah | Approved |

| Project Owner | Client | Pending |

