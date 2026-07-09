\# API Documentation



\---



\# Smart Financial Management System (SFMS)



\*\*Version:\*\* 1.0



\*\*Prepared By:\*\* Nur Fadhzillah



\*\*API Type:\*\* REST API



\*\*Data Format:\*\* JSON



\*\*Authentication:\*\* Bearer Token (JWT/Sanctum)



\*\*Date:\*\* July 2026



\---



\# 1. Introduction



\## Purpose



This document defines the REST API endpoints for the Smart Financial Management System (SFMS). It provides endpoint specifications, request parameters, response structures, authentication methods, and HTTP status codes.



\---



\# 2. API Overview



Base URL



```

https://api.sfms.com/api/v1

```



Content-Type



```

application/json

```



Authentication



```

Authorization: Bearer <access\_token>

```



\---



\# 3. Authentication API



\## Register User



\### Endpoint



```

POST /auth/register

```



\### Request



```json

{

&#x20; "full\_name": "John Doe",

&#x20; "email": "john@email.com",

&#x20; "password": "Password123",

&#x20; "phone": "0123456789"

}

```



\### Response



```json

{

&#x20; "status": true,

&#x20; "message": "User registered successfully."

}

```



\---



\## Login



```

POST /auth/login

```



\### Request



```json

{

&#x20; "email":"john@email.com",

&#x20; "password":"Password123"

}

```



\### Response



```json

{

&#x20; "status": true,

&#x20; "token":"xxxxxxxxxxxx",

&#x20; "user":{

&#x20;     "id":1,

&#x20;     "name":"John Doe"

&#x20; }

}

```



\---



\## Logout



```

POST /auth/logout

```



\---



\# 4. Dashboard API



\## Get Dashboard Summary



```

GET /dashboard

```



\### Response



```json

{

&#x20;"income":5000,

&#x20;"expense":3200,

&#x20;"balance":1800,

&#x20;"debt":12000,

&#x20;"saving":6000,

&#x20;"investment":3000

}

```



\---



\# 5. Income API



\## Get Income List



```

GET /incomes

```



\---



\## Create Income



```

POST /incomes

```



\### Request



```json

{

&#x20;"income\_date":"2026-07-01",

&#x20;"category":"Salary",

&#x20;"amount":5000,

&#x20;"remarks":"Monthly Salary"

}

```



\---



\## Update Income



```

PUT /incomes/{id}

```



\---



\## Delete Income



```

DELETE /incomes/{id}

```



\---



\# 6. Expense API



\## List Expenses



```

GET /expenses

```



\---



\## Add Expense



```

POST /expenses

```



\---



\## Update Expense



```

PUT /expenses/{id}

```



\---



\## Delete Expense



```

DELETE /expenses/{id}

```



\---



\# 7. Budget API



```

GET /budgets

POST /budgets

PUT /budgets/{id}

DELETE /budgets/{id}

```



\---



\# 8. Debt API



```

GET /debts

POST /debts

PUT /debts/{id}

DELETE /debts/{id}

```



\---



\## Record Payment



```

POST /debts/{id}/payment

```



\---



\# 9. Savings API



```

GET /savings

POST /savings

PUT /savings/{id}

DELETE /savings/{id}

```



\---



\# 10. Investment API



```

GET /investments

POST /investments

PUT /investments/{id}

DELETE /investments/{id}

```



\---



\# 11. Report API



Generate Reports



```

GET /reports/income

GET /reports/expense

GET /reports/budget

GET /reports/debt

GET /reports/saving

GET /reports/investment

```



Export



```

GET /reports/export/pdf

GET /reports/export/excel

```



\---



\# 12. User Profile API



```

GET /profile

PUT /profile

PUT /profile/password

POST /profile/avatar

```



\---



\# 13. Notification API



```

GET /notifications

PUT /notifications/read/{id}

DELETE /notifications/{id}

```



\---



\# 14. Audit Log API (Administrator)



```

GET /audit-logs

GET /audit-logs/{id}

```



\---



\# 15. Standard Response



Success



```json

{

&#x20;   "status": true,

&#x20;   "message": "Success",

&#x20;   "data": {}

}

```



Validation Error



```json

{

&#x20;   "status": false,

&#x20;   "message": "Validation Failed",

&#x20;   "errors": {}

}

```



Server Error



```json

{

&#x20;   "status": false,

&#x20;   "message": "Internal Server Error"

}

```



\---



\# 16. HTTP Status Codes



| Code | Description |

|------|-------------|

| 200 | OK |

| 201 | Created |

| 400 | Bad Request |

| 401 | Unauthorized |

| 403 | Forbidden |

| 404 | Not Found |

| 422 | Validation Error |

| 500 | Internal Server Error |



\---



\# 17. API Security



\- HTTPS Only

\- JWT / Laravel Sanctum Authentication

\- Password Encryption (bcrypt)

\- CSRF Protection

\- Rate Limiting

\- Role-Based Access Control (RBAC)

\- Input Validation

\- SQL Injection Prevention



\---



\# 18. Versioning



Current Version



```

v1

```



Future Versions



\- v2

\- v3



\---



\# Approval



| Name | Role | Status |

|------|------|--------|

| Backend Developer | Developer | Approved |

| System Analyst | Analyst | Approved |

| Technical Lead | Nur Fadhzillah | Approved |

