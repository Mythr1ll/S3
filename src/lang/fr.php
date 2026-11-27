<?php

return [
    // =========================================================================
    // GENERAL / COMMON
    // =========================================================================
    'app.name' => 'LabExp',
    'app.tagline' => 'Gestion des expérimentations',
    'loading' => 'Chargement...',
    'save' => 'Enregistrer',
    'cancel' => 'Annuler',
    'delete' => 'Supprimer',
    'edit' => 'Modifier',
    'view' => 'Voir',
    'search' => 'Rechercher',
    'filter' => 'Filtrer',
    'reset' => 'Réinitialiser',
    'confirm' => 'Confirmer',
    'back' => 'Retour',
    'next' => 'Suivant',
    'previous' => 'Précédent',
    'close' => 'Fermer',
    'yes' => 'Oui',
    'no' => 'Non',
    'ok' => 'OK',
    'error' => 'Erreur',
    'success' => 'Succès',
    'warning' => 'Attention',
    'info' => 'Information',
    'required' => 'Obligatoire',
    'optional' => 'Optionnel',
    'none' => 'Aucun',
    'all' => 'Tous',
    'actions' => 'Actions',
    'status' => 'Statut',
    'date' => 'Date',
    'name' => 'Nom',
    'description' => 'Description',
    'email' => 'Email',
    'role' => 'Rôle',
    'roles' => 'Rôles',

    // =========================================================================
    // NAVIGATION / HEADER
    // =========================================================================
    'nav.home' => 'Accueil',
    'nav.my_experiments' => 'Mes expérimentations',
    'nav.my_registrations' => 'Mes inscriptions',
    'nav.experiments' => 'Mes expérimentations',
    'nav.users' => 'Utilisateurs',
    'nav.admin' => 'Administration',
    'nav.login' => 'Connexion',
    'nav.register' => 'Créer un compte',
    'nav.logout' => 'Déconnexion',
    'nav.profile' => 'Profil',
    'nav.settings' => 'Paramètres',
    'nav.notifications' => 'Notifications',
    'nav.calendar' => 'Calendrier',
    'nav.about' => 'À propos',
    'nav.contact' => 'Contact',
    'nav.legal' => 'Mentions légales',

    // =========================================================================
    // HOME PAGE
    // =========================================================================
    'home.latest_experiments' => 'Dernières expérimentations',
    'home.news' => 'Actualités',
    'home.no_experiments' => 'Aucune expérimentation pour le moment.',
    'home.no_news' => 'Aucune actualité pour le moment.',
    'home.register_btn' => 'S\'inscrire',
    'home.welcome' => 'Bienvenue sur LabExp',
    'home.description' => 'Plateforme de gestion et de suivi des expérimentations du laboratoire.',

    // =========================================================================
    // EXPERIMENTATIONS (Enseignant-chercheur)
    // =========================================================================
    'expe.title' => 'Mes expérimentations',
    'expe.new' => 'Nouvelle expérimentation',
    'expe.edit' => 'Modifier l\'expérimentation',
    'expe.delete' => 'Supprimer l\'expérimentation',
    'expe.name' => 'Nom de l\'expérimentation',
    'expe.description' => 'Description',
    'expe.status' => 'Statut',
    'expe.start_date' => 'Date de début',
    'expe.end_date' => 'Date de fin',
    'expe.status.active' => 'En cours',
    'expe.status.completed' => 'Terminée',
    'expe.status.stopped' => 'Stoppée',
    'expe.status.paused' => 'En pause',
    'expe.status.archived' => 'Archivée',
    'expe.created' => 'Expérimentation créée avec succès.',
    'expe.updated' => 'Expérimentation modifiée avec succès.',
    'expe.deleted' => 'Expérimentation supprimée.',
    'expe.not_found' => 'Expérimentation introuvable.',
    'expe.error_create' => 'Erreur lors de la création.',
    'expe.error_update' => 'Erreur lors de la modification.',
    'expe.error_delete' => 'Erreur lors de la suppression.',
    'expe.name_required' => 'Le nom est obligatoire.',
    'expe.name_max' => 'Le nom ne peut pas dépasser 100 caractères.',
    'expe.dates_invalid' => 'Dates invalides : la fin doit être postérieure au début.',
    'expe.no_selection' => 'Aucune expérimentation sélectionnée',
    'expe.select_or_create' => 'Choisissez une expérimentation dans la liste ou créez-en une nouvelle.',
    'expe.create_first' => 'Créer une expérimentation',
    'expe.search_placeholder' => 'Rechercher...',
    'expe.owner' => 'Propriétaire',
    'expe.no_summary' => 'Aucun résumé renseigné.',
    'expe.login_required' => 'Connectez-vous pour accéder à vos expérimentations.',
    'expe.no_results' => 'Aucun résultat pour cette recherche.',
    'expe.confirm_delete' => 'Supprimer cette expérimentation ainsi que ses créneaux, inscriptions et données associées ? Cette action est définitive.',
    'expe.delete_warning' => 'La suppression efface également les créneaux et les données qui en dépendent.',
    'expe.description_placeholder' => 'Décrivez brièvement l\'expérimentation...',

    // =========================================================================
    // PARTICIPANT VIEWS
    // =========================================================================
    'part.my_experiments' => 'Mes expérimentations',
    'part.experiment_details' => 'Détails de l\'expérimentation',
    'part.statistics' => 'Statistiques',
    'part.global_view' => 'Vue globale',
    'part.statistical_view' => 'Vue Statistique',
    'part.management' => 'Gestion de l\'expérimentation',
    'part.participants' => 'Participants',
    'part.description' => 'Description :',
    'part.members' => 'Membres de l\'expérimentation',
    'part.no_members' => 'Aucun membre pour le moment.',
    'part.remove_me' => 'Me retirer',
    'part.register' => 'S\'inscrire',
    'part.unregister' => 'Se désinscrire',
    'part.status.pending' => 'En attente',
    'part.status.accepted' => 'Acceptée',
    'part.status.rejected' => 'Refusée',
    'part.status.cancelled' => 'Annulée',

    // =========================================================================
    // REGISTRATIONS / INSCRIPTIONS
    // =========================================================================
    'reg.title' => 'Mes inscriptions',
    'reg.manage' => 'Gérez vos inscriptions aux créneaux expérimentaux.',
    'reg.none' => 'Aucune inscription pour le moment.',
    'reg.date' => 'Date d\'inscription',
    'reg.slot' => 'Créneau',
    'reg.experiment' => 'Expérimentation',
    'reg.status' => 'Statut',
    'reg.retribution' => 'Rétribution',
    'reg.amount' => 'Montant',
    'reg.confirm_unregister' => 'Êtes-vous sûr de vouloir vous désinscrire ?',

    // =========================================================================
    // STATISTICS
    // =========================================================================
    'stats.title' => 'Statistiques de l\'expérimentation',
    'stats.cumulative_registrations' => 'Inscriptions cumulées',
    'stats.accepted_registrations' => 'Inscriptions acceptées',
    'stats.retribution_per_registration' => 'Rétribution par inscription',
    'stats.fill_rate_per_slot' => 'Taux de remplissage par créneau',
    'stats.distribution_over_time' => 'Répartition des inscriptions dans le temps',
    'stats.accepted_pct' => 'Acceptées (%)',
    'stats.pending_pct' => 'En attente (%)',
    'stats.per_slot' => 'Par créneau',
    'stats.per_day' => 'Par jour',

    // =========================================================================
    // PARTICIPANTS MANAGEMENT (Enseignant-chercheur)
    // =========================================================================
    'partmgmt.title' => 'Participants de l\'expérimentation',
    'partmgmt.name' => 'Nom',
    'partmgmt.email' => 'Email',
    'partmgmt.registration_date' => 'Date d\'inscription',
    'partmgmt.retribution' => 'Rétribution',
    'partmgmt.no_participants' => 'Aucun participant pour cette expérimentation.',

    // =========================================================================
    // PROFILE
    // =========================================================================
    'profile.title' => 'Profil utilisateur',
    'profile.edit' => 'Modifier le profil',
    'profile.name' => 'Nom',
    'profile.firstname' => 'Prénom',
    'profile.email' => 'Adresse email',
    'profile.birthdate' => 'Date de naissance',
    'profile.gender' => 'Genre',
    'profile.language' => 'Langue principale',
    'profile.age' => 'Âge',
    'profile.years_old' => 'ans',
    'profile.roles' => 'Rôle(s)',
    'profile.no_roles' => 'Aucun rôle attribué',
    'profile.updated' => 'Profil mis à jour avec succès.',
    'profile.error_update' => 'Erreur lors de la mise à jour du profil.',
    'profile.fields_required' => 'Le nom, le prénom et l\'email sont obligatoires.',
    'profile.email_invalid' => 'Adresse email invalide.',
    'profile.detailed_info' => 'Informations détaillées :',
    'profile.not_specified' => 'Non renseigné',

    // =========================================================================
    // SETTINGS
    // =========================================================================
    'settings.title' => 'Paramètres du compte',
    'settings.theme' => 'Thème',
    'settings.theme.light' => 'Clair (par défaut)',
    'settings.theme.dark' => 'Sombre classique',
    'settings.theme.catppuccin' => 'Catppuccin',
    'settings.settings.theme.gruvbox' => 'Gruvbox',
    'settings.language' => 'Langue',
    'settings.language.fr' => 'Français',
    'settings.language.en' => 'English',
    'settings.apply_theme' => 'Appliquer le thème',
    'settings.apply_language' => 'Appliquer la langue',
    'settings.personal_info' => 'Voir mes informations personnelles',
    'settings.logout' => 'Déconnexion',
    'settings.theme_changed' => 'Thème modifié.',
    'settings.language_changed' => 'Langue modifiée.',

    // =========================================================================
    // AUTHENTICATION
    // =========================================================================
    'auth.login' => 'Connexion',
    'auth.register' => 'Créer un compte',
    'auth.logout' => 'Déconnexion',
    'auth.email' => 'Email / Identifiant',
    'auth.password' => 'Mot de passe',
    'auth.firstname' => 'Prénom',
    'auth.lastname' => 'Nom',
    'auth.confirm_password' => 'Confirmer le mot de passe',
    'auth.submit_login' => 'Se connecter',
    'auth.submit_register' => 'Créer le compte',
    'auth.forgot_password' => 'Mot de passe oublié ?',
    'auth.no_account' => 'Pas encore de compte ?',
    'auth.has_account' => 'Déjà un compte ?',
    'auth.login_here' => 'Connectez-vous ici',
    'auth.register_here' => 'Inscrivez-vous ici',
    'auth.error_credentials' => 'Identifiants incorrects.',
    'auth.error_email_exists' => 'Cet email est déjà utilisé.',
    'auth.error_password_mismatch' => 'Les mots de passe ne correspondent pas.',
    'auth.error_password_short' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'auth.logged_out' => 'Vous avez été déconnecté.',

    // =========================================================================
    // NOTIFICATIONS
    // =========================================================================
    'notif.title' => 'Notifications',
    'notif.empty' => 'Rien à lire.',
    'notif.mark_read' => 'Marquer comme lu',
    'notif.mark_all_read' => 'Tout marquer comme lu',
    'notif.unread' => 'Non lu',
    'notif.just_now' => 'À l\'instant',
    'notif.minutes_ago' => 'Il y a {count} min',
    'notif.hours_ago' => 'Il y a {count} h',
    'notif.days_ago' => 'Il y a {count} j',

    // =========================================================================
    // CONSENT / RGPD
    // =========================================================================
    'consent.title' => 'Formulaire de consentement',
    'consent.description' => 'Description de l\'expérimentation',
    'consent.purpose' => 'Finalité de l\'expérimentation',
    'consent.procedure' => 'Déroulement',
    'consent.duration' => 'Durée estimée',
    'consent.risks' => 'Risques et inconvénients',
    'consent.benefits' => 'Bénéfices attendus',
    'consent.data' => 'Données collectées',
    'consent.rights' => 'Vos droits (RGPD)',
    'consent.contact' => 'Contact pour questions',
    'consent.agree' => 'J\'accepte de participer',
    'consent.disagree' => 'Je refuse de participer',
    'consent.signature' => 'Signature',
    'consent.date' => 'Date',
    'consent.signed' => 'Consentement enregistré.',
    'consent.already_signed' => 'Vous avez déjà donné votre consentement.',
    'consent.description' => 'Description du formulaire de consentement',
    'consent.purpose' => 'Finalité de l\'expérimentation',
    'consent.purpose_desc' => 'Cette expérimentation vise à étudier le comportement et les processus cognitifs humains dans des conditions contrôlées.',
    'consent.procedure' => 'Déroulement',
    'consent.procedure_desc' => 'Il vous sera demandé d\'effectuer diverses tâches pendant que nous mesurerons vos réponses.',
    'consent.duration' => 'Durée estimée',
    'consent.duration_desc' => 'L\'expérimentation durera environ 30 à 60 minutes.',
    'consent.risks' => 'Risques et inconvénients',
    'consent.risks_desc' => 'Il n\'y a pas de risques connus au-delà de ceux de la vie quotidienne. Vous pouvez arrêter à tout moment.',
    'consent.benefits' => 'Bénéfices attendus',
    'consent.benefits_desc' => 'Votre participation contribue à la recherche scientifique. Aucun bénéfice personnel direct n\'est attendu.',
    'consent.data_desc' => 'Nous collectons des données de performance anonymisées et des informations démographiques.',
    'consent.rights_access' => 'Droit d\'accès à vos données',
    'consent.rights_rectify' => 'Droit de rectification des données inexactes',
    'consent.rights_erase' => 'Droit à l\'effacement (droit à l\'oubli)',
    'consent.rights_restrict' => 'Droit à la limitation du traitement',
    'consent.rights_portability' => 'Droit à la portabilité des données',
    'consent.rights_object' => 'Droit d\'objection au traitement',
    'consent.rights_withdraw' => 'Droit de retirer votre consentement à tout moment',
    'consent.rights_contact' => 'Contact pour exercer vos droits',
    'consent.refused' => 'Consentement refusé',
    'consent.pending' => 'En attente de votre décision',
    'consent.decision' => 'Votre décision',
    'consent.submit' => 'Soumettre le consentement',
    'consent.update' => 'Mettre à jour le consentement',
    'consent.management' => 'Gestion des consentements',
    'consent.list_title' => 'Consentements signés',
    'consent.total_signed' => 'Total signés',
    'consent.accepted' => 'Accepté',
    'consent.no_consentements' => 'Aucun consentement enregistré pour le moment.',
    'consent.registered_participants' => 'Participants inscrits',
    'consent.registration_date' => 'Date d\'inscription',
    'consent.consent_status' => 'Statut du consentement',
    'consent.no_registered' => 'Aucun participant inscrit pour le moment.',
    'consent.view_participants' => 'Voir les participants',

    // =========================================================================
    // RETRIBUTION
    // =========================================================================
    'retr.title' => 'Mes rétributions',
    'retr.amount' => 'Montant',
    'retr.status' => 'Statut',
    'retr.date' => 'Date',
    'retr.experiment' => 'Expérimentation',
    'retr.status.pending' => 'En attente',
    'retr.status.sent' => 'Envoyée',
    'retr.status.paid' => 'Payée',
    'retr.none' => 'Aucune rétribution pour le moment.',
    'retr.management' => 'Gestion des rétributions',
    'retr.statistics' => 'Statistiques',
    'retr.total_count' => 'Total',
    'retr.total_amount' => 'Montant total',
    'retr.paid_amount' => 'Montant payé',
    'retr.create_new' => 'Créer une nouvelle rétribution',
    'retr.participant' => 'Participant',
    'retr.select_participant' => 'Sélectionner un participant',
    'retr.amount_label' => 'Montant',
    'retr.status_label' => 'Statut',
    'retr.create' => 'Créer',
    'retr.update' => 'Mettre à jour',
    'retr.updated' => 'Rétribution mise à jour.',
    'retr.error' => 'Erreur',
    'retr.success' => 'Succès',
    'retr.no_registered' => 'Aucun participant inscrit pour le moment.',
    'retr.auto_create_notice' => 'Les rétributions sont automatiquement créées pour les participants acceptés.',
    'retr.existing' => 'Rétributions existantes',
    'retr.view_participants' => 'Voir les participants',
    'retr.my_retributions' => 'Mes rétributions',

    // =========================================================================
    // QUESTIONNAIRES
    // =========================================================================
    'quest.title' => 'Mes questionnaires',
    'quest.respond' => 'Répondre',
    'quest.submitted' => 'Soumis le',
    'quest.pending' => 'En attente',
    'quest.completed' => 'Terminé',
    'quest.none' => 'Aucun questionnaire à remplir.',

    // =========================================================================
    // SLOTS / CRÉNEAUX
    // =========================================================================
    'slot.title' => 'Créneaux disponibles',
    'slot.select' => 'Choisir un créneau',
    'slot.date' => 'Date',
    'slot.time' => 'Heure',
    'slot.room' => 'Salle',
    'slot.capacity' => 'Places',
    'slot.available' => 'Disponible',
    'slot.full' => 'Complet',
    'slot.registered' => 'Inscrit',
    'slot.no_slots' => 'Aucun créneau disponible.',

    // =========================================================================
    // ADMIN
    // =========================================================================
    'admin.title' => 'Administration',
    'admin.users' => 'Gestion des utilisateurs',
    'admin.roles' => 'Gestion des rôles',
    'admin.stats' => 'Statistiques globales',
    'admin.logs' => 'Journaux d\'activité',
    'admin.user.activate' => 'Activer',
    'admin.user.deactivate' => 'Désactiver',
    'admin.user.delete' => 'Supprimer',
    'admin.user.change_role' => 'Changer le rôle',

    // =========================================================================
    // ERRORS / MESSAGES
    // =========================================================================
    'error.404' => 'Page non trouvée',
    'error.403' => 'Accès refusé',
    'error.500' => 'Erreur serveur',
    'error.session_expired' => 'Votre session a expiré. Rechargez la page et réessayez.',
    'error.csrf' => 'Jeton de sécurité invalide.',
    'error.database' => 'Erreur de base de données.',
    'error.unknown' => 'Une erreur inattendue s\'est produite.',

    // =========================================================================
    // ACCESSIBILITY / SKIP LINKS
    // =========================================================================
    'a11y.skip_main' => 'Aller au contenu principal',
    'a11y.skip_nav' => 'Aller à la navigation principale',
    'a11y.skip_actions' => 'Aller aux actions utilisateur',
    'a11y.toggle_theme' => 'Basculer le thème',
    'a11y.toggle_notifications' => 'Notifications',
    'a11y.open_calendar' => 'Calendrier',
    'a11y.open_settings' => 'Paramètres',
    'a11y.user_profile' => 'Profil utilisateur',
    'a11y.enable_light' => 'Activer le mode clair',
    'a11y.enable_dark' => 'Activer le mode sombre',

    // =========================================================================
    // FOOTER / LEGAL
    // =========================================================================
    'footer.hosted_by' => 'Hébergé par',
    'footer.contact' => 'Contact',
    'footer.legal' => 'Mentions légales',
    'footer.privacy' => 'Politique de confidentialité',
    'footer.cookies' => 'Cookies',
    'footer.accessibility' => 'Accessibilité',
    'footer.rights' => 'Tous droits réservés.',
    'footer.about' => 'Notre plateforme',
    'footer.description' => 'Une plateforme dédiée à la gestion, au suivi et à l\'organisation des expérimentations.',
    'footer.navigation' => 'Navigation',
    'footer.legal_info' => 'Informations légales',

    // =========================================================================
    // ICONS / ARIA LABELS
    // =========================================================================
    'icon.bell' => 'Cloche de notification',
    'icon.calendar' => 'Calendrier',
    'icon.sun' => 'Soleil',
    'icon.moon' => 'Lune',
    'icon.settings' => 'Roue crantée',
    'icon.flag.fr' => 'Français',
    'icon.flag.en' => 'English',

    // =========================================================================
    // THEME / LANGUAGE TOGGLE (JS)
    // =========================================================================
    'theme.activate_light' => 'Activer le mode clair',
    'theme.activate_dark' => 'Activer le mode sombre',
    'lang.switch_to_en' => 'Passer en anglais',
    'lang.switch_to_fr' => 'Passer en français',

    // =========================================================================
    // ABOUT / CONTACT
    // =========================================================================
    'about.title' => 'À propos de LabExp',
    'about.mission' => 'Notre mission',
    'about.features' => 'Fonctionnalités',
    'contact.title' => 'Contactez-nous',
    'contact.form.name' => 'Votre nom',
    'contact.form.email' => 'Votre email',
    'contact.form.subject' => 'Sujet',
    'contact.form.message' => 'Message',
    'contact.form.send' => 'Envoyer',
    'contact.form.sent' => 'Message envoyé avec succès.',
    'contact.form.error' => 'Erreur lors de l\'envoi.',

    // =========================================================================
    // VALIDATION MESSAGES
    // =========================================================================
    'validation.required' => 'Ce champ est obligatoire.',
    'validation.email' => 'Format d\'email invalide.',
    'validation.min_length' => 'Minimum {min} caractères.',
    'validation.max_length' => 'Maximum {max} caractères.',
    'validation.date_format' => 'Format de date invalide (JJ/MM/AAAA).',
    'validation.date_future' => 'La date doit être dans le futur.',
    'validation.date_past' => 'La date doit être dans le passé.',
    'validation.number' => 'Doit être un nombre.',
    'validation.integer' => 'Doit être un nombre entier.',
    'validation.positive' => 'Doit être positif.',

    // =========================================================================
    // CALENDAR
    // =========================================================================
    'calendar.mon' => 'Lu',
    'calendar.tue' => 'Ma',
    'calendar.wed' => 'Me',
    'calendar.thu' => 'Je',
    'calendar.fri' => 'Ve',
    'calendar.sat' => 'Sa',
    'calendar.sun' => 'Di',
    'calendar.no_events' => 'Aucun évènement en cours',
    'calendar.upcoming' => 'Évènements à venir',
    'calendar.loading' => 'Chargement…',
    'calendar.month_year' => 'Mois et année',
    'calendar.month_view' => 'Vue mensuelle',
    'calendar.jan' => 'Janvier',
    'calendar.feb' => 'Février',
    'calendar.mar' => 'Mars',
    'calendar.apr' => 'Avril',
    'calendar.may' => 'Mai',
    'calendar.jun' => 'Juin',
    'calendar.jul' => 'Juillet',
    'calendar.aug' => 'Août',
    'calendar.sep' => 'Septembre',
    'calendar.oct' => 'Octobre',
    'calendar.nov' => 'Novembre',
    'calendar.dec' => 'Décembre',
    'gender.male' => 'Homme',
    'gender.female' => 'Femme',
    'gender.other' => 'Autre',
];