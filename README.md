# Invites Party

**Invites Party** is a web-based event management and digital invitation platform designed to help event hosts organize their celebrations and manage guest attendance through a simple, centralized system.

The platform allows an event organizer to create an account, configure event information, share a public event invitation, and manage guest responses. Guests can confirm their attendance and receive an individual digital invitation containing a QR code. At the event entrance, staff can scan the QR code to validate the invitation and record the guest's check-in.

Invites Party also includes a gift-list management feature, allowing hosts to publish gift suggestions and the available payment or contribution details for their guests.

## Key Features

### Event Organizer
- Create an organizer account and sign in securely.
- Configure event details, including the event type, hosts, date, time, venue, and location.
- Manage event information through a dedicated dashboard.
- View event statistics, including registered guests, confirmed attendees, and completed check-ins.

### Digital Invitations
- Generate a public event page that can be shared with guests.
- Display event details such as the hosts, date, time, venue, and directions through Google Maps links when provided.
- Support different event categories, including weddings, birthdays, graduations, and other special occasions.

### Guest Registration and RSVP
- Allow guests to confirm their attendance through an online form.
- Collect the guest's name, WhatsApp contact, and number of accompanying guests.
- Generate an individual invitation with a unique code and QR code after confirmation.
- Provide a downloadable invitation image for the guest.

### QR Code Check-in
- Use the device camera to scan guest QR codes at the entrance.
- Validate invitations using their unique codes.
- Record successful check-ins and the entry date and time.
- Identify invitations that have already been used or cannot be found.

### Gift List Management
- Allow event organizers to add and manage gift options.
- Display gift information on a public gift-list page.
- Support payment or contribution details such as bank transfer and Express, according to the information entered by the organizer.

## Technology Stack

- **Backend:** PHP
- **Database:** MySQL
- **Database connectivity:** MySQLi
- **Frontend:** HTML, CSS, and JavaScript
- **UI styling:** Tailwind CSS (CDN)
- **QR code generation:** QRious
- **QR code scanning:** html5-qrcode
- **Icons:** Font Awesome
- **Typography:** Google Fonts (Montserrat)

## Project Structure

The application is organized into PHP pages, each responsible for a specific part of the event workflow.

| File | Purpose |
|---|---|
| `index.php` | Main event invitation page |
| `registo_dono.php` | Organizer account registration |
| `login.php` | Organizer authentication |
| `dashboard.php` | Event management dashboard and statistics |
| `dados_evento.php` | Event information configuration |
| `Vis_Evento.php` | Public event details page |
| `registro.php` | Guest attendance confirmation form |
| `processar_confirmacao.php` | Processes guest confirmations and generates invitations |
| `portaria.php` | QR code scanning and entrance validation |
| `presentes.php` | Organizer's gift-list management |
| `lista_presentes.php` | Public gift-list page |
| `auth.php` | Session-based access protection |
| `config.php` | Database connection settings |

## Requirements

To run the project locally, you need:

- PHP with the MySQLi extension enabled.
- MySQL or MariaDB.
- A local server environment such as XAMPP, WAMP, or an equivalent PHP hosting environment.
- A modern browser with camera access for QR code scanning.

Some frontend libraries are loaded from external CDNs, so an internet connection is required for those resources to load.

## Installation and Configuration

1. Download or clone this repository into your local PHP server directory.
2. Create a MySQL database named `eventos_db`, or update the database name in `config.php`.
3. Create the database tables and columns required by the application.
4. Open `config.php` and update the database host, username, password, and database name to match your environment.
5. Start Apache and MySQL.
6. Open the project through your local server in a browser.

**Database note:** The repository currently contains the PHP application files but does not include a SQL schema or database export. The required tables must be created before the application can run correctly. The connection settings in `config.php` are configured for a default local XAMPP setup and should be changed for other environments.

## Typical Workflow

1. The event organizer creates an account and signs in.
2. The organizer enters the event information.
3. The public invitation page is shared with guests.
4. Guests submit the RSVP form and receive their individual QR code invitations.
5. At the venue, the QR codes are scanned to validate invitations and register arrivals.
6. The organizer monitors attendance through the dashboard and manages the event's gift list.

## Project Goal

The goal of Invites Party is to simplify event organization by bringing digital invitations, guest confirmations, QR-based check-in, and gift-list information together in one web application.

It is intended to reduce manual guest-list management and provide a more organized experience for both event hosts and attendees.

---

**Project:** Invites Party  
**Category:** Event Management / Digital Invitations  
**Status:** Development project
