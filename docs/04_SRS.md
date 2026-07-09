\# Software Requirement Specification (SRS)



\---



\# Smart Financial Management System (SFMS)



\*\*Version:\*\* 1.0



\*\*Prepared By:\*\* Nur Fadhzillah



\*\*Methodology:\*\* Agile Scrum



\*\*Date:\*\* July 2026



\---



\# Document Control



| Item | Details |

|------|---------|

| Document Name | Software Requirement Specification |

| Project | Smart Financial Management System |

| Version | 1.0 |

| Status | Draft |

| Owner | Nur Fadhzillah |



\---



\# Table of Contents



1\. Introduction

2\. Overall Description

3\. Functional Requirements

4\. Non-Functional Requirements

5\. External Interface Requirements

6\. Database Requirements

7\. Security Requirements

8\. Performance Requirements

9\. Error Handling

10\. Audit Trail

11\. Assumptions

12\. Constraints



\---



\# 1. Introduction



\## 1.1 Purpose



This document specifies the software requirements for the Smart Financial Management System (SFMS). It serves as the primary reference for developers, testers, project managers, and stakeholders during the software development lifecycle.



\---



\## 1.2 Scope



SFMS is a web-based application designed to assist users in managing their personal finances by recording income, expenses, budgets, debts, savings, and investments.



\---



\## 1.3 Intended Audience



\- Project Sponsor

\- Business Analyst

\- System Analyst

\- Software Developer

\- Quality Assurance Engineer

\- End User



\---



\# 2. Overall Description



\## 2.1 Product Perspective



SFMS is a standalone web application developed using:



\- Laravel Framework

\- PHP

\- MySQL Database

\- Bootstrap Frontend

\- REST API



\---



\## 2.2 Product Functions



The system provides:



\- User Authentication

\- Dashboard

\- Income Management

\- Expense Management

\- Budget Planning

\- Debt Management

\- Savings Tracking

\- Investment Tracking

\- Financial Reports

\- User Profile



\---



\## 2.3 User Classes



| User | Description |

|------|-------------|

| Administrator | Manage system configuration |

| Registered User | Manage personal financial records |



\---



\# 3. Functional Requirements



\## FR-01 Authentication



\- Register Account

\- Login

\- Logout

\- Forgot Password

\- Change Password



\---



\## FR-02 Dashboard



Display:



\- Total Income

\- Total Expenses

\- Monthly Balance

\- Outstanding Debt

\- Savings

\- Investment Summary

\- Charts \& Statistics



\---



\## FR-03 Income Module



User can:



\- Add Income

\- Edit Income

\- Delete Income

\- Search Income

\- Filter by Date

\- Filter by Category



\---



\## FR-04 Expense Module



User can:



\- Add Expense

\- Edit Expense

\- Delete Expense

\- Search Expense

\- Filter Expense



\---



\## FR-05 Budget Module



User can:



\- Create Budget

\- Edit Budget

\- Delete Budget

\- Compare Budget vs Actual

\- Receive Budget Alert



\---



\## FR-06 Debt Module



User can:



\- Register Debt

\- Update Debt

\- Record Payment

\- View Outstanding Balance

\- Receive Reminder



\---



\## FR-07 Savings Module



User can:



\- Add Saving

\- Withdraw Saving

\- View Saving Progress



\---



\## FR-08 Investment Module



User can:



\- Record Investment

\- Update Investment

\- View ROI Summary



\---



\## FR-09 Reports



Generate:



\- Income Report

\- Expense Report

\- Budget Report

\- Debt Report

\- Savings Report

\- Investment Report



Export:



\- PDF

\- Excel



\---



\## FR-10 User Profile



User can:



\- Update Profile

\- Change Password

\- Upload Avatar



\---



\# 4. Non-Functional Requirements



\## Performance



\- Response time < 3 seconds

\- Support 500 concurrent users

\- Database optimization with indexing



\---



\## Availability



\- 99.5% uptime



\---



\## Scalability



System shall support future modules without major architecture changes.



\---



\## Reliability



Daily backup shall be performed automatically.



\---



\## Compatibility



Supported Browsers:



\- Google Chrome

\- Microsoft Edge

\- Mozilla Firefox



\---



\# 5. External Interface Requirements



\## User Interface



\- Responsive Design

\- Bootstrap 5

\- Mobile Friendly

\- Dashboard Charts

\- Search \& Filter



\---



\## Software Interface



\- REST API

\- JSON Format



\---



\## Database Interface



Database:



MySQL 8



\---



\# 6. Database Requirements



Main Tables



\- users

\- incomes

\- expenses

\- budgets

\- debts

\- savings

\- investments

\- reminders

\- notifications

\- audit\_logs



\---



\# 7. Security Requirements



\- Password Encryption (bcrypt)

\- HTTPS Communication

\- Session Timeout

\- CSRF Protection

\- SQL Injection Prevention

\- XSS Protection

\- Role-Based Access Control



\---



\# 8. Performance Requirements



| Item | Requirement |

|------|-------------|

| Login | < 2 seconds |

| Dashboard | < 3 seconds |

| Report Generation | < 5 seconds |

| Search | < 2 seconds |



\---



\# 9. Error Handling



The system shall:



\- Display user-friendly error messages.

\- Log application errors.

\- Validate all user inputs.

\- Prevent duplicate records.



\---



\# 10. Audit Trail



The system shall record:



\- Login Activity

\- Logout Activity

\- Create Record

\- Update Record

\- Delete Record

\- Failed Login Attempt



\---



\# 11. Assumptions



\- Internet connection is available.

\- Users possess basic computer skills.

\- Database server is operational.



\---



\# 12. Constraints



\- Web Browser Required

\- Internet Required

\- User Authentication Required



\---



\# Appendix



\## Future Enhancements



\- Mobile Application

\- AI Spending Analysis

\- OCR Receipt Scanner

\- Online Banking Integration

\- Email \& SMS Reminder

\- Financial Goal Recommendation



\---



\# Approval



| Name | Role | Status |

|------|------|--------|

| Project Owner | Client | Pending |

| Business Analyst | Analyst | Approved |

| Technical Lead | Nur Fadhzillah | Approved |

