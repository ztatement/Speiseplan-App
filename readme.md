# 🍽️ Speiseplan Management System

Eine professionelle PHP-Webanwendung zur Verwaltung von Speiseplänen, Rezepten und Einkaufsmengen für die Gemeinschaftsverpflegung (Kitas, Schulen, Seniorenheime).

## ✨ Features

*   **Wochenplanung:** Übersichtliche Erstellung von Speiseplänen pro Kalenderwoche.
*   **Zielgruppen-Berechnung:** Automatische Skalierung von Portionsmengen für verschiedene Gruppen (Kids 55%, Junior 75%, Senior 90%, Normal 100%).
*   **Rezeptverwaltung:** Hinterlegung von Zubereitungsanleitungen und Zutatenlisten inkl. Warengruppen-Faktoren.
*   **Allergen- & Zusatzstoffmanagement:** Automatische Erkennung von Allergenen basierend auf Schlagworten und Verwaltung der Stammdaten.
*   **Einkaufsliste:** Generierung einer konsolidierten Einkaufsliste für die gesamte Woche inkl. Umrechnungsfaktoren (z.B. Gramm in Kilogramm).
*   **Feiertags-Integration:** Automatischer Abruf von Feiertagen über eine API mit Cache-Funktion und Eingabesperren für bestimmte Zielgruppen.
*   **Kalenderansicht:** Interaktive Monatsübersicht via FullCalendar für schnelles Bearbeiten per AJAX.
*   **Druckansichten:** Optimierte Layouts für Speisepläne, Rezept-Datenblätter und Einkaufslisten.
*   **Sicherheit & Administration:** Rollenbasiertes Zugriffssystem (Admin, Leitung, User), automatische Datenbank-Backups und Aktivitäts-Logs.
*   **Modernes UI:** Responsive Design mit Bootstrap 5, Dark-Mode Unterstützung und Live-Vorschau.

## 🚀 Installation

### Voraussetzungen
*   PHP 8.0 oder höher
*   SQLite3 PHP-Erweiterung
*   Schreibrechte für die Verzeichnisse `data/` und `.logs/`

### Setup
1.  Klonen Sie das Repository in Ihr Web-Verzeichnis.
2.  Passen Sie die Konfiguration in `app/config.php` an (Basis-URL, API-Keys etc.).
3.  Führen Sie das Initialisierungs-Script aus, um die Datenbankstruktur zu erstellen:
    ```bash
    php update.php
    ```
4.  Standard-Login nach Installation:
    *   **Benutzer:** `admin`
    *   **Passwort:** (Das bei der Installation gesetzte Initialpasswort)

## 🛠️ Technologien

*   **Backend:** PHP (MVC Architektur, ohne schwerfällige Frameworks)
*   **Datenbank:** SQLite (Dateibasiert, keine MySQL-Konfiguration nötig)
*   **Frontend:** Bootstrap 5, FullCalendar, Pell Editor, SweetAlert2
*   **API:** Integration von Feiertage-API für Deutschland

## 📂 Struktur

*   `app/Controllers/`: Logik der Anwendung (Routing & Request-Handling)
*   `app/Models/`: Datenbank-Interaktionen (SQLite)
*   `app/Views/`: Templates für die Benutzeroberfläche
*   `app/Core/`: Kernfunktionen (Assets, Error-Handling)
*   `data/`: Datenbank-Datei und automatische Backups (`vault/`)
*   `.logs/`: System-Logs (Fehler, Aktivitäten, PIN-Generierung)

## 🛡️ Sicherheitshinweise

*   Stellen Sie sicher, dass das Verzeichnis `data/` und `.logs/` per `.htaccess` oder Webserver-Konfiguration vor direktem Zugriff geschützt sind.
*   Ändern Sie nach dem ersten Login umgehend das Administrator-Passwort.
*   Regelmäßige Backups werden automatisch im Ordner `data/vault/` erstellt.

## 📝 Lizenz

Dieses Projekt ist unter der MIT-Lizenz lizenziert.

---
Erstellt mit ❤️ für die effiziente Küchenorganisation.
```