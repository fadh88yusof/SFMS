\# Test Plan



\---



\# Smart Financial Management System (SFMS)



\*\*Version:\*\* 1.0



\*\*Prepared By:\*\* Nur Fadhzillah



\*\*Methodology:\*\* Agile Scrum



\*\*Date:\*\* July 2026



\---



\# 1. Introduction



\## 1.1 Purpose



This Test Plan defines the testing approach, objectives, scope, resources, schedule, and deliverables for the Smart Financial Management System (SFMS).



The objective is to ensure the system meets all functional and non-functional requirements before deployment.



\---



\# 2. Test Objectives



\- Verify all functional requirements.

\- Validate business rules.

\- Verify system integration.

\- Ensure system security.

\- Validate reports.

\- Verify API functionality.

\- Ensure system performance meets requirements.



\---



\# 3. Test Scope



\## In Scope



\- Authentication

\- Dashboard

\- Income Module

\- Expense Module

\- Budget Module

\- Debt Module

\- Savings Module

\- Investment Module

\- Reports

\- Notifications

\- User Profile

\- API

\- Security



\---



\## Out of Scope



\- Third-party banking integration

\- Mobile application

\- External payment gateway



\---



\# 4. Test Strategy



The following testing activities will be performed:



\- Unit Testing

\- Integration Testing

\- System Testing

\- User Acceptance Testing (UAT)

\- Regression Testing

\- Performance Testing

\- Security Testing



\---



\# 5. Test Environment



| Item | Details |

|------|---------|

| Application | SFMS |

| Environment | UAT |

| Database | MySQL 8 |

| Browser | Chrome, Edge, Firefox |

| Operating System | Windows 11 |



\---



\# 6. Test Types



\## Functional Testing



Verify all business functions operate correctly.



Examples:



\- Login

\- Registration

\- Add Income

\- Add Expense

\- Budget Management

\- Debt Payment

\- Report Generation



\---



\## Integration Testing



Verify interaction between:



\- Frontend

\- Backend

\- Database

\- REST API



\---



\## Regression Testing



Verify that new changes do not affect existing functionality.



\---



\## Performance Testing



Verify:



\- Login < 2 seconds

\- Dashboard < 3 seconds

\- Report Generation < 5 seconds



\---



\## Security Testing



Verify:



\- Authentication

\- Authorization

\- Session Timeout

\- Password Encryption

\- SQL Injection Prevention

\- XSS Prevention



\---



\# 7. Test Deliverables



The following documents will be produced:



\- Test Plan

\- Test Cases

\- Test Execution Report

\- Defect Log

\- Test Summary Report

\- UAT Sign-off



\---



\# 8. Entry Criteria



Testing begins when:



\- Development completed

\- Build deployed

\- Database prepared

\- Test environment available



\---



\# 9. Exit Criteria



Testing completes when:



\- All High Severity defects are closed.

\- Critical defects are resolved.

\- UAT approved.

\- Test Summary Report completed.



\---



\# 10. Test Schedule



| Phase | Duration |

|------|----------|

| Test Preparation | 2 Days |

| Test Execution | 5 Days |

| Regression Test | 2 Days |

| UAT | 3 Days |

| Bug Fix Verification | 2 Days |



\---



\# 11. Roles \& Responsibilities



| Role | Responsibility |

|------|----------------|

| QA Engineer | Execute test cases |

| Developer | Fix defects |

| System Analyst | Verify business requirements |

| Project Manager | Monitor testing progress |

| End User | Perform UAT |



\---



\# 12. Defect Severity



| Severity | Description |

|----------|-------------|

| Critical | System unusable |

| High | Major function unavailable |

| Medium | Function partially affected |

| Low | Minor issue or cosmetic defect |



\---



\# 13. Defect Priority



| Priority | Description |

|----------|-------------|

| P1 | Immediate Fix |

| P2 | High Priority |

| P3 | Medium Priority |

| P4 | Low Priority |



\---



\# 14. Sample Test Cases



| TC ID | Module | Test Scenario | Expected Result |

|------|--------|---------------|-----------------|

| TC-001 | Login | Valid Login | Dashboard displayed |

| TC-002 | Login | Invalid Password | Error message displayed |

| TC-003 | Income | Add Income | Record saved |

| TC-004 | Expense | Add Expense | Record saved |

| TC-005 | Budget | Create Budget | Budget created |

| TC-006 | Debt | Record Payment | Outstanding balance updated |

| TC-007 | Report | Generate Report | PDF generated |



\---



\# 15. Test Metrics



The following metrics will be monitored:



\- Total Test Cases

\- Passed Test Cases

\- Failed Test Cases

\- Blocked Test Cases

\- Open Defects

\- Closed Defects

\- Test Coverage (%)



\---



\# 16. Risks



| Risk | Mitigation |

|------|------------|

| Incomplete requirements | Requirement review |

| Delayed deployment | Buffer schedule |

| Environment unavailable | Backup environment |

| Critical defects | Daily defect review |



\---



\# 17. Approval



| Name | Role | Status |

|------|------|--------|

| QA Lead | Tester | Approved |

| Technical Lead | Nur Fadhzillah | Approved |

| Project Owner | Client | Pending |

