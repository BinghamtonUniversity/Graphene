# Title II (WCAG 2.1 AA) landing-page check: portalawsdev, 2026-12-09

Scope: only the landing page of each URL, signed in as the current user, with nothing submitted. Checks were automated DOM checks plus manual verification of the patterns that repeat. Not covered: visible keyboard focus, screen-reader announcements, error handling after submit, hover/focus colors, and contrast of text on images.

## Shared issues (fix once, many pages fixed)

| # | Issue | WCAG | Where | Source |
|---|---|---|---|---|
| A | **User picker and file-upload fields have no label.** The `<label for="f27">` points to an id that doesn't exist, because the control is rendered as `<div contenteditable type="combobox" id="{{name}}">`. The control also has no `role="combobox"`, `aria-expanded`, or name. | 1.3.1, 4.1.2 | 30 pages (see table) | `public/assets/js/vendor/gform_bootstrap.min.js`, combobox template: `id="{{name}}"` doesn't match the label's `for="{{id}}"` |
| B | **No skip link** | 2.4.1 | All pages (portal chrome) | Portal layout |
| C | **No `<main>` landmark** | 1.3.1 / 2.4.1 | Every page except fablab_surplus | Portal layout |
| D | **No `<h1>`.** Workflow titles are `<h3 class="flow-title">`, and app titles use panel headings. | 1.3.1 / 2.4.6 | Every page except fablab_surplus, fablab_inventory, taskit-dev, and decker checkout/api | `resources/assets/mustache/workflow/header.js:4` (and status.js, workflows.js) |
| E | **Data-grid result count is an `<h5>`** ("Showing 1 to 25 of N results"), which skips heading levels | 1.3.1 | taskit-dev, decker dashboard / requested items / api, faculty_promotion_and_tenure_doc_dev, distinguished_professors_cases | `public/assets/js/vendor/GrapheneDataGrid.min.js` |
| F | **Radio/checkbox `<fieldset>` without `<legend>`** (`fieldset[name="_state"]` and others) | 1.3.1 | 11 workflow pages (see table) | gform fieldset/section template |
| G | **Duplicate ids.** gform renders combobox ids twice (`department_contact`, `PROBLEM_AREA`), and some apps repeat ids (`student_form`, `user_form`, `buildings-tabs`, `temp-link`/`prod-link`) | 4.1.1* | 7 pages | gform plus the app templates |

*4.1.1 is obsolete in WCAG 2.2, but it's still part of WCAG 2.1 AA, which is the Title II standard. Duplicate ids also break `for=` and `aria-labelledby` references.

## Per-page findings
B, C and D appear on (almost) every page and are left out below. "label→missing id (n)" is issue A.

