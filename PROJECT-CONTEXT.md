# Project Context

- **Project:** CEEMAC — Spanish-language academic management system for a school.
- **Purpose:** Manage students (auto-generated matrícula), documents, school periods, subjects, groups, courses, enrollments, partial/final grades, and academic history (kardex view + PDF) with admin/docente/alumno roles.
- **Tech stack:** Laravel 13 (PHP 8.4), Blade, Tailwind CSS v4, Vite, SQLite default DB, spatie/laravel-permission, barryvdh/laravel-dompdf, PHPUnit 12.
- **Current phase:** Functional core built; 0 git commits, no CI, pre-production hardening.
- **Key constraints:** Student PII and documents stay on the private disk; access is role-scoped (admin/docente/alumno); grades and kardex require integrity and traceability; demo seeders are for local use only.
- **Done looks like:** Authorization covered by tests, weighted grades with auditability, baseline committed with CI (Pint + tests + build), backups configured, production deployment ready.
