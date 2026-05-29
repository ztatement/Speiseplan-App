/speiseplan
│
├── index.php                     → Startseite (zentraler Einstiegspunkt)
├── login.php                     → Login-Seite
├── logout.php                    → Logout-Funktion
├── update.php                    → Datenbank-Migrationen und -Initialisierung
├── .htaccess                     → Apache Rewrite Rules für saubere URLs
│
├── /app
│   ├── config.php                → Globale Konfigurationen
│   │
│   ├── /Core
│   │     ├── Assets.php          → Verwaltung von CSS/JS-Assets
│   │     ├── ErrorHandler.php    → Zentrale Fehlerbehandlung und Logging
│   │     └── (weitere Core-Klassen)
│   │
│   ├── /Controllers
│   │     ├── BaseController.php  → Basis-Controller mit gemeinsamen Funktionen
│   │     ├── AdminController.php → Controller für Admin-Bereich
│   │     ├── AuthController.php  → Controller für Authentifizierung
│   │     ├── ErrorController.php → Controller für Fehlerseiten (z.B. 404, 500)
│   │     └── PlanController.php  → Controller für die Speiseplan-Ansichten
│   │
│   ├── /Models
│   │     ├── Database.php        → Datenbank-Verbindung und -Operationen
│   │     ├── Plan.php            → Modell für Speiseplan-Einträge
│   │     ├── Komponente.php      → Modell für Gerichte und deren Komponenten
│   │     ├── User.php            → Modell für Benutzerverwaltung
│   │     ├── Setting.php         → Modell für globale Einstellungen
│   │     ├── Holiday.php         → Modell für Feiertagsdaten (Cache)
│   │     ├── HolidayException.php→ Modell für Feiertags-Ausnahmen
│   │     ├── Allergen.php        → Modell für Allergen-Stammdaten
│   │     ├── Zusatzstoff.php     → Modell für Zusatzstoff-Stammdaten
│   │     ├── Rezept.php          → Modell für Rezeptverwaltung
│   │     ├── Umrechnung.php      → Modell für Umrechnungsfaktoren (Einheiten)
│   │     └── GroupFactor.php     → Modell für Warengruppen-Faktoren
│   │
│   └── /Views
│         ├── layout.php          → Haupt-Layout-Datei (HTML-Grundgerüst)
│         ├── menu.php            → Navigationsmenü
│         ├── plan_list.php       → Ansicht für den öffentlichen Speiseplan
│         ├── plan_form.php       → Formular für die Wocheneingabe
│         ├── admin_dashboard.php → Admin-Dashboard-Ansicht
│         ├── admin_edit.php      → Formular zum Bearbeiten einzelner Einträge
│         ├── admin_calendar.php  → Kalenderansicht für den Speiseplan
│         ├── admin_settings.php  → System-Einstellungen
│         ├── admin_komponenten.php → Komponenten-Verwaltung
│         ├── admin_allergens.php → Allergen-Verwaltung
│         ├── admin_zusatzstoffe.php → Zusatzstoff-Verwaltung
│         ├── admin_users.php     → Benutzerverwaltung
│         ├── admin_logs.php      → Log- und Backup-Ansicht
│         ├── admin_recipes.php   → Rezeptverwaltung
│         ├── admin_umrechnungen.php → Umrechnungs-Stammdaten
│         ├── admin_statistics.php → Statistik-Ansicht
│         ├── admin_legal.php     → Rechtstexte bearbeiten
│         ├── print_recipe.php    → Druckansicht für einzelne Rezepte
│         ├── print_*.php         → Druckansichten für Speisepläne (z.B. print_kids.php)
│         ├── shopping_list_print.php → Druckansicht für die Einkaufsliste
│         ├── impressum.php       → Impressum-Seite
│         ├── datenschutz.php     → Datenschutzerklärung
│         └── error.php           → Fehlerseite (z.B. 404, 500)
│
├── /assets
│   ├── /css                      → CSS-Dateien (style.css, print.css)
│   └── /js                       → JavaScript-Dateien (scripts.js)
│
├── /data
│   ├── speiseplan.db             → Die SQLite-Datenbankdatei
│   └── /vault                    → Ordner für automatische Datenbank-Backups
│
└── /.logs                        → Ordner für verschiedene Log-Dateien (activity.log, php_errors.log, pin.log, js_errors.log)
