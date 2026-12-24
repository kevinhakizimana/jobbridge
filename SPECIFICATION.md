# Master specification

# 9. PROJECT 07: JOBBRIDGE

Repository: jobbridge

Product category: Recruitment and Applicant Tracking System.

## 9.1 Product objective

Build a professional recruitment platform that supports both public job discovery and complete internal recruitment management.

## 9.2 User roles

- Platform administrator.
- Candidate.
- Recruiter.
- Company administrator.
- Hiring manager.

## 9.3 Candidate management

Implement:
- Candidate registration.
- Candidate profiles.
- Personal information.
- Professional summary.
- Education.
- Employment history.
- Skills.
- Languages.
- Certifications.
- Portfolio links.
- Profile photographs.
- CV uploads.
- Multiple CV versions.
- CV visibility settings.

## 9.4 Company management

Implement:
- Company registration.
- Company profiles.
- Company descriptions.
- Company logos.
- Industry categories.
- Company locations.
- Contact information.
- Company verification.
- Company members.
- Recruiter permissions.

## 9.5 Job management

Each job must support:
- Job title.
- Description.
- Responsibilities.
- Requirements.
- Required skills.
- Experience level.
- Employment type.
- Salary range.
- Currency.
- Location.
- Remote or on-site status.
- Application deadline.
- Number of positions.
- Company.
- Job category.
- Publication status.

Implement:
- Draft jobs.
- Published jobs.
- Paused jobs.
- Expired jobs.
- Closed jobs.
- Job editing.
- Job deletion.
- Job duplication.
- Job renewal.

## 9.6 Internship management

Support internship-specific fields:
- Internship title.
- Duration.
- Start date.
- End date.
- Required education.
- Skills.
- Compensation.
- Location.
- Application deadline.
- Internship type.

## 9.7 Job discovery

Implement:
- Search.
- Advanced filters.
- Location search.
- Salary filters.
- Employment type filters.
- Remote work filters.
- Experience filters.
- Skill filters.
- Category filters.
- Sorting.
- Pagination.
- Featured jobs.
- Recently published jobs.

## 9.8 Application management

Implement the complete candidate application workflow:

1. Candidate opens a job.
2. Candidate reviews requirements.
3. Candidate selects a CV.
4. Candidate writes a cover letter.
5. Candidate submits an application.
6. System confirms submission.
7. Recruiter receives notification.
8. Recruiter reviews the application.
9. Recruiter changes application status.
10. Candidate receives status updates.

Application statuses:
- Submitted.
- Under review.
- Shortlisted.
- Interview.
- Assessment.
- Offered.
- Hired.
- Rejected.
- Withdrawn.

Prevent duplicate applications unless the business rules permit them.

## 9.9 Recruitment pipeline

Provide a Kanban-style recruitment pipeline.

Recruiters must be able to:
- Move candidates between stages.
- Add internal notes.
- Assign applications to hiring managers.
- Schedule interviews.
- Record evaluation scores.
- Attach assessment results.
- Reject applications with reasons.
- Generate offers.

Maintain a full application activity history.

## 9.10 Interview scheduling

Implement:
- Interview creation.
- Interview date.
- Interview time.
- Interview location.
- Online meeting URL.
- Interview participants.
- Interview type.
- Interview reminders.
- Interview cancellation.
- Interview rescheduling.
- Interview feedback.

## 9.11 Messaging and notifications

Implement:
- Recruiter-candidate conversations.
- Application notifications.
- Interview invitations.
- Interview reminders.
- Status updates.
- Email notifications.
- In-app notifications.

## 9.12 Candidate recommendations

Implement a transparent matching system based on:
- Required skills.
- Candidate skills.
- Experience.
- Education.
- Location.
- Job requirements.

Display the reasons behind matching scores.

Do not make automated discriminatory decisions.

## 9.13 Recruitment analytics

Provide:
- Total applications.
- Applications per job.
- Applications per company.
- Recruitment funnel.
- Time to hire.
- Interview statistics.
- Hiring statistics.
- Job performance.
- Candidate source statistics.

## 9.14 Administration

Implement:
- Company verification.
- User moderation.
- Job moderation.
- Reported content management.
- Platform statistics.
- Category management.
- Audit logs.

## 9.15 Acceptance tests

Verify:
1. Candidate registration.
2. Company registration.
3. Company verification.
4. Job publication.
5. Job discovery.
6. Candidate application.
7. CV selection.
8. Recruiter notification.
9. Application review.
10. Pipeline movement.
11. Interview scheduling.
12. Interview feedback.
13. Hiring decision.
14. Candidate notification.

---
