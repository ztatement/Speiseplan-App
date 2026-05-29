# 🔌 API-Dokumentation (AJAX-Schnittstellen)

Dieses Dokument beschreibt die verfügbaren AJAX-Endpunkte der Speiseplan-App. Alle Endpunkte werden über die `index.php` mit dem Parameter `action` aufgerufen.

## Basis-URL
`http://deine-domain.de/index.php?action=` oder bei aktiver `.htaccess`: `http://deine-domain.de/`

---

### 🔍 1. Gericht-Suche (Autocomplete)
Sucht nach Gerichten in den Stammdaten für die Autovervollständigung.

*   **Endpunkt:** `searchDishes`
*   **Methode:** `GET`
*   **Parameter:**
    *   `term` (string): Der Suchbegriff (min. 2 Zeichen).
*   **Rückgabe:** JSON-Array mit passenden Gerichtsnamen.
*   **Beispiel:** `searchDishes&term=Schnetzel` -> `["Zürcher Geschnetzeltes", "Puten-Geschnetzeltes"]`

---

### 📝 2. Details zu einer Komponente abrufen
Liefert die hinterlegten Zusatzstoffe/Allergene für ein bestimmtes Gericht.

*   **Endpunkt:** `getDishDetails`
*   **Methode:** `GET`
*   **Parameter:**
    *   `dish` (string): Der exakte Name des Gerichts.
*   **Rückgabe:** `{"components": "A, C, G"}`

---

### 📖 3. Rezept-Details abrufen
Lädt die vollständigen Rezeptinformationen (Anleitung und Zutaten) für das Modal in der Planansicht.

*   **Endpunkt:** `getRecipeDetails`
*   **Methode:** `GET`
*   **Parameter:**
    *   `dish` (string): Der Name des Gerichts.
*   **Rückgabe:**
    ```json
    {
      "success": true,
      "dish": "Gerichtsname",
      "anleitung": "Schritt 1...",
      "ingredients": [
        {"komponente": "Salz", "menge_kids": 5, "einheit": "g", "gruppe": "Gewürze", ...}
      ],
      "activeColumn": "menge_kids"
    }
    ```

---

### 📅 4. Kalender-Eintrag speichern/aktualisieren
Speichert einen Eintrag direkt aus der Kalenderansicht (FullCalendar).

*   **Endpunkt:** `saveAjax`
*   **Methode:** `POST`
*   **Berechtigung:** Admin oder Leitung
*   **Parameter (FormData):**
    *   `id` (int, optional): Die ID des Eintrags bei Updates.
    *   `date` (string): Datum im Format `YYYY-MM-DD`.
    *   `gericht` (string): Name des Hauptgerichts.
    *   `beilage` (string, optional): Beilage.
    *   `zusatzstoffe` (string, optional): Liste der Kürzel.
*   **Rückgabe:** `{"success": true, "id": 123}` oder `{"success": false, "message": "Fehlermeldung"}`

---

### 🗑️ 5. Kalender-Eintrag löschen
Entfernt einen Eintrag über das Kalender-Modal.

*   **Endpunkt:** `deleteAjax`
*   **Methode:** `POST`
*   **Berechtigung:** Admin oder Leitung
*   **Parameter (FormData):**
    *   `id` (int): Die ID des zu löschenden Eintrags.
*   **Rückgabe:** `{"success": true}`

---

### 🐞 6. JavaScript-Fehler loggen
Übermittelt clientseitige Fehler an den Server zur Protokollierung in `.logs/js_errors.log`.

*   **Endpunkt:** `logJsError`
*   **Methode:** `POST`
*   **Payload:** JSON-Body
*   **Struktur:**
    ```json
    {
      "type": "Uncaught ReferenceError",
      "message": "xyz is not defined",
      "currentUrl": "...",
      "userAgent": "...",
      "user": "admin"
    }
    ```
*   **Rückgabe:** `{"success": true}`

---

## Fehlerbehandlung

Die API nutzt Standard-HTTP-Statuscodes:
*   `200 OK`: Anfrage erfolgreich verarbeitet.
*   `403 Forbidden`: Sitzung abgelaufen oder unzureichende Rechte.
*   `404 Not Found`: Unbekannte Action.
*   `500 Internal Server Error`: Datenbankfehler oder PHP-Absturz (Details im `php_errors.log`).

Bei `saveAjax` und `deleteAjax` wird zusätzlich ein JSON-Objekt mit `success: false` und einer `message` zurückgegeben, wenn die Validierung fehlschlägt (z.B. Feiertags-Sperre).
```

Stand der Dokumentation: Version 1.2.0, deckt alle im `AdminController` implementierten AJAX-Methoden ab.