| Page | Findings |
|---|---|
| app/416/fablab_surplus | **Viewport blocks zoom** (`maximum-scale=1, user-scalable=no`, 1.4.4); labels "Misc" and "Image" point to a `<div>` (rich-text editor, dropzone) and so label nothing (1.3.1) |
| app/384/fablab_inventory | Heading skip h1→h3 |
| app/436/publiclabsoftwareavailability-dev | ⚠ App content didn't render (only portal chrome) |
| app/454/taskit-dev | label→missing id (4); duplicate id `PROBLEM_AREA`; E |
| app/463/taskit-admin-dev | — |
| app/246/cce_sl_admin | ⛔ **Page locked up the browser** (main thread hung after load, so it couldn't be audited). Worth checking separately. |
| app/504/fpo_programs | — |
| app/438/fpo_mappings_faculty_staff_view | — |
| app/504/fpo_programs_conditions | — |
| app/438/fpo_programs_conditions_faculty_staff_view | — |
| app/55/student_signup | label→missing id (2: ASL question, veteran question); visible `.alert-danger` message |
| app/55/faculty_staff_signup | visible `.alert-danger` message |
| app/60/commence_fs_signups_mydashboard | ⚠ Nearly empty (portal chrome only) |
| app/153/commencement_faculty_staff_signups_admin | — |
| app/574/commencement_volunteer_sign_ups | — |
| app/574/commencement_volunteer_sign_ups_admin | — |
| app/55/commencement_petition_review_dev | — |
| app/458/distinguished_professors_cases | **Clickable `div.panel` cards ("Cases in progress", "Closed cases") aren't keyboard reachable** (2.1.1); E |
| app/153/faculty_promotion_and_tenure_doc_dev | Same clickable-panel keyboard issue (2.1.1); E |
| app/122/ehs_information_sheet | label→missing id (3); heading skips h2→h4, h3→h5 |
| app/ehs_admin/admin_dashboard_prod | ⚠ App content didn't render |
| app/153/google_drive_admin | duplicate id `user_form` |
| app/153/bulk_workflow_submission | — |
| app/166/pf_campus_map | ⚠ Nearly empty (portal chrome only) |
| app/166/pf_buildings_drawings | duplicate id `buildings-tabs` |
| app/153/outside_financial_aid_form | Vague link text "HERE" (2.4.4); duplicate id `student_form` |
| app/153/sa_outside_financial_aid_info_submissions | — |
| app/153/sw_major_directors_dev | — |
| app/519/sw_overrides | — |
| app/122/summer_load_submissions_test | — |
| app/122/summer_loan_test_app | label→missing id (3) |
| app/153/uts_tutor_singin | — |
| app/399/uts_tutor_signin_admin | — |
| app/153/uts_tutors | — |
| app/438/fpo_eforms_reports | — |
| app/538/counsel_office_eform_report | — |
| app/539/counsel_office_eform_report | — |
| app/351/e_form_reports | — |
| app/122/travel_reporting | ⚠ Nearly empty (portal chrome only) |
| app/211/purchasing_eforms_reports | label→missing id (1: "Require Created or Updated After") |
| app/483/sw_eform_reports | — |
| app/254/travel_ra_reports_admin_portal | label→missing id (1, same field) |
| app/404/workflow_reports_dev | — |
| app/262/workflow_reports | label→missing id (1, same field) |
| workflow/152/rf_boa_monthly_recon_new | label→missing id (2) |
| workflow/132/sig_auth_form | label→missing id (4) |
| workflow/152/grad_school_workflow | label→missing id (3) |
| workflow/152/athletic_finance_requests | label→missing id (6) |
| workflow/152/health_hold_request_dev | visible `.alert-danger` message |
| workflow/152/student_residency_application | label→missing id (1); fieldset without legend |
| workflow/200/hiring_freeze_exemption | fieldset without legend |
| workflow/153/ba_pcard | label→missing id (1); fieldset without legend |
| workflow/197/microcredential_approval | label→missing id (2); fieldset without legend |
| workflow/152/ba_travel_reimbursement_dev | label→missing id (6); fieldset without legend (2) |
| workflow/256/bubs_access_request | label→missing id (4) |
| workflow/152/account_request_form | label→missing id (9); duplicate id `department_contact` |
| workflow/152/ba_new_merchant | label→missing id (6); fieldset without legend; duplicate id `department_contact` |
| workflow/153/suny_telecommuting_application | label→missing id (2); fieldset without legend (2) |
| workflow/153/sabbatical_leave | label→missing id (3) |
| workflow/153/travel_card_reconcilation | label→missing id (2); fieldset without legend |
| workflow/153/gd_sw | — |
| workflow/153/visiting_scholars | label→missing id (5); fieldset without legend |
| workflow/153/distinguished_professor_case_request | label→missing id (4) |
| workflow/337/counsel_offfice_eform_dev | label→missing id (1); fieldset without legend |
| workflow/153/jc_home_buyer_application | label→missing id (1) |
| app/84/pre_health_student | visible `.alert-danger` message |
| app/293/time_ticket_update_tmp | duplicate ids `temp-link`, `prod-link` |
| app/73/bing_swap_user_view_dev | ⚠ App content didn't render |
| app/337/decker_inventory_requested_items_ins | E |
| app/337/decker_inventory_dashboard | E |
| app/337/decker_inventory_system_checkout_instance_dev | — |
| app/337/ | Redirects to `/page/cankat_turkmen_test_group/cankat_test_page`: **low contrast**, orange `#FF7900` on white is 2.63:1 (`#current-winner`, 1.4.3); duplicate id |
| app/337/decker_inventory_system_api_instance_dev | **Viewport blocks zoom** (1.4.4); E (h1→h5) |
| app/375/bufapadmindev | ⚠ App content didn't render |
| app/35/deckerphotosearchdev | ⚠ App content didn't render |

"—" means nothing beyond the shared B/C/D issues was found on that landing page.

## Notes
- The visible `.alert-danger` boxes are real status messages ("You have not yet completed…") and passed the contrast check. They're listed only because recent commits removed this class elsewhere.
- ⚠ pages showed only the portal header and nav, probably because of permissions or an app-side error. Only the portal chrome was checked on those, so recheck them with an account that can see the app.
- Tables without a `<caption>`/label showed up on about 25 pages. That's advisory, not a strict failure, so it isn't listed above.
