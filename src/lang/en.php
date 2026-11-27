<?php

return [
    // =========================================================================
    // GENERAL / COMMON
    // =========================================================================
    'app.name' => 'LabExp',
    'app.tagline' => 'Experiment Management',
    'loading' => 'Loading...',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'delete' => 'Delete',
    'edit' => 'Edit',
    'view' => 'View',
    'search' => 'Search',
    'filter' => 'Filter',
    'reset' => 'Reset',
    'confirm' => 'Confirm',
    'back' => 'Back',
    'next' => 'Next',
    'previous' => 'Previous',
    'close' => 'Close',
    'yes' => 'Yes',
    'no' => 'No',
    'ok' => 'OK',
    'error' => 'Error',
    'success' => 'Success',
    'warning' => 'Warning',
    'info' => 'Information',
    'required' => 'Required',
    'optional' => 'Optional',
    'none' => 'None',
    'all' => 'All',
    'actions' => 'Actions',
    'status' => 'Status',
    'date' => 'Date',
    'name' => 'Name',
    'description' => 'Description',
    'email' => 'Email',
    'role' => 'Role',
    'roles' => 'Roles',

    // =========================================================================
    // NAVIGATION / HEADER
    // =========================================================================
    'nav.home' => 'Home',
    'nav.my_experiments' => 'My Experiments',
    'nav.my_registrations' => 'My Registrations',
    'nav.experiments' => 'My Experiments',
    'nav.users' => 'Users',
    'nav.admin' => 'Administration',
    'nav.login' => 'Login',
    'nav.register' => 'Sign Up',
    'nav.logout' => 'Logout',
    'nav.profile' => 'Profile',
    'nav.settings' => 'Settings',
    'nav.notifications' => 'Notifications',
    'nav.calendar' => 'Calendar',
    'nav.about' => 'About',
    'nav.contact' => 'Contact',
    'nav.legal' => 'Legal',

    // =========================================================================
    // HOME PAGE
    // =========================================================================
    'home.latest_experiments' => 'Latest Experiments',
    'home.news' => 'News',
    'home.no_experiments' => 'No experiments at the moment.',
    'home.no_news' => 'No news at the moment.',
    'home.register_btn' => 'Register',
    'home.welcome' => 'Welcome to LabExp',
    'home.description' => 'Platform for managing and tracking laboratory experiments.',

    // =========================================================================
    // EXPERIMENTATIONS (Enseignant-chercheur)
    // =========================================================================
    'expe.title' => 'My Experiments',
    'expe.new' => 'New Experiment',
    'expe.edit' => 'Edit Experiment',
    'expe.delete' => 'Delete Experiment',
    'expe.name' => 'Experiment Name',
    'expe.description' => 'Description',
    'expe.status' => 'Status',
    'expe.start_date' => 'Start Date',
    'expe.end_date' => 'End Date',
    'expe.status.active' => 'In Progress',
    'expe.status.completed' => 'Completed',
    'expe.status.stopped' => 'Stopped',
    'expe.status.paused' => 'Paused',
    'expe.status.archived' => 'Archived',
    'expe.created' => 'Experiment created successfully.',
    'expe.updated' => 'Experiment updated successfully.',
    'expe.deleted' => 'Experiment deleted.',
    'expe.not_found' => 'Experiment not found.',
    'expe.error_create' => 'Error creating experiment.',
    'expe.error_update' => 'Error updating experiment.',
    'expe.error_delete' => 'Error deleting experiment.',
    'expe.name_required' => 'Name is required.',
    'expe.name_max' => 'Name cannot exceed 100 characters.',
    'expe.dates_invalid' => 'Invalid dates: end must be after start.',
    'expe.no_selection' => 'No experiment selected',
    'expe.select_or_create' => 'Choose an experiment from the list or create a new one.',
    'expe.create_first' => 'Create an experiment',
    'expe.search_placeholder' => 'Search...',
    'expe.owner' => 'Owner',
    'expe.no_summary' => 'No summary provided.',
    'expe.login_required' => 'Log in to access your experiments.',
    'expe.no_results' => 'No results for this search.',
    'expe.confirm_delete' => 'Delete this experiment along with its slots, registrations, and associated data? This action is irreversible.',
    'expe.delete_warning' => 'Deletion also removes slots and data that depend on them.',
    'expe.description_placeholder' => 'Briefly describe the experiment...',

    // =========================================================================
    // PARTICIPANT VIEWS
    // =========================================================================
    'part.my_experiments' => 'My Experiments',
    'part.experiment_details' => 'Experiment Details',
    'part.statistics' => 'Statistics',
    'part.global_view' => 'Global View',
    'part.statistical_view' => 'Statistical View',
    'part.management' => 'Experiment Management',
    'part.participants' => 'Participants',
    'part.description' => 'Description:',
    'part.members' => 'Experiment Members',
    'part.no_members' => 'No members yet.',
    'part.remove_me' => 'Remove me',
    'part.register' => 'Register',
    'part.unregister' => 'Unregister',
    'part.status.pending' => 'Pending',
    'part.status.accepted' => 'Accepted',
    'part.status.rejected' => 'Rejected',
    'part.status.cancelled' => 'Cancelled',

    // =========================================================================
    // REGISTRATIONS / INSCRIPTIONS
    // =========================================================================
    'reg.title' => 'My Registrations',
    'reg.manage' => 'Manage your registrations for experimental slots.',
    'reg.none' => 'No registrations at the moment.',
    'reg.date' => 'Registration Date',
    'reg.slot' => 'Slot',
    'reg.experiment' => 'Experiment',
    'reg.status' => 'Status',
    'reg.retribution' => 'Retribution',
    'reg.amount' => 'Amount',
    'reg.confirm_unregister' => 'Are you sure you want to unregister?',

    // =========================================================================
    // STATISTICS
    // =========================================================================
    'stats.title' => 'Experiment Statistics',
    'stats.cumulative_registrations' => 'Cumulative Registrations',
    'stats.accepted_registrations' => 'Accepted Registrations',
    'stats.retribution_per_registration' => 'Retribution per Registration',
    'stats.fill_rate_per_slot' => 'Fill Rate per Slot',
    'stats.distribution_over_time' => 'Registration Distribution Over Time',
    'stats.accepted_pct' => 'Accepted (%)',
    'stats.pending_pct' => 'Pending (%)',
    'stats.per_slot' => 'Per Slot',
    'stats.per_day' => 'Per Day',

    // =========================================================================
    // PARTICIPANTS MANAGEMENT (Enseignant-chercheur)
    // =========================================================================
    'partmgmt.title' => 'Experiment Participants',
    'partmgmt.name' => 'Name',
    'partmgmt.email' => 'Email',
    'partmgmt.registration_date' => 'Registration Date',
    'partmgmt.retribution' => 'Retribution',
    'partmgmt.no_participants' => 'No participants for this experiment.',

    // =========================================================================
    // PROFILE
    // =========================================================================
    'profile.title' => 'User Profile',
    'profile.edit' => 'Edit Profile',
    'profile.name' => 'Last Name',
    'profile.firstname' => 'First Name',
    'profile.email' => 'Email Address',
    'profile.birthdate' => 'Date of Birth',
    'profile.gender' => 'Gender',
    'profile.language' => 'Primary Language',
    'profile.age' => 'Age',
    'profile.years_old' => 'years old',
    'profile.roles' => 'Role(s)',
    'profile.no_roles' => 'No role assigned',
    'profile.updated' => 'Profile updated successfully.',
    'profile.error_update' => 'Error updating profile.',
    'profile.fields_required' => 'Name, first name and email are required.',
    'profile.email_invalid' => 'Invalid email address.',
    'profile.detailed_info' => 'Detailed Information:',
    'profile.not_specified' => 'Not specified',

    // =========================================================================
    // SETTINGS
    // =========================================================================
    'settings.title' => 'Account Settings',
    'settings.theme' => 'Theme',
    'settings.theme.light' => 'Light (default)',
    'settings.theme.dark' => 'Classic Dark',
    'settings.theme.catppuccin' => 'Catppuccin',
    'settings.settings.theme.gruvbox' => 'Gruvbox',
    'settings.language' => 'Language',
    'settings.language.fr' => 'FranÃ§ais',
    'settings.language.en' => 'English',
    'settings.apply_theme' => 'Apply Theme',
    'settings.apply_language' => 'Apply Language',
    'settings.personal_info' => 'View my personal information',
    'settings.logout' => 'Logout',
    'settings.theme_changed' => 'Theme changed.',
    'settings.language_changed' => 'Language changed.',

    // =========================================================================
    // AUTHENTICATION
    // =========================================================================
    'auth.login' => 'Login',
    'auth.register' => 'Sign Up',
    'auth.logout' => 'Logout',
    'auth.email' => 'Email / Username',
    'auth.password' => 'Password',
    'auth.firstname' => 'First Name',
    'auth.lastname' => 'Last Name',
    'auth.confirm_password' => 'Confirm Password',
    'auth.submit_login' => 'Sign In',
    'auth.submit_register' => 'Create Account',
    'auth.forgot_password' => 'Forgot password?',
    'auth.no_account' => 'Don\'t have an account?',
    'auth.has_account' => 'Already have an account?',
    'auth.login_here' => 'Login here',
    'auth.register_here' => 'Sign up here',
    'auth.error_credentials' => 'Invalid credentials.',
    'auth.error_email_exists' => 'This email is already in use.',
    'auth.error_password_mismatch' => 'Passwords do not match.',
    'auth.error_password_short' => 'Password must be at least 8 characters.',
    'auth.logged_out' => 'You have been logged out.',

    // =========================================================================
    // NOTIFICATIONS
    // =========================================================================
    'notif.title' => 'Notifications',
    'notif.empty' => 'Nothing to read.',
    'notif.mark_read' => 'Mark as read',
    'notif.mark_all_read' => 'Mark all as read',
    'notif.unread' => 'Unread',
    'notif.just_now' => 'Just now',
    'notif.minutes_ago' => '{count} min ago',
    'notif.hours_ago' => '{count} h ago',
    'notif.days_ago' => '{count} d ago',

    // =========================================================================
    // CONSENT / RGPD
    // =========================================================================
    'consent.title' => 'Consent Form',
    'consent.description' => 'Experiment Description',
    'consent.purpose' => 'Purpose of the Experiment',
    'consent.procedure' => 'Procedure',
    'consent.duration' => 'Estimated Duration',
    'consent.risks' => 'Risks and Discomforts',
    'consent.benefits' => 'Expected Benefits',
    'consent.data' => 'Data Collected',
    'consent.rights' => 'Your Rights (GDPR)',
    'consent.contact' => 'Contact for Questions',
    'consent.agree' => 'I agree to participate',
    'consent.disagree' => 'I decline to participate',
    'consent.signature' => 'Signature',
    'consent.date' => 'Date',
    'consent.signed' => 'Consent recorded.',
    'consent.already_signed' => 'You have already given your consent.',
    'consent.description' => 'Consent Form Description',
    'consent.purpose' => 'Purpose of the Experiment',
    'consent.purpose_desc' => 'This experiment aims to study human behavior and cognitive processes in controlled conditions.',
    'consent.procedure' => 'Procedure',
    'consent.procedure_desc' => 'You will be asked to perform various tasks while we measure your responses.',
    'consent.duration' => 'Estimated Duration',
    'consent.duration_desc' => 'The experiment will take approximately 30-60 minutes.',
    'consent.risks' => 'Risks and Discomforts',
    'consent.risks_desc' => 'There are no known risks beyond those of everyday life. You may stop at any time.',
    'consent.benefits' => 'Expected Benefits',
    'consent.benefits_desc' => 'Your participation contributes to scientific research. No direct personal benefit is expected.',
    'consent.data_desc' => 'We collect anonymized performance data and demographic information.',
    'consent.rights_access' => 'Right to access your data',
    'consent.rights_rectify' => 'Right to rectify inaccurate data',
    'consent.rights_erase' => 'Right to erasure (right to be forgotten)',
    'consent.rights_restrict' => 'Right to restrict processing',
    'consent.rights_portability' => 'Right to data portability',
    'consent.rights_object' => 'Right to object to processing',
    'consent.rights_withdraw' => 'Right to withdraw consent at any time',
    'consent.rights_contact' => 'Contact for exercising rights',
    'consent.refused' => 'Consent Refused',
    'consent.pending' => 'Awaiting Your Decision',
    'consent.decision' => 'Your Decision',
    'consent.submit' => 'Submit Consent',
    'consent.update' => 'Update Consent',
    'consent.management' => 'Consent Management',
    'consent.list_title' => 'Signed Consents',
    'consent.total_signed' => 'Total Signed',
    'consent.accepted' => 'Accepted',
    'consent.no_consentements' => 'No consents recorded yet.',
    'consent.registered_participants' => 'Registered Participants',
    'consent.registration_date' => 'Registration Date',
    'consent.consent_status' => 'Consent Status',
    'consent.no_registered' => 'No participants registered yet.',
    'consent.view_participants' => 'View Participants',

    // =========================================================================
    // RETRIBUTION
    // =========================================================================
    'retr.title' => 'My Retributions',
    'retr.amount' => 'Amount',
    'retr.status' => 'Status',
    'retr.date' => 'Date',
    'retr.experiment' => 'Experiment',
    'retr.status.pending' => 'Pending',
    'retr.status.sent' => 'Sent',
    'retr.status.paid' => 'Paid',
    'retr.none' => 'No retributions at the moment.',
    'retr.management' => 'Retribution Management',
    'retr.statistics' => 'Statistics',
    'retr.total_count' => 'Total',
    'retr.total_amount' => 'Total Amount',
    'retr.paid_amount' => 'Paid Amount',
    'retr.create_new' => 'Create New Retribution',
    'retr.participant' => 'Participant',
    'retr.select_participant' => 'Select a participant',
    'retr.amount_label' => 'Amount',
    'retr.status_label' => 'Status',
    'retr.create' => 'Create',
    'retr.update' => 'Update',
    'retr.updated' => 'Retribution updated.',
    'retr.error' => 'Error',
    'retr.success' => 'Success',
    'retr.no_registered' => 'No participants registered yet.',
    'retr.auto_create_notice' => 'Retributions are automatically created for accepted participants.',
    'retr.existing' => 'Existing Retributions',
    'retr.view_participants' => 'View Participants',
    'retr.my_retributions' => 'My Retributions',

    // =========================================================================
    // QUESTIONNAIRES
    // =========================================================================
    'quest.title' => 'My Questionnaires',
    'quest.respond' => 'Respond',
    'quest.submitted' => 'Submitted on',
    'quest.pending' => 'Pending',
    'quest.completed' => 'Completed',
    'quest.none' => 'No questionnaires to fill out.',

    // =========================================================================
    // SLOTS / CRÃ‰NEAUX
    // =========================================================================
    'slot.title' => 'Available Slots',
    'slot.select' => 'Select a Slot',
    'slot.date' => 'Date',
    'slot.time' => 'Time',
    'slot.room' => 'Room',
    'slot.capacity' => 'Capacity',
    'slot.available' => 'Available',
    'slot.full' => 'Full',
    'slot.registered' => 'Registered',
    'slot.no_slots' => 'No slots available.',

    // =========================================================================
    // ADMIN
    // =========================================================================
    'admin.title' => 'Administration',
    'admin.users' => 'User Management',
    'admin.roles' => 'Role Management',
    'admin.stats' => 'Global Statistics',
    'admin.logs' => 'Activity Logs',
    'admin.user.activate' => 'Activate',
    'admin.user.deactivate' => 'Deactivate',
    'admin.user.delete' => 'Delete',
    'admin.user.change_role' => 'Change Role',

    // =========================================================================
    // ERRORS / MESSAGES
    // =========================================================================
    'error.404' => 'Page Not Found',
    'error.403' => 'Access Denied',
    'error.500' => 'Server Error',
    'error.session_expired' => 'Your session has expired. Please reload and try again.',
    'error.csrf' => 'Invalid security token.',
    'error.database' => 'Database error.',
    'error.unknown' => 'An unexpected error occurred.',

    // =========================================================================
    // ACCESSIBILITY / SKIP LINKS
    // =========================================================================
    'a11y.skip_main' => 'Skip to main content',
    'a11y.skip_nav' => 'Skip to main navigation',
    'a11y.skip_actions' => 'Skip to user actions',
    'a11y.toggle_theme' => 'Toggle theme',
    'a11y.toggle_notifications' => 'Notifications',
    'a11y.open_calendar' => 'Calendar',
    'a11y.open_settings' => 'Settings',
    'a11y.user_profile' => 'User profile',
    'a11y.enable_light' => 'Enable light mode',
    'a11y.enable_dark' => 'Enable dark mode',

    // =========================================================================
    // FOOTER / LEGAL
    // =========================================================================
    'footer.hosted_by' => 'Hosted by',
    'footer.contact' => 'Contact',
    'footer.legal' => 'Legal',
    'footer.privacy' => 'Privacy Policy',
    'footer.cookies' => 'Cookies',
    'footer.accessibility' => 'Accessibility',
    'footer.rights' => 'All rights reserved.',
    'footer.about' => 'Our Platform',
    'footer.description' => 'A platform dedicated to managing, tracking, and organizing experiments.',
    'footer.navigation' => 'Navigation',
    'footer.legal_info' => 'Legal Information',

    // =========================================================================
    // ICONS / ARIA LABELS
    // =========================================================================
    'icon.bell' => 'Notification bell',
    'icon.calendar' => 'Calendar',
    'icon.sun' => 'Sun',
    'icon.moon' => 'Moon',
    'icon.settings' => 'Settings',
    'icon.flag.fr' => 'French',
    'icon.flag.en' => 'English',

    // =========================================================================
    // THEME / LANGUAGE TOGGLE (JS)
    // =========================================================================
    'theme.activate_light' => 'Enable light mode',
    'theme.activate_dark' => 'Enable dark mode',
    'lang.switch_to_en' => 'Switch to English',
    'lang.switch_to_fr' => 'Switch to French',

    // =========================================================================
    // ABOUT / CONTACT
    // =========================================================================
    'about.title' => 'About LabExp',
    'about.mission' => 'Our Mission',
    'about.features' => 'Features',
    'contact.title' => 'Contact Us',
    'contact.form.name' => 'Your Name',
    'contact.form.email' => 'Your Email',
    'contact.form.subject' => 'Subject',
    'contact.form.message' => 'Message',
    'contact.form.send' => 'Send',
    'contact.form.sent' => 'Message sent successfully.',
    'contact.form.error' => 'Error sending message.',

    // =========================================================================
    // VALIDATION MESSAGES
    // =========================================================================
    'validation.required' => 'This field is required.',
    'validation.email' => 'Invalid email format.',
    'validation.min_length' => 'Minimum {min} characters.',
    'validation.max_length' => 'Maximum {max} characters.',
    'validation.date_format' => 'Invalid date format (DD/MM/YYYY).',
    'validation.date_future' => 'Date must be in the future.',
    'validation.date_past' => 'Date must be in the past.',
    'validation.number' => 'Must be a number.',
    'validation.integer' => 'Must be an integer.',
    'validation.positive' => 'Must be positive.',

    // =========================================================================
    // CALENDAR
    // =========================================================================
    'calendar.mon' => 'Mo',
    'calendar.tue' => 'Tu',
    'calendar.wed' => 'We',
    'calendar.thu' => 'Th',
    'calendar.fri' => 'Fr',
    'calendar.sat' => 'Sa',
    'calendar.sun' => 'Su',
    'calendar.no_events' => 'No events in progress',
    'calendar.upcoming' => 'Upcoming events',
    'calendar.loading' => 'Loadingâ€¦',
    'calendar.month_year' => 'Month and year',
    'calendar.month_view' => 'Monthly view',
    'calendar.jan' => 'January',
    'calendar.feb' => 'February',
    'calendar.mar' => 'March',
    'calendar.apr' => 'April',
    'calendar.may' => 'May',
    'calendar.jun' => 'June',
    'calendar.jul' => 'July',
    'calendar.aug' => 'August',
    'calendar.sep' => 'September',
    'calendar.oct' => 'October',
    'calendar.nov' => 'November',
    'calendar.dec' => 'December',
    'gender.male' => 'Male',
    'gender.female' => 'Female',
    'gender.other' => 'Other',
];
