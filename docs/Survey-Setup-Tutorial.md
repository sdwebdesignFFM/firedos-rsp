# FireDos Survey System - Einrichtungsanleitung

Diese Anleitung beschreibt, wie Umfragen in FireDos erstellt und mit Microsoft Forms verknüpft werden.

---

## Inhaltsverzeichnis

1. [Voraussetzungen](#1-voraussetzungen)
2. [Microsoft Forms Formular erstellen](#2-microsoft-forms-formular-erstellen)
3. [Umfrage in FireDos erstellen](#3-umfrage-in-firedos-erstellen)
4. [Power Automate Flow einrichten](#4-power-automate-flow-einrichten)
5. [Webhook-Token konfigurieren](#5-webhook-token-konfigurieren)
6. [Testen](#6-testen)
7. [Neue Umfrage hinzufügen](#7-neue-umfrage-hinzufügen)

---

## 1. Voraussetzungen

- Microsoft 365 Konto mit Zugang zu Microsoft Forms
- Zugang zu Power Automate (make.powerautomate.com)
- Admin-Zugang zu FireDos
- Zugang zur Server-Konfiguration (Ploi oder SSH)

---

## 2. Microsoft Forms Formular erstellen

1. Öffne **https://forms.office.com**
2. Klicke auf **+ Neues Formular**
3. Gib dem Formular einen Titel (z.B. "Mitarbeiterzufriedenheit 2026")
4. Füge deine Fragen hinzu
5. Unter **Einstellungen** (Zahnrad-Icon):
   - Aktiviere "Name aufzeichnen" wenn gewünscht
   - Stelle sicher, dass die Zielgruppe das Formular ausfüllen kann
6. **Kopiere die Formular-URL** aus der Adressleiste - du brauchst sie später

Die URL sieht so aus:
```
https://forms.office.com/Pages/ResponsePage.aspx?id=ABC123xyz...
```

---

## 3. Umfrage in FireDos erstellen

1. Melde dich in FireDos als Admin an
2. Gehe zu **Admin Center** → **Umfragen**
3. Klicke auf **Neue Umfrage**
4. Fülle die Felder aus:
   - **Titel**: Name der Umfrage (wird im Popup angezeigt)
   - **Beschreibung**: Kurze Beschreibung (optional)
   - **Forms URL**: Die Microsoft Forms URL aus Schritt 2
   - **Startzeitpunkt**: Ab wann die Umfrage angezeigt wird
   - **Endzeitpunkt**: Bis wann die Umfrage läuft
   - **Max. Anzeigen**: Wie oft das Popup maximal angezeigt wird
   - **Aktiv**: Auf "Ja" setzen um die Umfrage zu aktivieren
5. Unter **Zielgruppe** wähle:
   - Einzelne Benutzer
   - Gruppen
   - Organisationen
6. **Speichern**

---

## 4. Power Automate Flow einrichten

### 4.1 Neuen Flow erstellen

1. Öffne **https://make.powerautomate.com**
2. Klicke auf **+ Erstellen** → **Automatisierter Cloud-Flow**
3. Name: z.B. `Survey Completion - [Umfragename]`
4. Trigger: Suche nach **"Microsoft Forms"**
5. Wähle **"Bei Übermitteln einer neuen Antwort"**
6. Klicke **Erstellen**

### 4.2 Trigger konfigurieren

1. Bei **Formular-ID**: Wähle dein Microsoft Forms Formular aus der Dropdown-Liste

### 4.3 Antwortdetails abrufen

1. Klicke **+ Neuer Schritt**
2. Suche nach **"Microsoft Forms"**
3. Wähle **"Antwortdetails abrufen"**
4. **Formular-ID**: Wähle das gleiche Formular
5. **Antwort-ID**: Klicke ins Feld → Dynamischer Inhalt → **"Antwort-ID"**

### 4.4 HTTP-Webhook hinzufügen

1. Klicke **+ Neuer Schritt**
2. Suche nach **"HTTP"**
3. Wähle **HTTP** (die grüne Aktion)
4. Konfiguriere wie folgt:

**URI:**
```
https://deine-domain.de/api/surveys/webhook/completed
```

**Method:**
```
POST
```

**Headers** (zwei Einträge hinzufügen):

| Schlüssel | Wert |
|-----------|------|
| Content-Type | application/json |
| X-Survey-Token | [dein-geheimer-token] |

**Body** (als Funktion eingeben):
```
json(concat('{"user_email":"', outputs('Antwortdetails_abrufen')?['body/responder'], '","forms_url":"https://forms.office.com/Pages/ResponsePage.aspx?id=', triggerBody()?['resourceData']?['formId'], '"}'))
```

> **Wichtig**: Den Body als **Funktion** eingeben, nicht als Text!
> Klicke auf das Body-Feld → Tab "Funktion" → Formel einfügen → "Hinzufügen"

### 4.5 Flow speichern

1. Klicke oben rechts auf **Speichern**
2. Der Flow ist jetzt aktiv

---

## 5. Webhook-Token konfigurieren

Der Webhook benötigt einen geheimen Token zur Authentifizierung.

### 5.1 Token generieren

Generiere einen sicheren Token (z.B. mit diesem Befehl auf dem Server):
```bash
openssl rand -hex 32
```

Beispiel-Output:
```
f8a3b7c2d9e1f4a6b8c0d2e4f6a8b0c2d4e6f8a0b2c4d6e8f0a2b4c6d8e0f2a4
```

### 5.2 Token auf dem Server setzen

**Via Ploi:**
1. Öffne deine Site in Ploi
2. Gehe zu **Environment** (oder ".env")
3. Füge am Ende hinzu:
   ```
   SURVEY_WEBHOOK_TOKEN=dein-generierter-token
   ```
4. Speichern
5. Klicke auf **Clear** (Cache leeren)

**Via SSH:**
```bash
# .env bearbeiten
nano /var/www/deine-app/.env

# Füge hinzu:
SURVEY_WEBHOOK_TOKEN=dein-generierter-token

# Cache leeren
php artisan config:clear
```

### 5.3 Token in Power Automate eintragen

Trage den **gleichen Token** im HTTP-Header `X-Survey-Token` ein.

---

## 6. Testen

### 6.1 Flow testen

1. Öffne das Microsoft Forms Formular direkt (nicht über FireDos)
2. Fülle es aus und sende ab
3. Gehe zu Power Automate → **Meine Flows** → Dein Flow
4. Prüfe den **Ausführungsverlauf**
5. Status sollte **"Erfolgreich"** sein (grünes Häkchen)

### 6.2 Vollständiger Test

1. Öffne FireDos und melde dich als Zielbenutzer an
2. Das Survey-Popup sollte erscheinen
3. Klicke auf **"Participate in Survey"**
4. Fülle das eingebettete Formular aus
5. Nach dem Absenden sollte sich das Popup **automatisch schließen**

### 6.3 Fehlerbehebung

**Popup schließt nicht automatisch:**
- Prüfe ob Pusher korrekt konfiguriert ist
- Prüfe die Browser-Konsole auf WebSocket-Fehler
- Prüfe den Power Automate Ausführungsverlauf

**Flow schlägt fehl (401 Unauthorized):**
- Token in `.env` und Power Automate stimmen nicht überein
- Nach `.env` Änderung: `php artisan config:clear` ausführen

**Flow schlägt fehl (404 Not Found):**
- Survey nicht gefunden - prüfe ob die Forms-URL in FireDos korrekt eingetragen ist

**Flow schlägt fehl (500 Server Error):**
- Prüfe die Laravel-Logs: `storage/logs/laravel.log`

---

## 7. Neue Umfrage hinzufügen

Für jede neue Umfrage:

### 7.1 In FireDos
1. Admin Center → Umfragen → **Neue Umfrage** (oder bestehende duplizieren)
2. Trage die neue Forms-URL ein
3. Aktiviere die Umfrage

### 7.2 In Power Automate
1. Öffne den bestehenden Flow
2. Klicke auf **...** (Mehr) → **Speichern unter**
3. Gib einen neuen Namen (z.B. "Survey Completion - Neue Umfrage")
4. Im neuen Flow: Klicke auf den **Trigger**
5. Ändere die **Formular-ID** auf das neue Formular
6. **Speichern**

> **Hinweis**: Der HTTP-Body muss NICHT angepasst werden! Die Form-ID wird dynamisch aus dem Trigger geholt.

---

## Anhang: Technische Details

### Webhook-Endpoint

```
POST /api/surveys/webhook/completed
```

**Headers:**
- `Content-Type: application/json`
- `X-Survey-Token: [token]`

**Body:**
```json
{
  "user_email": "user@example.com",
  "forms_url": "https://forms.office.com/Pages/ResponsePage.aspx?id=..."
}
```

**Responses:**
- `200 OK` - Survey completion recorded
- `401 Unauthorized` - Token ungültig
- `404 Not Found` - Survey oder User nicht gefunden

### Datenbankstruktur

- `surveys` - Umfragen
- `survey_user_responses` - Benutzer-Antworten/Status
- Status-Werte: `pending`, `participated`, `declined`, `remind_later`

### Events

- `SurveyCompleted` - Wird via Pusher an den User gesendet wenn der Webhook aufgerufen wird
- Channel: `private-users.{user_id}`
- Event: `.survey.completed`

---

## Support

Bei Fragen oder Problemen wende dich an das Entwicklungsteam.
