# FireDos Survey System - Einrichtungsanleitung

Diese Anleitung beschreibt, wie Umfragen in FireDos erstellt und mit Microsoft Forms verknüpft werden.

---

## Inhaltsverzeichnis

1. [Voraussetzungen](#1-voraussetzungen)
2. [SharePoint-Site und Liste erstellen](#2-sharepoint-site-und-liste-erstellen)
3. [Azure AD App-Registrierung erstellen](#3-azure-ad-app-registrierung-erstellen)
4. [Site ID und List ID ermitteln (Graph Explorer)](#4-site-id-und-list-id-ermitteln-graph-explorer)
5. [App-Berechtigung für SharePoint-Site erteilen](#5-app-berechtigung-für-sharepoint-site-erteilen)
6. [Microsoft Forms Formular erstellen](#6-microsoft-forms-formular-erstellen)
7. [Power Automate Flow einrichten](#7-power-automate-flow-einrichten)
8. [.env Konfiguration](#8-env-konfiguration)
9. [Umfrage in FireDos erstellen](#9-umfrage-in-firedos-erstellen)
10. [Testen](#10-testen)
11. [Neue Umfrage hinzufügen](#11-neue-umfrage-hinzufügen)
12. [Wartung](#12-wartung)

---

## 1. Voraussetzungen

- Microsoft 365 Konto mit Zugang zu Microsoft Forms
- Zugang zu Power Automate (make.powerautomate.com) - **Standard-Lizenz reicht aus**
- Zugang zu SharePoint
- **Azure Portal Zugang** (für App-Registrierung) mit Admin-Rechten
- Admin-Zugang zu FireDos

> **Sicherheitshinweis:** Diese Anleitung verwendet `Sites.Selected` Berechtigungen, die den Zugriff auf eine **einzelne SharePoint-Site** beschränken. Die App hat keinen Zugriff auf andere Dateien oder Sites im Tenant.

> **Hinweis:** Diese Anleitung verwendet den SharePoint-Listen-Ansatz, der mit der Standard Power Automate Lizenz funktioniert. Es wird **keine Premium-Lizenz** benötigt.

---

## 2. SharePoint-Site und Liste erstellen

Zuerst erstellen wir eine dedizierte SharePoint-Site nur für die Umfrage-Tokens. So ist sichergestellt, dass die App nur auf diese Daten zugreifen kann.

### 2.1 Neue SharePoint-Site erstellen

1. Öffne **SharePoint**: https://[DEIN-TENANT].sharepoint.com
2. Klicke auf **+ Site erstellen**
3. Wähle **Teamwebsite** (oder "Kommunikationswebsite")
4. Konfiguriere:
   - **Name:** `FireDos-Umfragen`
   - **Beschreibung:** `Token-Tracking für FireDos Umfragen`
   - **Datenschutzeinstellungen:** Privat
5. Klicke **Weiter** und dann **Website erstellen**

Die Site-URL wird sein: `https://[DEIN-TENANT].sharepoint.com/sites/FireDos-Umfragen`

### 2.2 SharePoint-Liste erstellen

1. Öffne die neu erstellte Site
2. Klicke auf **+ Neu** → **Liste**
3. Wähle **Leere Liste**
4. Name: `Token-Tracking`
5. Klicke **Erstellen**

### 2.3 Spalten hinzufügen

Die Liste hat standardmäßig eine "Titel"-Spalte. Wir brauchen:

1. Klicke auf **+ Spalte hinzufügen** → **Einzelne Textzeile**
   - Name: `Token`
   - Klicke **Speichern**

2. Klicke auf **+ Spalte hinzufügen** → **Einzelne Textzeile**
   - Name: `FormsId`
   - Klicke **Speichern**

3. Klicke auf **+ Spalte hinzufügen** → **Datum und Uhrzeit**
   - Name: `Timestamp`
   - Klicke **Speichern**

4. **Optional:** Die "Titel"-Spalte kann ausgeblendet werden:
   - Klicke auf **Titel** Spaltenüberschrift → **Spalteneinstellungen** → **Diese Spalte ausblenden**

### 2.4 Listenstruktur (Ergebnis)

| Token | FormsId | Timestamp |
|-------|---------|-----------|
| JXG0LZ9B | srm77mFzmku2kPIt... | 17.01.2026 11:28 |

---

## 3. Azure AD App-Registrierung erstellen

Die Azure AD App ermöglicht FireDos den Zugriff auf die SharePoint-Liste.

### 3.1 App-Registrierung anlegen

1. Öffne das **Azure Portal**: https://portal.azure.com
2. Navigiere zu **Microsoft Entra ID** → **App-Registrierungen**
3. Klicke auf **+ Neue Registrierung**
4. Konfiguriere:
   - **Name:** `FireDos Survey Integration`
   - **Unterstützte Kontotypen:** "Nur Konten in diesem Organisationsverzeichnis"
   - **Umleitungs-URI:** Leer lassen
5. Klicke **Registrieren**

### 3.2 Credentials notieren

Nach der Registrierung siehst du die Übersichtsseite. Notiere dir:

| Feld | .env Variable | Wo zu finden |
|------|---------------|--------------|
| **Verzeichnis-ID (Mandant)** | `AZURE_TENANT_ID` | Übersichtsseite |
| **Anwendungs-ID (Client)** | `AZURE_CLIENT_ID` | Übersichtsseite |

### 3.3 Client Secret erstellen

1. Gehe zu **Zertifikate & Geheimnisse** (linke Seitenleiste)
2. Klicke auf **+ Neuer geheimer Clientschlüssel**
3. Beschreibung: `FireDos Production`
4. Gültigkeit: 24 Monate (oder nach Bedarf)
5. Klicke **Hinzufügen**

> **WICHTIG:** Kopiere sofort den **"Wert"** (Value) - NICHT die "Geheime ID" (Secret ID)!
> - Der **Wert** wird nur einmal angezeigt und ist das eigentliche Secret
> - Die **Geheime ID** ist nur eine Kennung und funktioniert NICHT als Secret
> - Dies ist dein `AZURE_CLIENT_SECRET`

### 3.4 API-Berechtigungen hinzufügen (Sites.Selected)

> **Sicherheitshinweis:** Wir verwenden `Sites.Selected` statt `Sites.Read.All`. Dies beschränkt den Zugriff auf **nur die eine SharePoint-Site** - nicht auf den gesamten Tenant.

1. Gehe zu **API-Berechtigungen** (linke Seitenleiste)
2. Klicke auf **+ Berechtigung hinzufügen**
3. Wähle **Microsoft Graph**
4. Wähle **Anwendungsberechtigungen** (nicht delegiert!)
5. Suche und aktiviere:
   - `Sites.Selected` - Ermöglicht Zugriff auf ausgewählte SharePoint-Sites
6. Klicke **Berechtigungen hinzufügen**
7. **WICHTIG:** Klicke auf **"Administratorzustimmung für [Tenant] erteilen"**
8. Bestätige mit **Ja**

Nach dem Admin Consent sollte der Status grün zeigen: "Gewährt für [Tenant]"

### 3.5 Zusammenfassung der Credentials

Du solltest jetzt folgende Werte haben:

```
AZURE_TENANT_ID=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
AZURE_CLIENT_ID=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
AZURE_CLIENT_SECRET=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx  (der "Wert", NICHT die "Geheime ID"!)
```

---

## 4. Site ID und List ID ermitteln (Graph Explorer)

FireDos benötigt die Site ID und List ID, um auf die SharePoint-Liste zugreifen zu können.

### 4.1 Graph Explorer öffnen

1. Gehe zu: **https://developer.microsoft.com/en-us/graph/graph-explorer**
2. Klicke oben rechts auf **Sign in** / **Anmelden**
3. Melde dich mit deinem Microsoft 365 Konto an

### 4.2 Berechtigungen erteilen

Falls du "Access Denied" oder "Forbidden" Fehler bekommst:

1. Klicke auf **Modify Permissions** (unter der URL-Leiste)
2. Suche nach **Sites.Read.All**
3. Klicke auf **Consent** (Zustimmen)
4. Bestätige im Popup-Fenster

### 4.3 Site ID ermitteln

Führe folgende Abfrage aus:

```
GET https://graph.microsoft.com/v1.0/sites/DEIN-TENANT.sharepoint.com:/sites/FireDos-Umfragen
```

Ersetze `DEIN-TENANT` mit deinem Tenant-Namen.

In der Antwort findest du:

```json
{
    "id": "dein-tenant.sharepoint.com,xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx,yyyyyyyy-yyyy-yyyy-yyyy-yyyyyyyyyyyy",
    "name": "FireDos-Umfragen",
    "webUrl": "https://dein-tenant.sharepoint.com/sites/FireDos-Umfragen"
}
```

**SURVEY_SHAREPOINT_SITE_ID:** Der komplette Wert von `id` (der lange String mit Kommas)

### 4.4 List ID ermitteln

Führe folgende Abfrage aus (ersetze `{site-id}` mit der Site ID von oben):

```
GET https://graph.microsoft.com/v1.0/sites/{site-id}/lists
```

In der Antwort findest du alle Listen. Suche nach "Token-Tracking":

```json
{
    "value": [
        {
            "id": "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx",
            "name": "Token-Tracking",
            "displayName": "Token-Tracking"
        }
    ]
}
```

**SURVEY_SHAREPOINT_LIST_ID:** Der Wert von `id` für die "Token-Tracking" Liste

### 4.5 Zusammenfassung der IDs

Du solltest jetzt haben:

```
SURVEY_SHAREPOINT_SITE_ID=dein-tenant.sharepoint.com,xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx,yyyyyyyy-yyyy-yyyy-yyyy-yyyyyyyyyyyy
SURVEY_SHAREPOINT_LIST_ID=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
```

---

## 5. App-Berechtigung für SharePoint-Site erteilen

`Sites.Selected` allein gewährt noch keinen Zugriff! Die App muss zusätzlich explizit für die spezifische SharePoint-Site berechtigt werden.

### 5.1 Mit Graph Explorer (empfohlen)

Da PnP PowerShell oft Probleme mit Azure Subscriptions hat, verwenden wir Graph Explorer:

1. Gehe zu: **https://developer.microsoft.com/en-us/graph/graph-explorer**
2. Stelle sicher, dass du angemeldet bist

### 5.2 POST-Berechtigung erteilen

1. Klicke auf **Modify Permissions**
2. Suche nach **Sites.FullControl.All** und klicke **Consent**
3. Bestätige im Popup

### 5.3 App-Berechtigung setzen

1. Ändere die Methode von **GET** auf **POST**
2. Gib diese URL ein (ersetze `{site-id}` mit deiner Site ID aus Schritt 4.3):

```
https://graph.microsoft.com/v1.0/sites/{site-id}/permissions
```

3. Klicke auf den Tab **"Request body"**
4. Füge folgenden JSON-Body ein (ersetze die Werte):

```json
{
    "roles": ["read"],
    "grantedToIdentities": [{
        "application": {
            "id": "DEINE-CLIENT-ID",
            "displayName": "FireDos Survey Integration"
        }
    }]
}
```

Ersetze `DEINE-CLIENT-ID` mit der Anwendungs-ID (Client ID) aus Schritt 3.2.

5. Klicke **Run Query**
6. Die Antwort sollte Status **201 Created** zeigen

### 5.4 Berechtigung überprüfen

Führe diese GET-Abfrage aus:

```
GET https://graph.microsoft.com/v1.0/sites/{site-id}/permissions
```

Du solltest deine App in der Antwort sehen:

```json
{
    "value": [
        {
            "roles": ["read"],
            "grantedToIdentitiesV2": [{
                "application": {
                    "displayName": "FireDos Survey Integration",
                    "id": "deine-client-id"
                }
            }]
        }
    ]
}
```

### 5.5 Sicherheitsarchitektur

```
Microsoft 365 Tenant
├── SharePoint Site "FireDos-Umfragen"
│   └── Liste "Token-Tracking"    ← Nur hier Zugriff (Read)
├── SharePoint Site "Andere-Site"  ← Kein Zugriff
├── OneDrive                       ← Kein Zugriff
└── ...                            ← Kein Zugriff
```

---

## 6. Microsoft Forms Formular erstellen

### 6.1 Formular anlegen

1. Öffne **https://forms.office.com** oder **https://forms.cloud.microsoft**
2. Klicke auf **+ Neues Formular**
3. Gib dem Formular einen Titel (z.B. "Mitarbeiterzufriedenheit 2026")
4. Füge deine Fragen hinzu

### 6.2 Token-Feld hinzufügen (WICHTIG!)

Als **letzte Frage** muss ein spezielles Token-Feld hinzugefügt werden:

1. Klicke auf **+ Neue Frage hinzufügen**
2. Wähle **Text** (Einzeiliger Text, KEIN Zahlenfeld!)
3. Konfiguriere:
   - **Titel:** `Tracking-Code (nicht ändern)`
   - **Beschreibung:** `Dieses Feld wurde automatisch ausgefüllt. Bitte nicht verändern.`
   - **Erforderlich:** Aktivieren

> **WICHTIG:** Das Feld muss ein **Textfeld** sein, kein Zahlenfeld! Der Token enthält Buchstaben und Zahlen (z.B. "JXG0LZ9B").

### 6.3 Pre-filled URL erstellen

Die Pre-filled URL wird benötigt, um die Question-ID für das Token-Feld zu ermitteln:

1. Klicke auf **"..."** (Menü oben rechts) → **"Vorab ausgefüllten Link abrufen"**
2. Das Formular öffnet sich im Vorschaumodus
3. **Fülle ALLE Felder mit erkennbaren Beispielwerten aus:**
   - Frage 1: `ANTWORT1`
   - Frage 2: `ANTWORT2`
   - Tracking-Code: `TOKEN123` ← So erkennst du es später im Dropdown!
4. Klicke unten auf **"Link kopieren"**
5. **Speichere diese URL** - du brauchst sie später in FireDos

Die Pre-filled URL sieht so aus:
```
https://forms.cloud.microsoft/Pages/ResponsePage.aspx?id=ABC123&ra0721e0f5cdb=ANTWORT1&r415bbf803fda=ANTWORT2&r5357e8977f8f=TOKEN123
```

### 6.4 Formular-Einstellungen

Unter **Einstellungen** (Zahnrad-Icon):
- Stelle sicher, dass die Zielgruppe das Formular ausfüllen kann
- Optional: "Eine Antwort pro Person" deaktivieren (für Tests)

---

## 7. Power Automate Flow einrichten

Für jede Umfrage wird ein Flow erstellt, der bei neuen Antworten einen Eintrag in die SharePoint-Liste schreibt.

### 7.1 Neuen Flow erstellen

1. Öffne **https://make.powerautomate.com**
2. Klicke auf **+ Erstellen** → **Automatisierter Cloud-Flow**
3. Name: z.B. `Survey - Mitarbeiterzufriedenheit 2026`
4. Trigger: Suche nach **"Microsoft Forms"**
5. Wähle **"Bei Übermitteln einer neuen Antwort"** (When a new response is submitted)
6. Klicke **Erstellen**

### 7.2 Trigger konfigurieren

1. Bei **Formular-ID**: Wähle dein Microsoft Forms Formular aus der Dropdown-Liste
2. **Wichtig:** Wähle das richtige Formular (das mit dem Tracking-Code Feld)!

### 7.3 Antwortdetails abrufen (WICHTIG!)

> **WICHTIG:** Der Trigger liefert nur die Antwort-ID, nicht die Feldwerte! Du musst einen separaten Schritt hinzufügen.

1. Klicke auf **+** unter dem Trigger → **Aktion hinzufügen**
2. Suche nach **"Microsoft Forms"**
3. Wähle **"Antwortdetails abrufen"** (Get response details)
4. Konfiguriere:
   - **Formular-ID:** Wähle das gleiche Formular wie im Trigger
   - **Antwort-ID:** Klicke ins Feld → Dynamischer Inhalt → **"Antwort-ID"** (vom Trigger)

### 7.4 Element in SharePoint-Liste erstellen

1. Klicke auf **+** → **Aktion hinzufügen**
2. Suche nach **"SharePoint"**
3. Wähle **"Element erstellen"** (Create item)
4. Bei der ersten Verwendung: Klicke auf **"Anmelden"** um die Verbindung herzustellen
5. Konfiguriere:

| Feld | Wert |
|------|------|
| **Websiteadresse** | `https://DEIN-TENANT.sharepoint.com/sites/FireDos-Umfragen` |
| **Listenname** | Token-Tracking |

6. Bei den Spalten - **WICHTIG: Token-Feld korrekt zuordnen:**

| Spalte | Wert |
|--------|------|
| **Titel** | Kann leer bleiben oder "Survey Response" |
| **Token** | Dynamischer Inhalt → unter "Antwortdetails abrufen" → **"Tracking-Code (nicht ändern)"** |
| **FormsId** | Klicke auf "fx" (Ausdruck) → `triggerBody()?['resourceData']?['formId']` |
| **Timestamp** | Klicke auf "fx" (Ausdruck) → `utcNow()` |

> **WICHTIG:**
> - Das Token-Feld muss aus **"Antwortdetails abrufen"** kommen, NICHT vom Trigger!
> - Falls das Feld nicht im dynamischen Inhalt erscheint, prüfe ob der Schritt "Antwortdetails abrufen" korrekt konfiguriert ist

### 7.5 Flow speichern und testen

1. Klicke oben rechts auf **Speichern**
2. Teste den Flow: Fülle das Formular aus und prüfe ob ein Eintrag in der SharePoint-Liste erscheint

### 7.6 Flow-Übersicht

Der fertige Flow sollte so aussehen:

```
┌─────────────────────────────────────┐
│  Bei Übermitteln einer neuen        │
│  Antwort (Microsoft Forms)          │
│  → Formular: Deine Umfrage          │
└──────────────┬──────────────────────┘
               │
               ▼
┌─────────────────────────────────────┐
│  Antwortdetails abrufen             │
│  (Microsoft Forms)                  │
│  → Formular: Deine Umfrage          │
│  → Antwort-ID: [Vom Trigger]        │
└──────────────┬──────────────────────┘
               │
               ▼
┌─────────────────────────────────────┐
│  Element erstellen                  │
│  (SharePoint)                       │
│  → Site: FireDos-Umfragen           │
│  → Liste: Token-Tracking            │
│  → Token: [Aus Antwortdetails]      │
│  → FormsId: triggerBody()...        │
│  → Timestamp: utcNow()              │
└─────────────────────────────────────┘
```

---

## 8. .env Konfiguration

Füge folgende Variablen in die `.env` Datei von FireDos ein:

### 8.1 Azure AD App Credentials

```env
# Azure AD App-Registrierung (aus Schritt 3)
AZURE_TENANT_ID=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
AZURE_CLIENT_ID=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
AZURE_CLIENT_SECRET=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

> **ACHTUNG:** `AZURE_CLIENT_SECRET` muss der **"Wert"** sein, NICHT die "Geheime ID"!

### 8.2 SharePoint-Liste Konfiguration

```env
# SharePoint-Liste (aus Schritt 4)
SURVEY_SHAREPOINT_SITE_ID=dein-tenant.sharepoint.com,xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx,yyyyyyyy-yyyy-yyyy-yyyy-yyyyyyyyyyyy
SURVEY_SHAREPOINT_LIST_ID=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
```

### 8.3 Cache leeren

Nach dem Ändern der `.env` Datei:

```bash
php artisan config:clear
php artisan cache:clear
```

### 8.4 Konfiguration testen

Prüfe ob die Konfiguration geladen wird:

```bash
php artisan tinker --execute="
echo 'Azure Tenant: ' . (config('services.azure.tenant_id') ? 'SET' : 'NOT SET') . PHP_EOL;
echo 'Azure Client: ' . (config('services.azure.client_id') ? 'SET' : 'NOT SET') . PHP_EOL;
echo 'SharePoint Site: ' . (config('services.survey.sharepoint_site_id') ? 'SET' : 'NOT SET') . PHP_EOL;
echo 'SharePoint List: ' . (config('services.survey.sharepoint_list_id') ? 'SET' : 'NOT SET') . PHP_EOL;
"
```

Alle Werte sollten "SET" anzeigen.

---

## 9. Umfrage in FireDos erstellen

### 9.1 Survey anlegen

1. Melde dich in FireDos als Admin an
2. Gehe zu **Admin Center** → **Surveys**
3. Klicke auf **Add Survey**

### 9.2 Felder ausfüllen

| Feld | Beschreibung |
|------|--------------|
| **Titel** | Name der Umfrage (wird im Popup angezeigt) |
| **Beschreibung** | Kurze Beschreibung (optional) |
| **Forms URL** | **Füge die Pre-filled URL aus Schritt 6.3 ein!** |
| **Token-Feld** | Wähle das Feld mit deinem Token-Beispielwert aus dem Dropdown |
| **Startzeitpunkt** | Ab wann die Umfrage angezeigt wird |
| **Endzeitpunkt** | Bis wann die Umfrage läuft |
| **Max. Anzeigen** | Wie oft das Popup maximal angezeigt wird |
| **Aktiv** | Auf "Ja" setzen um die Umfrage zu aktivieren |

### 9.3 Token-Feld auswählen (Dropdown)

Wenn du die Pre-filled URL einfügst:

1. FireDos erkennt automatisch alle Felder aus der URL
2. Ein **Dropdown** erscheint mit allen erkannten Feldern
3. Jedes Feld zeigt den Beispielwert, den du eingegeben hast:
   - `Feld 1: "ANTWORT1"`
   - `Feld 2: "ANTWORT2"`
   - `Feld 3: "TOKEN123" (sieht aus wie Token/Code)` ← Dieses auswählen!
4. **Wähle das Feld mit deinem Token-Beispielwert** (z.B. "TOKEN123")

> **Hinweis:** FireDos unterstützt URLs von `forms.office.com`, `forms.microsoft.com` und `forms.cloud.microsoft`.

### 9.4 Zielgruppe festlegen

Unter **Zielgruppe** wähle:
- Einzelne Benutzer
- Gruppen
- Organisationen

### 9.5 Speichern

Klicke auf **Create** oder **Update** um die Umfrage zu speichern.

---

## 10. Testen

### 10.1 Flow testen

1. Öffne das Microsoft Forms Formular direkt (nicht über FireDos)
2. Fülle es aus (inkl. eines Test-Tokens im Tracking-Code Feld)
3. Sende ab
4. Prüfe in Power Automate: **Meine Flows** → Dein Flow → **Ausführungsverlauf**
5. Status sollte **"Erfolgreich"** sein

### 10.2 SharePoint-Liste prüfen

1. Öffne die SharePoint-Site `FireDos-Umfragen`
2. Öffne die Liste `Token-Tracking`
3. Es sollte ein neuer Eintrag mit Token, FormsId und Timestamp erscheinen

### 10.3 Vollständiger Test in FireDos

1. Öffne FireDos und melde dich als Zielbenutzer an
2. Das Survey-Popup sollte erscheinen
3. Klicke auf **"Teilnehmen"** (Participate)
4. Das Tracking-Code Feld sollte **automatisch vorausgefüllt** sein
5. Fülle das Formular aus und klicke **"Absenden"**
6. **Warte ca. 5-10 Sekunden** - das Popup sollte sich automatisch schließen

### 10.4 Fehlerbehebung

**Token wird nicht vorausgefüllt:**
- Prüfe ob die Token Question ID in FireDos korrekt gesetzt ist
- Prüfe ob das richtige Feld im Dropdown ausgewählt wurde
- Browser-Konsole (F12) zeigt die Embed-URL mit Token-Parameter

**Popup schließt nicht automatisch:**
- Prüfe die Laravel Logs: `tail -50 storage/logs/laravel.log`
- Prüfe ob der Power Automate Flow erfolgreich war
- Prüfe ob der Token in der SharePoint-Liste erscheint
- Prüfe ob `AZURE_CLIENT_SECRET` der **"Wert"** ist, nicht die "Geheime ID"
- Führe `php artisan config:clear` aus

**Flow schlägt fehl:**
- Prüfe ob die SharePoint-Liste die richtigen Spalten hat (Token, FormsId, Timestamp)
- Prüfe ob das richtige Formular im Flow ausgewählt ist
- Prüfe ob der Schritt "Antwortdetails abrufen" konfiguriert ist

**"invalid_client" Fehler in den Logs:**
- Du verwendest wahrscheinlich die "Geheime ID" statt dem "Wert" als Client Secret
- Erstelle ein neues Client Secret und kopiere sofort den **"Wert"**

**SharePoint-Liste zeigt 0 Items in den Logs:**
- Prüfe ob Admin Consent erteilt wurde (grüner Haken bei API-Berechtigungen)
- Prüfe ob die App-Berechtigung für die Site gesetzt wurde (Schritt 5)
- Verifiziere mit Graph Explorer: `GET /sites/{site-id}/permissions`

**"Access Denied" oder "Forbidden" beim SharePoint-Zugriff:**
- Prüfen ob `Sites.Selected` Berechtigung mit Admin Consent erteilt wurde
- Prüfen ob die App Zugriff auf die SharePoint-Site hat (Schritt 5)

**Felder erscheinen nicht im Power Automate:**
- Der Schritt "Antwortdetails abrufen" fehlt oder ist falsch konfiguriert
- Prüfe ob das korrekte Formular in diesem Schritt ausgewählt ist
- Speichere den Flow und öffne die Aktion erneut

---

## 11. Neue Umfrage hinzufügen

Für jede neue Umfrage:

### 11.1 In Microsoft Forms

1. Neues Formular erstellen mit Token-Feld (siehe Schritt 6)
2. Pre-filled URL erstellen

### 11.2 In Power Automate

1. Bestehenden Flow duplizieren: **...** → **Speichern unter**
2. Neuen Namen vergeben
3. Im Trigger: **Formular-ID** auf das neue Formular ändern
4. Bei "Antwortdetails abrufen": Ebenfalls **Formular-ID** ändern
5. **Speichern**

> **Hinweis:** Die SharePoint-Liste muss NICHT geändert werden! Alle Umfragen nutzen dieselbe Liste.

### 11.3 In FireDos

1. Admin Center → Surveys → **Add Survey**
2. Pre-filled URL einfügen
3. Token-Feld auswählen
4. Zielgruppe festlegen
5. Aktivieren

---

## 12. Wartung

### 12.1 SharePoint-Liste aufräumen

Die Liste wächst mit jeder Umfrage-Antwort.

**Empfehlung:** Alle 6 Monate alte Einträge löschen.

| Anzahl Einträge | Status |
|-----------------|--------|
| < 5.000 | Alles OK |
| 5.000 - 10.000 | Aufräumen empfohlen |
| > 10.000 | Aufräumen notwendig |

### 12.2 Azure Client Secret erneuern

Client Secrets haben ein Ablaufdatum. Vor Ablauf:

1. Azure Portal → App-Registrierungen → Deine App
2. Zertifikate & Geheimnisse → Neues Secret erstellen
3. **WICHTIG:** Den **"Wert"** kopieren, NICHT die "Geheime ID"!
4. `.env` aktualisieren
5. `php artisan config:clear`

### 12.3 Site-Berechtigungen verwalten

Mit Graph Explorer können Site-Berechtigungen jederzeit geprüft werden:

```
GET https://graph.microsoft.com/v1.0/sites/{site-id}/permissions
```

Um eine Berechtigung zu entfernen:
```
DELETE https://graph.microsoft.com/v1.0/sites/{site-id}/permissions/{permission-id}
```

---

## Anhang: Technische Details

### So funktioniert das System

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  1. User klickt │───▶│  2. Token wird  │───▶│  3. Forms öffnet│
│  "Teilnehmen"   │    │  generiert      │    │  mit Token-URL  │
└─────────────────┘    └─────────────────┘    └─────────────────┘

┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  4. User füllt  │───▶│  5. Power Auto- │───▶│  6. Token wird  │
│  Formular aus   │    │  mate triggert  │    │  in SP-Liste    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                                      │
        ┌─────────────────────────────────────────────┘
        ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  9. Modal       │◀───│  8. Frontend    │◀───│  7. Backend     │
│  schließt       │    │  pollt /3 Sek.  │    │  prüft SP-Liste │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### Komponenten-Übersicht

| Komponente | Zweck |
|------------|-------|
| Microsoft Forms | Umfrage-Formular |
| Power Automate | Schreibt Antworten in SharePoint-Liste |
| SharePoint-Liste | Speichert Token für Abgleich |
| Azure AD App | Ermöglicht FireDos Zugriff (via Sites.Selected) |
| FireDos Backend | Prüft SharePoint-Liste auf Token |
| FireDos Frontend | Zeigt Popup, pollt Backend |

### Sicherheitsarchitektur

```
┌─────────────────────────────────────────────────────────────────┐
│                     Microsoft 365 Tenant                        │
│                                                                 │
│  ┌─────────────────┐    ┌─────────────────┐    ┌─────────────┐ │
│  │  SharePoint     │    │  SharePoint     │    │ OneDrive    │ │
│  │  FireDos-       │    │  Andere-Site    │    │             │ │
│  │  Umfragen       │    │                 │    │             │ │
│  │  ✓ Nur Lesen    │    │  ✗ Kein Zugriff │    │ ✗ Kein      │ │
│  └─────────────────┘    └─────────────────┘    └─────────────┘ │
│          ▲                                                      │
│          │ Sites.Selected (nur Read)                           │
│          │                                                      │
└──────────┼──────────────────────────────────────────────────────┘
           │
┌──────────┴──────────┐
│  FireDos Server     │
│  (Azure AD App)     │
└─────────────────────┘
```

### SharePoint-Listen-Struktur

| Spalte | Typ | Beschreibung | Beispiel |
|--------|-----|--------------|----------|
| Token | Text | Eindeutiger Tracking-Code | JXG0LZ9B |
| FormsId | Text | ID des Microsoft Forms | srm77mFzmku2kPIt... |
| Timestamp | Datum/Uhrzeit | Zeitpunkt der Antwort | 17.01.2026 11:28 |

### API-Endpoints (intern)

```
GET /api/surveys/{survey}/check-completion
```

Wird vom Frontend alle 3 Sekunden aufgerufen, wenn das Survey-Modal geöffnet ist.

---

## Häufige Fehler und Lösungen

| Fehler | Ursache | Lösung |
|--------|---------|--------|
| `invalid_client` | Falsches Client Secret | "Wert" verwenden, nicht "Geheime ID" |
| `SharePoint items: 0` | Fehlende Site-Berechtigung | Schritt 5 durchführen |
| Felder nicht im Dropdown | URL-Format nicht erkannt | Prüfen ob URL `forms.cloud.microsoft` enthält |
| Token nicht in dynamischem Inhalt | "Antwortdetails abrufen" fehlt | Schritt in Flow hinzufügen |
| Admin Consent fehlt | Grauer Status bei Berechtigungen | "Administratorzustimmung erteilen" klicken |

---

## Support

Bei Fragen oder Problemen wende dich an das Entwicklungsteam.
