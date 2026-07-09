\# Database Design



\---



\# Smart Financial Management System (SFMS)



\*\*Version:\*\* 1.0



\*\*Prepared By:\*\* Nur Fadhzillah



\*\*Database:\*\* MySQL 8



\*\*Date:\*\* July 2026



\---



\# 1. Purpose



This document describes the database design for the Smart Financial Management System (SFMS). It defines the database structure, entities, relationships, constraints, and naming conventions.



\---



\# 2. Database Overview



Database Name



```

sfms\_db

```



Database Engine



\- MySQL 8

\- InnoDB Storage Engine

\- UTF8MB4 Character Set



\---



\# 3. Database Architecture



The database consists of the following modules:



\- User Management

\- Income Management

\- Expense Management

\- Budget Management

\- Debt Management

\- Savings Management

\- Investment Management

\- Notification Management

\- Audit Log



\---



\# 4. Entity Relationship



Main entities:



\- users

\- incomes

\- expenses

\- budgets

\- debts

\- debt\_payments

\- savings

\- investments

\- reminders

\- notifications

\- audit\_logs



Relationship Summary



User (1)

&#x20;├── Income (Many)

&#x20;├── Expense (Many)

&#x20;├── Budget (Many)

&#x20;├── Debt (Many)

&#x20;├── Savings (Many)

&#x20;├── Investment (Many)

&#x20;├── Reminder (Many)

&#x20;└── Notification (Many)



\---



\# 5. Database Tables



\## users



| Column | Data Type | Key |

|---------|-----------|-----|

| id | BIGINT | PK |

| full\_name | VARCHAR(150) | |

| email | VARCHAR(150) | Unique |

| password | VARCHAR(255) | |

| phone | VARCHAR(20) | |

| status | ENUM | |

| created\_at | TIMESTAMP | |

| updated\_at | TIMESTAMP | |



\---



\## incomes



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| income\_date | DATE |

| category | VARCHAR(100) |

| amount | DECIMAL(15,2) |

| remarks | TEXT |

| created\_at | TIMESTAMP |



Foreign Key



```

user\_id → users.id

```



\---



\## expenses



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| expense\_date | DATE |

| category | VARCHAR(100) |

| amount | DECIMAL(15,2) |

| remarks | TEXT |

| created\_at | TIMESTAMP |



\---



\## budgets



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| month | VARCHAR(20) |

| budget\_amount | DECIMAL(15,2) |

| created\_at | TIMESTAMP |



\---



\## debts



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| lender | VARCHAR(150) |

| total\_amount | DECIMAL(15,2) |

| outstanding\_amount | DECIMAL(15,2) |

| due\_date | DATE |

| status | VARCHAR(30) |



\---



\## debt\_payments



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| debt\_id | BIGINT |

| payment\_date | DATE |

| payment\_amount | DECIMAL(15,2) |



\---



\## savings



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| saving\_date | DATE |

| amount | DECIMAL(15,2) |

| remarks | TEXT |



\---



\## investments



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| investment\_type | VARCHAR(100) |

| investment\_date | DATE |

| amount | DECIMAL(15,2) |

| current\_value | DECIMAL(15,2) |



\---



\## reminders



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| reminder\_date | DATE |

| title | VARCHAR(150) |

| status | VARCHAR(20) |



\---



\## notifications



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| message | TEXT |

| is\_read | BOOLEAN |

| created\_at | TIMESTAMP |



\---



\## audit\_logs



| Column | Data Type |

|---------|-----------|

| id | BIGINT |

| user\_id | BIGINT |

| activity | VARCHAR(255) |

| ip\_address | VARCHAR(50) |

| created\_at | TIMESTAMP |



\---



\# 6. Primary Keys



\- users.id

\- incomes.id

\- expenses.id

\- budgets.id

\- debts.id

\- debt\_payments.id

\- savings.id

\- investments.id

\- reminders.id

\- notifications.id

\- audit\_logs.id



\---



\# 7. Foreign Keys



| Table | Foreign Key | Reference |

|---------|------------|-----------|

| incomes | user\_id | users.id |

| expenses | user\_id | users.id |

| budgets | user\_id | users.id |

| debts | user\_id | users.id |

| savings | user\_id | users.id |

| investments | user\_id | users.id |

| reminders | user\_id | users.id |

| notifications | user\_id | users.id |

| audit\_logs | user\_id | users.id |

| debt\_payments | debt\_id | debts.id |



\---



\# 8. Index Strategy



Indexes will be created on:



\- email

\- user\_id

\- income\_date

\- expense\_date

\- due\_date

\- reminder\_date



\---



\# 9. Naming Convention



Tables



\- lowercase

\- plural names



Columns



\- snake\_case



Primary Key



```

id

```



Foreign Key



```

user\_id

debt\_id

```



\---



\# 10. Constraints



\- Email must be unique.

\- Amount values cannot be negative.

\- Foreign key integrity must be enforced.

\- Required fields cannot be NULL.



\---



\# 11. Backup Strategy



\- Daily Full Backup

\- Hourly Incremental Backup

\- 30-Day Retention Policy



\---



\# 12. Future Enhancement



Future database enhancements may include:



\- Multi-currency support

\- Shared family accounts

\- Financial goals

\- Receipt OCR storage

\- Bank transaction synchronization



\---



\# Approval



| Name | Role | Status |

|------|------|--------|

| Database Administrator | DBA | Approved |

| Technical Lead | Nur Fadhzillah | Approved |

| Project Owner | Client | Pending |

